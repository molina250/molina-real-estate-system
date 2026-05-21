<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class PropertyController extends Controller
{
    /**
     * Displays all properties owned by the logged-in customer.
     */
    public function index()
    {
        $relations = ['agent', 'images'];

        if (Schema::hasTable('property_transactions')) {
            $relations[] = 'activeTransaction.messages';
        }

        $properties = Property::where('customer_id', Auth::id())
            ->with($relations)
            ->latest()
            ->get();

        return view('customer.properties.index', compact('properties'));
    }

    /**
     * Dashboard stats for customer.
     */
    /**
     * Buyer dashboard - show available properties for browsing.
     */
    public function dashboard()
    {
        $query = Property::where('status', 'available')
            ->with(['images', 'agent']);

        if ($search = request('search')) {
            $query->where(function ($propertyQuery) use ($search) {
                $propertyQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

                if (Schema::hasColumn('properties', 'location')) {
                    $propertyQuery->orWhere('location', 'like', "%{$search}%");
                }
            });
        }

        if ($type = request('type')) {
            if (in_array($type, ['condo', 'house'], true)) {
                $query->where('type', $type);
            }
        }

        match (request('price_range')) {
            'under-5m' => $query->where('price', '<', 5000000),
            '5m-15m' => $query->whereBetween('price', [5000000, 15000000]),
            '15m-30m' => $query->whereBetween('price', [15000000, 30000000]),
            'over-30m' => $query->where('price', '>', 30000000),
            default => null,
        };

        $availableProperties = $query
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        $customerReservations = Schema::hasTable('property_transactions')
            ? auth()->user()->customerTransactions()
                ->with(['property.images', 'property.agent', 'agent', 'messages'])
                ->latest('updated_at')
                ->get()
            : collect();

        return view('customer.dashboard', compact('availableProperties', 'customerReservations'));
    }

    public function create()
    {
        abort(403, 'Customers cannot submit listings. Listings must be submitted from the client portal.');
    }

    /**
     * Store new property.
     */
    public function store(Request $request)
    {
$request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'type' => 'required|in:house,condo',
            'location' => 'nullable|string|max:255',
            'bedrooms' => 'nullable|integer|min:0|max:20',
            'bathrooms' => 'nullable|integer|min:0|max:20',
            'has_ac' => 'nullable|boolean',
            'has_launderette' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
            'price' => 'required|numeric',
            'monthly_price' => 'nullable|numeric|min:0',
            'thumbnail' => 'required|image|max:5000',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:5000',
            'samples' => 'nullable|array',
            'samples.*' => 'image|max:5000',
        ]);

        $thumbnailPath = $request->file('thumbnail')->store('properties/thumbnails', 'public');

        // Calculate monthly price as at least 15% of the property price
        $minimumMonthlyPrice = $request->price * 0.15;
        $monthlyPrice = $request->filled('monthly_price') 
            ? max($request->monthly_price, $minimumMonthlyPrice) 
            : $minimumMonthlyPrice;

        $propertyData = [
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'price' => $request->price,
            'monthly_price' => $monthlyPrice,
            'thumbnail' => $thumbnailPath,
            'status' => 'available',
            'customer_id' => Auth::id(),
        ];

        if (Schema::hasColumn('properties', 'location')) {
            $propertyData['location'] = $request->location;
        }

        foreach (['bedrooms', 'bathrooms'] as $column) {
            if (Schema::hasColumn('properties', $column)) {
                $propertyData[$column] = $request->filled($column) ? (int) $request->input($column) : null;
            }
        }

        foreach (['has_ac', 'has_launderette', 'has_parking'] as $column) {
            if (Schema::hasColumn('properties', $column)) {
                $propertyData[$column] = $request->boolean($column);
            }
        }

        $property = Property::create($propertyData);

        $galleryImages = $request->hasFile('gallery_images')
            ? $request->file('gallery_images')
            : ($request->hasFile('samples') ? $request->file('samples') : []);

        foreach ($galleryImages as $image) {
            $path = $image->store('properties/samples', 'public');
            PropertyImage::create([
                'property_id' => $property->id,
                'image_path' => $path
            ]);
        }

        $redirectRoute = strtolower(trim(Auth::user()->role ?? '')) === 'client'
            ? 'client.dashboard'
            : 'customer.properties.index';

        return redirect()->route($redirectRoute)->with('success', 'Property successfully submitted for review!');
    }

    /**
     * Show edit form.
     */
    public function edit(Property $property)
    {
        if ($property->customer_id !== Auth::id()) { 
            abort(403); 
        }
        return view('customer.properties.edit', compact('property'));
    }

    /**
     * Update property.
     */
    public function update(Request $request, Property $property)
    {
        if ($property->customer_id !== Auth::id()) { 
            abort(403); 
        }
        
$data = $request->only(['name', 'description', 'type', 'status', 'price']);

        // Calculate monthly price as at least 15% of the property price
        if ($request->filled('price')) {
            $minimumMonthlyPrice = $request->price * 0.15;
            $monthlyPrice = $request->filled('monthly_price') 
                ? max($request->monthly_price, $minimumMonthlyPrice) 
                : $minimumMonthlyPrice;
            $data['monthly_price'] = $monthlyPrice;
        }

        if (Schema::hasColumn('properties', 'location')) {
            $data['location'] = $request->location;
        }

        if ($request->hasAny(['bedrooms', 'bathrooms', 'has_ac', 'has_launderette', 'has_parking'])) {
            foreach (['bedrooms', 'bathrooms'] as $column) {
                if (Schema::hasColumn('properties', $column)) {
                    $data[$column] = $request->filled($column) ? (int) $request->input($column) : null;
                }
            }

            foreach (['has_ac', 'has_launderette', 'has_parking'] as $column) {
                if (Schema::hasColumn('properties', $column)) {
                    $data[$column] = $request->boolean($column);
                }
            }
        }

        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($property->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('properties/thumbnails', 'public');
        }

        $property->update($data);

        $redirectRoute = strtolower(trim(Auth::user()->role ?? '')) === 'client'
            ? 'client.dashboard'
            : 'customer.properties.index';

        return redirect()->route($redirectRoute)->with('success', 'Property updated.');
    }

    /**
     * Delete property.
     */
    public function destroy(Property $property)
    {
        if ($property->customer_id !== Auth::id()) { 
            abort(403); 
        }

        $role = strtolower(trim(Auth::user()->role ?? ''));
        $redirectRoute = $role === 'client'
            ? 'client.dashboard'
            : 'customer.properties.index';

        if ($role === 'client' && $property->agent_id) {
            return redirect()->route($redirectRoute)
                ->with('error', 'Assigned properties cannot be cancelled from the client portal.');
        }

        Storage::disk('public')->delete($property->thumbnail);
        
        foreach($property->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $property->delete();

        return redirect()->route($redirectRoute)->with('success', 'Property submission cancelled.');
    }

    /**
     * Reserve a property (set customer_id and status to reserved)
     */
    public function reserve(Request $request, Property $property)
    {
        $data = $request->validate([
            'private_viewing_date' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($property->status !== 'available') {
            return redirect()->back()->with('error', 'Property is not available for reservation requests.');
        }

        if (! $property->agent_id) {
            return redirect()->to(route('customer.dashboard'))
                ->with('error', 'No assigned agent yet. This property cannot be reserved until an admin assigns an agent.');
        }

        if (! Schema::hasTable('property_transactions')) {
            return redirect()->back()->with('error', 'Reservation requests are not available yet.');
        }

        $existingRequest = PropertyTransaction::where('property_id', $property->id)
            ->where('customer_id', auth()->id())
            ->whereIn('status', PropertyTransaction::REQUEST_BLOCKING_STATUSES)
            ->first();

        if ($existingRequest) {
            return redirect()->to(route('customer.dashboard') . '#reservations')
                ->with('error', 'You already have an active request for this property.');
        }

        $transaction = PropertyTransaction::create([
            'property_id' => $property->id,
            'customer_id' => auth()->id(),
            'agent_id' => $property->agent_id,
            'status' => PropertyTransaction::REQUEST_PENDING,
            'viewing_at' => ! empty($data['private_viewing_date'])
                ? Carbon::parse($data['private_viewing_date'])->startOfDay()
                : null,
            'last_message_at' => now(),
        ]);

        if (! empty($data['message'])) {
            $transaction->messages()->create([
                'sender_id' => auth()->id(),
                'body' => $data['message'],
            ]);
        }

        return redirect()->to(route('customer.dashboard') . '#reservations')
            ->with('success', 'Reservation/inquiry request sent. The assigned agent will review it first.');
    }
}
