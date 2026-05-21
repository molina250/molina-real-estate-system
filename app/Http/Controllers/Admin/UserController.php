<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PropertyTransaction;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function viewAgentTransactions(User $user)
    {
        if ($user->role !== 'agent') {
            return back()->with('error', 'Only agent transactions can be viewed.');
        }

        $transactions = PropertyTransaction::where('agent_id', $user->id)
            ->with(['property', 'customer', 'messages'])
            ->latest('last_message_at')
            ->paginate(15);

        return view('admin.users.transactions', compact('user', 'transactions'));
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'active' ? 'disabled' : 'active';
        $user->save();

        return redirect()->back()->with('success', "Account for {$user->name} updated.");
    }

    public function promoteToAgent(User $user)
    {
        $user->role = 'agent';
        $user->save();

        return redirect()->back()->with('success', "{$user->name} has been promoted to Agent.");
    }

    public function promoteToCustomer(User $user)
    {
        if ($user->role === 'agent') {
            return redirect()->back()->with('error', 'Cannot downgrade agent to customer.');
        }
        $user->role = 'customer';
        $user->save();

        return redirect()->back()->with('success', "{$user->name} has been promoted to Customer.");
    }
}