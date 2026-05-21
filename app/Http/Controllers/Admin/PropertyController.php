<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PropertyController extends Controller
{
    /**
     * Display unassigned customer properties for agent assignment.
     */
    public function index()
    {
        $properties = Property::whereNull('agent_id')
            ->with('customer')
            ->latest()
            ->paginate(10);

        $agents = User::where('role', 'agent')->where('status', 'active')->get();

        return view('admin.properties.index', compact('properties', 'agents'));
    }

    /**
     * Display agents with their currently assigned properties.
     */
    public function assignedAgents()
    {
        $agents = User::where('role', 'agent')
            ->where('status', 'active')
            ->with(['assignedProperties' => function ($query) {
                $query->with('customer')->latest();
            }])
            ->withCount('assignedProperties')
            ->orderBy('name')
            ->get();

        $assignedPropertiesCount = $agents->sum('assigned_properties_count');

        return view('admin.properties.assigned-agents', compact('agents', 'assignedPropertiesCount'));
    }

    /**
     * Assign agent to property.
     */
    public function assignAgent(Request $request, Property $property)
    {
        $request->validate([
            'agent_id' => 'required|exists:users,id'
        ]);

        if ($property->agent_id !== null) {
            return back()->with('error', 'Property already assigned.');
        }

        $hasActiveAssignment = Property::where('agent_id', $request->agent_id)
            ->where('status', '!=', 'sold')
            ->exists();

        if ($hasActiveAssignment) {
            return back()->with('error', 'This agent already has an active property. Mark the current assignment as sold before assigning a new one.');
        }

        $property->agent_id = $request->agent_id;
        $property->save();

        if (Schema::hasTable('property_transactions')) {
            PropertyTransaction::where('property_id', $property->id)
                ->where('status', PropertyTransaction::REQUEST_PENDING)
                ->whereNull('agent_id')
                ->update(['agent_id' => $property->agent_id]);

            if ($property->customer_id && $property->status === 'reserved') {
                PropertyTransaction::updateOrCreate(
                    [
                        'property_id' => $property->id,
                        'customer_id' => $property->customer_id,
                    ],
                    [
                        'agent_id' => $property->agent_id,
                        'status' => 'reserved',
                        'last_message_at' => now(),
                    ]
                );
            }
        }

        $agent = User::find($request->agent_id);

        return redirect()->route('admin.properties.assigned-agents')->with('success', "Property '{$property->name}' assigned to {$agent->name}.");
    }

    /**
     * Unassign agent from property (for re-assignment post-deal).
     */
    public function unassignAgent(Property $property)
    {
        if ($property->agent_id === null) {
            return back()->with('error', 'Property not assigned.');
        }

        $property->agent_id = null;
        $property->save();

        if (Schema::hasTable('property_transactions')) {
            PropertyTransaction::where('property_id', $property->id)
                ->where('status', '!=', 'closed')
                ->update(['agent_id' => null]);
        }

        return back()->with('success', "Agent unassigned from '{$property->name}'. Ready for new assignment.");
    }
}
