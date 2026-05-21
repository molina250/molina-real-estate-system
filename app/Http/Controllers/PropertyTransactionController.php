<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PropertyTransactionController extends Controller
{
    public function start(Property $property)
    {
        $user = Auth::user();
        $role = strtolower(trim($user->role ?? ''));

        if ($role === 'customer') {
            if ((int) $property->customer_id !== (int) $user->id) {
                abort(403);
            }

            if (! $property->agent_id) {
                return back()->with('error', 'An agent must be assigned before the transaction desk can open.');
            }

            $transaction = $this->findOrCreateTransaction($property, $property->customer_id, $property->agent_id);

            return redirect()->route('transactions.show', $transaction);
        }

        if ($role === 'agent') {
            if ((int) $property->agent_id !== (int) $user->id) {
                abort(403);
            }

            if ($property->status !== 'reserved') {
                return back()->with('error', 'A reserved customer property is required before a transaction desk can open.');
            }

            if (! $property->customer_id) {
                return back()->with('error', 'A customer reservation is required before a transaction desk can open.');
            }

            $transaction = $this->findOrCreateTransaction($property, $property->customer_id, $property->agent_id);

            return redirect()->route('transactions.show', $transaction);
        }

        abort(403);
    }

    public function show(PropertyTransaction $transaction)
    {
        $this->authorizeParticipant($transaction);

        $role = strtolower(trim(Auth::user()->role ?? ''));

        if ($role !== 'admin' && in_array($transaction->status, [PropertyTransaction::REQUEST_PENDING, PropertyTransaction::REQUEST_DECLINED], true)) {
            $route = $role === 'agent' ? 'agent.dashboard' : 'customer.dashboard';

            return redirect()->to(route($route) . ($role === 'agent' ? '#requests' : '#reservations'))
                ->with('error', 'The transaction desk opens only after the reservation request is accepted.');
        }

        $transaction->messages()
            ->where('sender_id', '!=', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $transaction->load([
            'property.images',
            'customer',
            'agent',
            'messages.sender',
        ]);

        return view('transactions.show', compact('transaction'));
    }

    public function storeMessage(Request $request, PropertyTransaction $transaction)
    {
        $this->authorizeParticipant($transaction);

        if (! array_key_exists($transaction->status, PropertyTransaction::ACTIVE_TRANSACTION_STATUSES)) {
            return back()->with('error', 'Messages open after the reservation request is accepted.');
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
        ]);

        $transaction->messages()->create([
            'sender_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        $transaction->update([
            'last_message_at' => now(),
        ]);

        return redirect()->route('transactions.show', $transaction)->with('success', 'Message sent.');
    }

    public function update(Request $request, PropertyTransaction $transaction)
    {
        $this->authorizeParticipant($transaction);

        if ((int) $transaction->agent_id !== (int) Auth::id()) {
            abort(403);
        }

        if ($this->transactionIsTerminal($transaction)) {
            return redirect()->route('agent.transactions.history')
                ->with('error', 'This transaction is complete and can no longer be edited.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(PropertyTransaction::ACTIVE_TRANSACTION_STATUSES))],
            'viewing_at' => ['nullable', 'date_format:Y-m-d H:i'],
            'offer_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_months' => ['nullable', 'integer', 'in:3,6,9,12,18,24,30,36'],
            'down_payment_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $oldStatus = $transaction->status;
        $transaction->update($data);
        $transaction->refresh()->loadMissing('property');

        $updateSummary = $this->transactionUpdateSummary($transaction);

        $transaction->messages()->create([
            'sender_id' => Auth::id(),
            'body' => $this->automatedTransactionUpdateMessage($oldStatus, $transaction, $updateSummary),
        ]);

        if ($data['status'] === 'closed') {
            $transaction->property()->update(['status' => 'sold']);
        }

        if ($data['status'] === 'cancelled') {
            $transaction->property()->update([
                'status' => 'available',
                'customer_id' => null,
            ]);
        }

        if (in_array($data['status'], ['closed', 'cancelled'], true)) {
            return redirect()->route('agent.transactions.history')
                ->with('success', $data['status'] === 'closed'
                    ? 'Transaction complete. The record was moved to history.'
                    : 'Transaction cancelled. The record was moved to history.')
                ->with('transaction_complete', $updateSummary);
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction updated: ' . implode(' | ', $updateSummary))
            ->with('transaction_update', $updateSummary);
    }

    public function acceptRequest(PropertyTransaction $transaction)
    {
        $this->authorizeRequestAgent($transaction);

        if ($transaction->status !== PropertyTransaction::REQUEST_PENDING) {
            return back()->with('error', 'Only pending reservation requests can be accepted.');
        }

        $transaction->load('property');

        if (! $transaction->property) {
            return back()->with('error', 'The requested property could not be found.');
        }

        if ($transaction->property->status !== 'available') {
            return back()->with('error', 'This property is no longer available.');
        }

        $transaction->property->update([
            'status' => 'reserved',
            'customer_id' => $transaction->customer_id,
            'agent_id' => Auth::id(),
        ]);

        $transaction->update([
            'agent_id' => Auth::id(),
            'status' => 'reserved',
            'last_message_at' => now(),
        ]);

        PropertyTransaction::where('property_id', $transaction->property_id)
            ->where('id', '!=', $transaction->id)
            ->where('status', PropertyTransaction::REQUEST_PENDING)
            ->update([
                'status' => PropertyTransaction::REQUEST_DECLINED,
                'last_message_at' => now(),
            ]);

        $transaction->messages()->create([
            'sender_id' => Auth::id(),
            'body' => 'Your reservation request has been accepted. The transaction desk is now open.',
        ]);

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Request accepted. You can now coordinate the transaction.');
    }

    public function declineRequest(Request $request, PropertyTransaction $transaction)
    {
        $this->authorizeRequestAgent($transaction);

        if ($transaction->status !== PropertyTransaction::REQUEST_PENDING) {
            return back()->with('error', 'Only pending reservation requests can be declined.');
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $transaction->update([
            'status' => PropertyTransaction::REQUEST_DECLINED,
            'last_message_at' => now(),
        ]);

        if (! empty($data['reason'])) {
            $transaction->messages()->create([
                'sender_id' => Auth::id(),
                'body' => $data['reason'],
            ]);
        }

        return redirect()->to(route('agent.dashboard') . '#requests')
            ->with('success', 'Reservation request declined.');
    }

    public function updateRequestSchedule(Request $request, PropertyTransaction $transaction)
    {
        $this->authorizeRequestCustomer($transaction);

        if ($transaction->status !== PropertyTransaction::REQUEST_PENDING) {
            return redirect()->to(route('customer.dashboard') . '#reservations')
                ->with('error', 'Only reservation requests awaiting agent review can be rescheduled.');
        }

        $data = $request->validate([
            'private_viewing_date' => ['nullable', 'date'],
        ]);

        $transaction->update([
            'viewing_at' => ! empty($data['private_viewing_date'])
                ? Carbon::parse($data['private_viewing_date'])->startOfDay()
                : null,
            'last_message_at' => now(),
        ]);

        $transaction->messages()->create([
            'sender_id' => Auth::id(),
            'body' => '[AUTOMATED] Customer updated the preferred viewing schedule to '
                . ($transaction->viewing_at ? $transaction->viewing_at->format('M d, Y') : 'Not scheduled') . '.',
        ]);

        return redirect()->to(route('customer.dashboard') . '#reservations')
            ->with('success', 'Reservation schedule updated.');
    }

    public function cancelRequest(PropertyTransaction $transaction)
    {
        $this->authorizeRequestCustomer($transaction);

        if ($transaction->status !== PropertyTransaction::REQUEST_PENDING) {
            return redirect()->to(route('customer.dashboard') . '#reservations')
                ->with('error', 'Only reservation requests awaiting agent review can be cancelled from the portal.');
        }

        $transaction->update([
            'status' => PropertyTransaction::REQUEST_CANCELLED,
            'last_message_at' => now(),
        ]);

        $transaction->messages()->create([
            'sender_id' => Auth::id(),
            'body' => '[AUTOMATED] Customer cancelled this reservation request before agent acceptance.',
        ]);

        return redirect()->to(route('customer.dashboard') . '#reservations')
            ->with('success', 'Reservation request cancelled. The agent dashboard has been updated.');
    }

    public function confirmDownPayment(PropertyTransaction $transaction)
    {
        $this->authorizeParticipant($transaction);

        if ((int) $transaction->customer_id !== (int) Auth::id()) {
            abort(403);
        }

        if (!$transaction->down_payment_amount) {
            return back()->with('error', 'No down payment required for this transaction.');
        }

        if ($transaction->payment_status === 'paid') {
            return back()->with('error', 'Down payment already completed.');
        }

        $transaction->update([
            'payment_status' => 'paid',
            'down_payment_paid_at' => now(),
        ]);

        return back()->with('success', 'Down payment confirmed. Your reservation is now secure.');
    }

    private function findOrCreateTransaction(Property $property, int $customerId, int $agentId): PropertyTransaction
    {
        $transaction = PropertyTransaction::where('property_id', $property->id)
            ->where('customer_id', $customerId)
            ->whereIn('status', array_keys(PropertyTransaction::OPEN_TRANSACTION_STATUSES))
            ->latest()
            ->first();

        if ($transaction) {
            $transaction->update([
                'agent_id' => $agentId,
                'last_message_at' => now(),
            ]);

            return $transaction;
        }

        return PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => $customerId,
            'agent_id' => $agentId,
            'status' => 'reserved',
            'last_message_at' => now(),
        ]);
    }

    private function transactionIsTerminal(PropertyTransaction $transaction): bool
    {
        return in_array($transaction->status, ['closed', 'cancelled'], true)
            || $transaction->property?->status === 'sold';
    }

    private function automatedTransactionUpdateMessage(string $oldStatus, PropertyTransaction $transaction, array $summary): string
    {
        $statuses = PropertyTransaction::ACTIVE_TRANSACTION_STATUSES;
        $oldStatusLabel = $statuses[$oldStatus] ?? ucfirst(str_replace('_', ' ', $oldStatus));
        $newStatusLabel = $statuses[$transaction->status] ?? ucfirst(str_replace('_', ' ', $transaction->status));

        return "[AUTOMATED] Transaction updated from '{$oldStatusLabel}' to '{$newStatusLabel}'.\n"
            . implode("\n", $summary);
    }

    private function transactionUpdateSummary(PropertyTransaction $transaction): array
    {
        $statuses = PropertyTransaction::ACTIVE_TRANSACTION_STATUSES;
        $statusLabel = $statuses[$transaction->status] ?? ucfirst(str_replace('_', ' ', $transaction->status));

        $summary = [
            'Stage: ' . $statusLabel,
            'Viewing Date: ' . ($transaction->viewing_at
                ? $transaction->viewing_at->format('M d, Y g:i A')
                : 'Not scheduled'),
        ];

        if ($transaction->payment_months) {
            $summary[] = 'Payment Terms: ' . $this->paymentMonthsLabel((int) $transaction->payment_months);

            $offerAmount = $transaction->offer_amount ?: $transaction->property?->price;
            if ($offerAmount) {
                $summary[] = 'Monthly Payment: $' . number_format($offerAmount / $transaction->payment_months, 2);
            }
        } else {
            $summary[] = 'Payment Terms: Not yet negotiated';
        }

        return $summary;
    }

    private function paymentMonthsLabel(int $months): string
    {
        return match ($months) {
            12 => '12 Months (1 Year)',
            18 => '18 Months (1.5 Years)',
            24 => '24 Months (2 Years)',
            30 => '30 Months (2.5 Years)',
            36 => '36 Months (3 Years)',
            default => "{$months} Months",
        };
    }

    private function authorizeRequestAgent(PropertyTransaction $transaction): void
    {
        $user = Auth::user();

        if (strtolower(trim($user->role ?? '')) !== 'agent') {
            abort(403);
        }

        if ((int) $transaction->agent_id !== (int) $user->id) {
            abort(403);
        }
    }

    private function authorizeRequestCustomer(PropertyTransaction $transaction): void
    {
        $user = Auth::user();

        if (strtolower(trim($user->role ?? '')) !== 'customer') {
            abort(403);
        }

        if ((int) $transaction->customer_id !== (int) $user->id) {
            abort(403);
        }
    }

    private function authorizeParticipant(PropertyTransaction $transaction): void
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Allow participants (customer, agent) and admins to view
        if ((int) $transaction->customer_id === (int) $userId || 
            (int) $transaction->agent_id === (int) $userId || 
            $user->role === 'admin') {
            return;
        }

        abort(403);
    }
}
