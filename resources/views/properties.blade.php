<x-app-layout>
    <div class="bg-slate-950 border-b border-white/5 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h4 class="text-indigo-500 tracking-[0.4em] text-xs font-bold uppercase mb-4">Curated Collection</h4>
            <h1 class="text-5xl font-light text-white tracking-widest uppercase mb-4">Exclusive Listings</h1>
        </div>
    </div>

    <div class="bg-slate-900 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6 mb-16">
                <h2 class="text-3xl font-light text-white tracking-[0.2em] uppercase">Private Houses</h2>
                <div class="h-px bg-white/10 flex-grow"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($properties->where('type', 'house') as $house)
                    <div class="bg-slate-950 rounded-sm overflow-hidden border border-white/5 group hover:border-indigo-500/40 transition-all duration-500">
                        <div class="h-72 overflow-hidden relative">
                            <img src="{{ asset('storage/' . $house->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="{{ $house->name }}">
                        </div>
                        <div class="p-8">
                            <h3 class="text-xl text-white font-light tracking-widest uppercase mb-2">{{ $house->name }}</h3>
                            <p class="text-slate-500 text-xs mb-6 uppercase tracking-wider italic truncate">{{ $house->description }}</p>
                            <div class="flex justify-between items-center pt-6 border-t border-white/5">
                                <span class="text-white font-light tracking-widest">${{ number_format($house->price) }}</span>
                                <a href="{{ route('properties.show', $house->id) }}" class="text-indigo-400 text-[10px] uppercase font-bold tracking-[0.2em] hover:text-white transition-colors">Details →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center border border-dashed border-white/10 rounded-xl">
                        <p class="text-slate-500 uppercase tracking-[0.3em] text-xs font-light">No Houses currently listed.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-slate-950 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6 mb-16">
                <div class="h-px bg-white/10 flex-grow"></div>
                <h2 class="text-3xl font-light text-white tracking-[0.2em] uppercase">Luxury Condominiums</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($properties->where('type', 'condo') as $condo)
                    <div class="bg-slate-900/50 rounded-sm overflow-hidden border border-white/5 group hover:border-indigo-500/40 transition-all duration-500">
                        <div class="h-72 overflow-hidden relative">
                            <img src="{{ asset('storage/' . $condo->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="{{ $condo->name }}">
                        </div>
                        <div class="p-8">
                            <h3 class="text-xl text-white font-light tracking-widest uppercase mb-2">{{ $condo->name }}</h3>
                            <p class="text-slate-500 text-xs mb-6 uppercase tracking-wider italic truncate">{{ $condo->description }}</p>
                            <div class="flex justify-between items-center pt-6 border-t border-white/5">
                                <span class="text-white font-light tracking-widest">${{ number_format($condo->price) }}</span>
                                <a href="{{ route('properties.show', $condo->id) }}" class="text-indigo-400 text-[10px] uppercase font-bold tracking-[0.2em] hover:text-white transition-colors">Details →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center border border-dashed border-white/10 rounded-xl">
                        <p class="text-slate-500 uppercase tracking-[0.3em] text-xs font-light">No Condos currently listed.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>