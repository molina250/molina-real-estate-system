<x-app-layout>
    @php
        $fallbackImage = 'https://images.unsplash.com/photo-1600607687920-4e3b72124a37?auto=format&fit=crop&w=1800&q=85';
        $imageUrl = function (?string $path) use ($fallbackImage) {
            if (! $path) {
                return $fallbackImage;
            }

            return str_starts_with($path, 'http') ? $path : asset('storage/' . $path);
        };

        $galleryImages = collect([$property->thumbnail])
            ->merge($property->images->pluck('image_path'))
            ->filter()
            ->map(fn ($path) => $imageUrl($path))
            ->values();

        if ($galleryImages->isEmpty()) {
            $galleryImages = collect([$fallbackImage]);
        }

        $viewerRole = auth()->check() ? strtolower(trim(auth()->user()->role ?? '')) : null;
    @endphp

    <div
        x-data="{
            images: @js($galleryImages->values()->all()),
            index: 0,
            next() { this.index = this.images.length ? (this.index + 1) % this.images.length : 0 },
            previous() { this.index = this.images.length ? (this.index - 1 + this.images.length) % this.images.length : 0 }
        }"
        class="bg-slate-950 min-h-screen"
    >
        @if (session('success'))
            <div class="mx-auto w-full max-w-7xl px-8 pt-8 lg:px-24">
                <div class="border-l border-emerald-400/60 bg-emerald-400/10 px-5 py-4 text-sm font-light text-emerald-200">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto w-full max-w-7xl px-8 pt-8 lg:px-24">
                <div class="border-l border-red-400/60 bg-red-400/10 px-5 py-4 text-sm font-light text-red-200">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <div class="relative h-[65vh] w-full overflow-hidden">
            <img src="{{ $galleryImages->first() }}" class="w-full h-full object-cover opacity-60" alt="{{ $property->name }}">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 to-transparent"></div>
            
            <div class="absolute bottom-12 left-12 lg:left-24">
                <span class="px-3 py-1 bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-widest mb-4 inline-block">
                    {{ $property->status }}
                </span>
                <h1 class="text-5xl lg:text-7xl font-light text-white tracking-widest uppercase">{{ $property->name }}</h1>
                <p class="text-indigo-400 text-2xl font-bold mt-2">${{ number_format($property->price) }}</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-8 lg:px-24 py-20">
            <div>
                <h4 class="text-xs font-bold uppercase tracking-[0.3em] text-indigo-500 mb-6 pb-2 border-b border-white/5">The Residence</h4>
                <p class="text-slate-400 text-lg font-light leading-relaxed whitespace-pre-line">{{ $property->description }}</p>

                @php
                    $unitType = match ($property->type) {
                        'condo' => 'Flat / apartment',
                        'house' => 'House',
                        default => ucfirst($property->type ?? 'Residence'),
                    };
                @endphp

                <div class="mt-12">
                    <h4 class="mb-5 text-lg font-semibold text-white">Unit details</h4>
                    <div class="space-y-4 text-slate-200">
                        <div class="flex items-center gap-4">
                            <span class="flex h-6 w-6 items-center justify-center text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3.75 21h16.5M4.5 21V7.5L12 3l7.5 4.5V21M8.25 21v-4.5h7.5V21M8.25 10.5h.008v.008H8.25V10.5Zm3.75 0h.008v.008H12V10.5Zm3.75 0h.008v.008h-.008V10.5Z"></path>
                                </svg>
                            </span>
                            <span>{{ $unitType }}</span>
                        </div>

                        @if(! is_null($property->bedrooms) || ! is_null($property->bathrooms))
                            <div class="flex items-center gap-4">
                                <span class="flex h-6 w-6 items-center justify-center text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 18.75V9.75A2.25 2.25 0 0 1 5.25 7.5h13.5A2.25 2.25 0 0 1 21 9.75v9M3 18.75h18M3 18.75V21m18-2.25V21M6 13.5h15"></path>
                                    </svg>
                                </span>
                                <span>
                                    @if(! is_null($property->bedrooms))
                                        {{ $property->bedrooms }} bed{{ (int) $property->bedrooms === 1 ? '' : 's' }}
                                    @endif
                                    @if(! is_null($property->bedrooms) && ! is_null($property->bathrooms))
                                        &middot;
                                    @endif
                                    @if(! is_null($property->bathrooms))
                                        {{ $property->bathrooms }} bath{{ (int) $property->bathrooms === 1 ? '' : 's' }}
                                    @endif
                                </span>
                            </div>
                        @endif

                        @if($property->has_ac)
                            <div class="flex items-center gap-4">
                                <span class="flex h-6 w-6 items-center justify-center text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 3v18m0-18 3 3m-3-3-3 3m3 15 3-3m-3 3-3-3m-6-6h18M3 12l3-3m-3 3 3 3m15-3-3-3m3 3-3 3M5.636 5.636l12.728 12.728m-12.728 0L18.364 5.636"></path>
                                    </svg>
                                </span>
                                <span>AC available</span>
                            </div>
                        @endif

                        @if($property->has_launderette)
                            <div class="flex items-center gap-4">
                                <span class="flex h-6 w-6 items-center justify-center text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5.25 4.5h13.5v15H5.25v-15Zm3 3h7.5M8.25 16.5h.008v.008H8.25V16.5Zm7.5-4.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"></path>
                                    </svg>
                                </span>
                                <span>Launderette available</span>
                            </div>
                        @endif

                        @if($property->has_parking)
                            <div class="flex items-center gap-4">
                                <span class="flex h-6 w-6 items-center justify-center text-slate-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M6.75 18.75h-.375A2.625 2.625 0 0 1 3.75 16.125V13.5l1.5-4.5A2.25 2.25 0 0 1 7.385 7.5h9.23A2.25 2.25 0 0 1 18.75 9l1.5 4.5v2.625a2.625 2.625 0 0 1-2.625 2.625h-.375m-10.5 0a1.5 1.5 0 1 0 3 0m-3 0a1.5 1.5 0 1 1 3 0m7.5 0a1.5 1.5 0 1 0 3 0m-3 0a1.5 1.5 0 1 1 3 0M5.25 13.5h13.5"></path>
                                    </svg>
                                </span>
                                <span>Parking available</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                @if($galleryImages->count() > 0)
                    <h4 class="text-xs font-bold uppercase tracking-[0.3em] text-indigo-500 mt-16 mb-8">Interior Gallery</h4>
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-black">
                        <div class="relative">
                            <img :src="images[index]" alt="{{ $property->name }} gallery image" class="h-[70vh] w-full object-cover">

                            <button type="button" @click="previous()" class="absolute left-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/55 text-white backdrop-blur transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Previous gallery image">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"></path>
                                </svg>
                            </button>
                            <button type="button" @click="next()" class="absolute right-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/55 text-white backdrop-blur transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Next gallery image">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"></path>
                                </svg>
                            </button>

                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full border border-white/15 bg-black/60 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-white backdrop-blur" x-text="`${index + 1} / ${images.length}`"></div>
                        </div>

                        <div class="flex gap-3 overflow-x-auto border-t border-white/10 p-4">
                            @foreach($galleryImages as $galleryImage)
                                <button type="button" @click="index = {{ $loop->index }}" class="h-20 w-28 shrink-0 overflow-hidden rounded-lg border transition" :class="index === {{ $loop->index }} ? 'border-[#C5A880]' : 'border-white/10 opacity-70 hover:opacity-100'">
                                    <img src="{{ $galleryImage }}" alt="{{ $property->name }} thumbnail" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
