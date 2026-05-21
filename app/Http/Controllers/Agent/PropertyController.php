<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PropertyController extends Controller
{
    /**
     * 1. THE INDEX METHOD (This fixes your error!)
     * Displays all properties owned by the logged-in agent.
     */
    public function index()
    {
        $agentId = Auth::id();

        $relations = ['customer'];

        if (Schema::hasTable('property_transactions')) {
            $relations[] = 'activeTransaction.messages';
        }

        $properties = Property::with($relations)
            ->where('agent_id', $agentId)
            ->orWhereNull('agent_id') // Allow view unassigned for reassignment? Or filter
            ->latest()
            ->get();

        return view('agent.properties.index', compact('properties'));
    }

    /**
     * 2. THE DASHBOARD METHOD
     * Handles the stats shown on the main agent dashboard.
     */
    public function dashboard()
    {
        $agentId = Auth::id();
        $activeAssignment = Property::where('agent_id', $agentId)
            ->where('status', '!=', 'sold')
            ->with(['images', 'customer'])
            ->latest('updated_at')
            ->first();

        $reservationRequests = collect();
        $activeTransaction = null;
        $unreadTransactionMessages = 0;

        if (Schema::hasTable('property_transactions')) {
            $reservationRequests = PropertyTransaction::where('agent_id', $agentId)
                ->whereIn('status', [PropertyTransaction::REQUEST_PENDING, PropertyTransaction::REQUEST_CANCELLED])
                ->with(['property.images', 'customer', 'messages'])
                ->latest('updated_at')
                ->get();

            if ($activeAssignment && $activeAssignment->status === 'reserved' && $activeAssignment->customer) {
                $activeTransaction = PropertyTransaction::where('property_id', $activeAssignment->id)
                    ->where('customer_id', $activeAssignment->customer_id)
                    ->whereIn('status', array_keys(PropertyTransaction::OPEN_TRANSACTION_STATUSES))
                    ->with('messages')
                    ->latest()
                    ->first();

                $unreadTransactionMessages = $activeTransaction
                    ? $activeTransaction->messages()->where('sender_id', '!=', $agentId)->whereNull('read_at')->count()
                    : 0;
            }
        }

        return view('agent.dashboard', compact('activeAssignment', 'reservationRequests', 'activeTransaction', 'unreadTransactionMessages'));
    }

    public function transactionHistory()
    {
        $transactions = PropertyTransaction::where('agent_id', Auth::id())
            ->whereIn('status', ['closed', 'cancelled'])
            ->with(['property.images', 'customer', 'messages.sender'])
            ->latest('updated_at')
            ->paginate(12);

        return view('agent.transactions.history', compact('transactions'));
    }

    public function create()
    {
        abort(403, 'Agents cannot create listings. Listings must be submitted by clients.');
    }

    public function store(Request $request)
    {
        abort(403, 'Agents cannot create listings. Listings must be submitted by clients.');
    }

    /**
     * 5. THE EDIT METHOD
     * Shows the form to edit an existing property.
     */
    public function edit(Property $property)
    {
        if ($property->agent_id !== Auth::id()) { abort(403); }
        return view('agent.properties.edit', compact('property'));
    }

    /**
     * 6. THE UPDATE METHOD
     * Saves changes to an existing property.
     */
    public function update(Request $request, Property $property)
    {
        if ($property->agent_id !== Auth::id()) { abort(403); }

        $data = $request->only(['name', 'description', 'type', 'status', 'price']);
        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($property->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('properties/thumbnails', 'public');
        }

        $property->update($data);

        if ($request->input('status') === 'sold') {
            $transaction = PropertyTransaction::where('property_id', $property->id)
                ->where('agent_id', Auth::id())
                ->whereIn('status', array_keys(PropertyTransaction::OPEN_TRANSACTION_STATUSES))
                ->latest()
                ->first();

            if ($transaction) {
                $transaction->update([
                    'status' => 'closed',
                    'offer_amount' => $transaction->offer_amount ?: $property->price,
                    'last_message_at' => now(),
                ]);

                $summary = $this->transactionCompletionSummary($transaction->fresh('property'));

                $transaction->messages()->create([
                    'sender_id' => Auth::id(),
                    'body' => "[AUTOMATED] Transaction marked sold and moved to history.\n" . implode("\n", $summary),
                ]);

                return redirect()->route('agent.transactions.history')
                    ->with('success', 'Transaction complete. The record was moved to history.')
                    ->with('transaction_complete', $summary);
            }

            return redirect()->route('agent.transactions.history')
                ->with('success', 'Assignment closed. You are now available for a new property.');
        }

        return redirect()->route('agent.properties.index')->with('success', 'Property updated.');
    }

    /**
     * 7. THE DESTROY METHOD
     * Deletes the property entirely.
     */
    public function destroy(Property $property)
    {
        if ($property->agent_id !== Auth::id()) { abort(403); }
        Storage::disk('public')->delete($property->thumbnail);

        foreach($property->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $property->delete();
        return redirect()->route('agent.properties.index')->with('success', 'Property removed.');
    }

    private function transactionCompletionSummary(PropertyTransaction $transaction): array
    {
        $summary = [
            'Stage: Closed',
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
}
