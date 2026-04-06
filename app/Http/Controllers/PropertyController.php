<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // READ: Everyone can view the list
    public function index()
    {
        $properties = Property::all();
        return view('properties.index', compact('properties'));
    }

    // CREATE: Show form (Admin Only)
    public function create()
    {
        if(auth()->user()->role !== 'admin') abort(403, 'Unauthorized action.');
        return view('properties.create');
    }

    // CREATE: Save to database (Admin Only)
    public function store(Request $request)
    {
        if(auth()->user()->role !== 'admin') abort(403);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|string'
        ]);

        Property::create($request->all());
        return redirect()->route('properties.index')->with('success', 'Property Added!');
    }

    // UPDATE: Show edit form (Admin Only)
    public function edit(Property $property)
    {
        if(auth()->user()->role !== 'admin') abort(403);
        return view('properties.edit', compact('property'));
    }

    // UPDATE: Save changes (Admin Only)
    public function update(Request $request, Property $property)
    {
        if(auth()->user()->role !== 'admin') abort(403);

        $property->update($request->all());
        return redirect()->route('properties.index')->with('success', 'Property Updated!');
    }

    // DELETE: Remove record (Admin Only)
    public function destroy(Property $property)
    {
        if(auth()->user()->role !== 'admin') abort(403);
        
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Property Deleted!');
    }
}