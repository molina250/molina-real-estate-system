<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-white tracking-tight">Edit Property</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-slate-900 p-8 border border-white/5 shadow-2xl sm:rounded-3xl">
            <form method="POST" action="{{ route('properties.update', $property->id) }}" class="space-y-6">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Property Title</label>
                    <input type="text" name="title" value="{{ $property->title }}" required class="block w-full bg-slate-950 border border-slate-800 text-white rounded-xl shadow-inner focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 transition-all duration-300">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Description</label>
                    <textarea name="description" required rows="4" class="block w-full bg-slate-950 border border-slate-800 text-white rounded-xl shadow-inner focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 transition-all duration-300">{{ $property->description }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Price (₱)</label>
                        <input type="number" name="price" value="{{ $property->price }}" required class="block w-full bg-slate-950 border border-slate-800 text-white rounded-xl shadow-inner focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 transition-all duration-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2 uppercase tracking-wide">Status</label>
                        <select name="status" class="block w-full bg-slate-950 border border-slate-800 text-white rounded-xl shadow-inner focus:border-indigo-500 focus:ring focus:ring-indigo-500/20 transition-all duration-300">
                            <option value="Available" {{ $property->status == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Sold" {{ $property->status == 'Sold' ? 'selected' : '' }}>Sold</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-xl shadow-[0_4px_14px_0_rgba(99,102,241,0.39)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.23)] hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-sm">
                    Update Property
                </button>
            </form>
        </div>
    </div>
</x-app-layout>