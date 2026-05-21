<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyTransaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic stats
        $revenue = Property::where('status', 'sold')->sum('price');
        $soldCount = Property::where('status', 'sold')->count();
        $agentsCount = User::where('role', 'agent')->where('status', 'active')->count();
        $customersCount = User::where('role', 'customer')->where('status', 'active')->count();
        $unassignedProperties = Property::whereNull('agent_id')->whereNotNull('customer_id')->count();

        // Chart data
        $soldMonths = array_fill(1, 12, 0);
        $reservedMonths = array_fill(1, 12, 0);

        Property::where('status', 'sold')->get()->each(function($item) use (&$soldMonths) {
            $soldMonths[(int)$item->updated_at->format('n')]++;
        });

        Property::where('status', 'reserved')->get()->each(function($item) use (&$reservedMonths) {
            $reservedMonths[(int)$item->updated_at->format('n')]++;
        });

        // Pending properties and agents for Assignment Hub
        $pendingProperties = Property::with(['customer'])->where('status', 'pending')->whereNull('agent_id')->latest()->take(10)->get();
        $agents = User::where('role', 'agent')->where('status', 'active')->get();

        return view('admin.dashboard', compact('revenue', 'soldCount', 'agentsCount', 'customersCount', 'unassignedProperties', 'soldMonths', 'reservedMonths', 'pendingProperties', 'agents'));
    }

    public function reports()
    {
        $soldProperties = Property::with(['agent', 'customer'])->where('status', 'sold')->latest('updated_at')->get();
        $reservedProperties = Property::with(['agent', 'customer'])->where('status', 'reserved')->latest('updated_at')->get();
        $cancelledTransactions = PropertyTransaction::with(['property.agent', 'customer', 'agent'])
            ->where('status', 'cancelled')
            ->latest('updated_at')
            ->get();

        return view('admin.reports', compact('soldProperties', 'reservedProperties', 'cancelledTransactions'));
    }
}

