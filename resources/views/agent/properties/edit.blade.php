<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-white tracking-tight uppercase">Update Listing: {{ $property->name }}</h2>
    </x-slot>

    <div class="py-12 bg-slate-950">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 border border-white/10 rounded-3xl p-10 shadow-2xl">
                <form action="{{ route('agent.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="text-slate-400 text-xs uppercase tracking-[0.2em] font-bold block mb-2">Name</label>
                                <input type="text" name="name" value="{{ $property->name }}" class="block w-full bg-slate-950 border-slate-800 text-white rounded-xl py-3 px-4">
                            </div>
                            <div>
                                <label class="text-slate-400 text-xs uppercase tracking-[0.2em] font-bold block mb-2">Price ($)</label>
                                <input type="number" name="price" value="{{ $property->price }}" class="block w-full bg-slate-950 border-slate-800 text-white rounded-xl py-3 px-4">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-slate-400 text-xs uppercase tracking-[0.2em] font-bold block mb-2">Type</label>
                                    <select name="type" class="block w-full bg-slate-950 border-slate-800 text-white rounded-xl py-3 px-4">
                                        <option value="house" {{ $property->type == 'house' ? 'selected' : '' }}>House</option>
                                        <option value="condo" {{ $property->type == 'condo' ? 'selected' : '' }}>Condo</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-indigo-400 text-xs uppercase tracking-[0.2em] font-bold block mb-2">Status</label>
                                    <select name="status" class="block w-full bg-slate-950 border-slate-800 text-white rounded-xl py-3 px-4">
                                        <option value="available" {{ $property->status == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="reserved" {{ $property->status == 'reserved' ? 'selected' : '' }}>Reserved</option>
                                        <option value="sold" {{ $property->status == 'sold' ? 'selected' : '' }}>Sold</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="text-slate-400 text-xs uppercase tracking-[0.2em] font-bold block mb-2">Description</label>
                            <textarea name="description" rows="9" class="block w-full bg-slate-950 border-slate-800 text-white rounded-xl p-4">{{ $property->description }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <div class="p-6 border border-white/5 rounded-2xl bg-slate-950/50">
                            <label class="text-indigo-400 text-xs uppercase font-bold block mb-4">Replace Main Photo</label>
                            <input type="file" name="thumbnail" class="text-xs text-slate-500">
                        </div>
                        <div class="p-6 border border-white/5 rounded-2xl bg-slate-950/50">
                            <label class="text-slate-400 text-xs uppercase font-bold block mb-4">Add More Gallery Samples</label>
                            <input type="file" name="samples[]" multiple class="text-xs text-slate-500">
                        </div>
                    </div>

                    <button type="submit" class="mx-auto w-auto inline-flex justify-center items-center py-5 px-12 bg-white text-slate-900 hover:bg-indigo-500 hover:text-white transition-all font-bold tracking-[0.3em] uppercase rounded-2xl">Update Listing</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>