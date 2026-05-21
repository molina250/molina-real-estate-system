<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white tracking-tight uppercase">Edit Property</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 p-8 border border-white/5 shadow-2xl rounded-3xl">
                <form method="POST" action="{{ route('customer.properties.update', $property) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Property Title</label>
                        <x-text-input name="name" :value="old('name', $property->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-white shadow-inner focus:border-indigo-500 focus:ring-indigo-500/20 transition-all" required>{{ old('description', $property->description) }}</textarea>
                    </div>
<div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Type</label>
                            <select name="type" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-white shadow-inner focus:border-indigo-500">
                                <option value="house" {{ $property->type == 'house' ? 'selected' : '' }}>House</option>
                                <option value="condo" {{ $property->type == 'condo' ? 'selected' : '' }}>Condo</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Price</label>
                            <x-text-input name="price" type="number" :value="old('price', $property->price)" required />
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Monthly Price (15%)</label>
                            <x-text-input name="monthly_price" type="number" :value="old('monthly_price', $property->monthly_price)" />
                            <p class="text-xs text-slate-500 mt-1">Auto-calculated as at least 15% of price</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Status</label>
                            <select name="status" class="w-full bg-slate-950 border border-slate-800 rounded-xl p-4 text-white shadow-inner focus:border-indigo-500">
                                <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="reserved" {{ old('status', $property->status) == 'reserved' ? 'selected' : '' }}>Reserved</option>
                                <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Current Thumbnail</label>
                        <img src="{{ asset('storage/' . $property->thumbnail) }}" class="w-32 h-32 object-cover rounded-xl shadow-2xl mb-4">
                        <input type="file" name="thumbnail" class="block w-full text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 bg-slate-950 border border-slate-800 rounded-xl shadow-inner">
                    </div>
                    <div class="flex gap-4 justify-end">
                        <a href="{{ route('customer.properties.index') }}" class="inline-flex justify-center items-center text-center bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold py-3 px-6 rounded-xl transition-all uppercase tracking-wider text-sm">Cancel</a>
                        <button type="submit" class="inline-flex justify-center items-center bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all uppercase tracking-wider text-sm">Update Listing</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

