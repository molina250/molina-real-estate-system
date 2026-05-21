<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Display the public catalog of luxury properties for Clients.
     */
    public function index()
    {
        // Fetch properties that are available, newest first
        $properties = Property::where('status', '!=', 'sold')->latest()->get();
        
        // This explicitly points to the public properties.blade.php file
        return view('properties', compact('properties'));
    }

    /**
     * Display a single property's details.
     */
    public function show(Property $property)
    {
        // Load the gallery images so the client can see the interior shots
        $property->load('images');
        
        return view('properties.show', compact('property'));
    }
}