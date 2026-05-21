<x-app-layout>
    <div
        x-data="{
            addPropertyOpen: {{ $errors->any() ? 'true' : 'false' }},
            mainFileName: '',
            galleryFileCount: 0,
            monthlyPrice: 0
        }"
        @keydown.escape.window="addPropertyOpen = false"
    >
        @php
            $propertyStoreAction = Route::has('client.properties.store')
                ? route('client.properties.store')
                : route('customer.properties.store');
        @endphp

        @if (session('success'))
            <div class="bg-emerald-400/10 border-l border-emerald-400/60 px-5 py-4 text-sm font-light text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-400/10 border-l border-red-400/60 px-5 py-4 text-sm font-light text-red-200">
                {{ session('error') }}
            </div>
        @endif

        {{-- Welcome Header & Action Center --}}
        <header id="add-property" class="bg-slate-950 border-b border-white/10 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="py-20 text-center">
                    <h4 class="text-[#C5A880] tracking-[0.2em] text-xs font-bold uppercase mb-4">Seller Portal</h4>
                    <h1 class="text-4xl md:text-6xl font-light uppercase tracking-[0.18em] bg-gradient-to-r from-white via-white to-slate-300 bg-clip-text text-transparent mb-6 leading-tight">
                        Your Property<br><span class="font-black text-[#C5A880]">Portfolio</span>
                    </h1>
                    <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
                        Track your luxury listings, monitor sales status, and manage your portfolio.
                    </p>

                    <button
                        type="button"
                        @click="addPropertyOpen = true"
                        class="inline-flex items-center justify-center gap-3 px-8 sm:px-10 py-4 bg-[#C5A880] hover:bg-[#d4b98c] active:bg-[#c9ae7a] border border-[#C5A880] text-slate-950 font-black uppercase tracking-[0.2em] text-sm sm:text-base rounded-lg shadow-[0_0_35px_rgba(197,168,128,0.22)] hover:shadow-[0_0_45px_rgba(197,168,128,0.38)] transition-all duration-500 transform hover:-translate-y-0.5"
                    >
                        + ADD NEW PROPERTY
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>
                </div>

                {{-- Portfolio Stats Overview --}}
                <div class="py-12 border-t border-white/10">
                    @php
                        $properties = auth()->user()->propertiesAsCustomer()->get();
                        $totalProperties = $properties->count();
                        $propertiesSold = $properties->whereIn('status', ['sold', 'Sold'])->count();
                        $totalPortfolioValue = $properties->whereIn('status', ['available', 'active', 'Promoted'])->sum('price') ?? 0;
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="group bg-gradient-to-br from-slate-900/60 to-slate-950/60 border border-white/10 p-8 rounded-xl hover:border-[#C5A880]/40 hover:shadow-[0_0_30px_rgba(197,168,128,0.1)] transition-all duration-300 backdrop-blur-sm">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-slate-500 text-[11px] font-bold uppercase tracking-[0.2em] mb-2">Total Properties</p>
                                    <div class="text-5xl font-light text-white">{{ $totalProperties }}</div>
                                </div>
                                <div class="text-[#C5A880] opacity-20 group-hover:opacity-40 transition">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15A2.25 2.25 0 0 1 21.75 5.25v13.5A2.25 2.25 0 0 1 19.5 21H4.5A2.25 2.25 0 0 1 2.25 18.75V5.25A2.25 2.25 0 0 1 4.5 3Z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-slate-500 text-sm font-light">All properties submitted</p>
                        </div>

                        <div class="group bg-gradient-to-br from-slate-900/60 to-slate-950/60 border border-white/10 p-8 rounded-xl hover:border-[#C5A880]/40 hover:shadow-[0_0_30px_rgba(197,168,128,0.1)] transition-all duration-300 backdrop-blur-sm">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-slate-500 text-[11px] font-bold uppercase tracking-[0.2em] mb-2">Properties Sold</p>
                                    <div class="text-5xl font-light text-[#C5A880]">{{ $propertiesSold }}</div>
                                </div>
                                <div class="text-[#C5A880] opacity-20 group-hover:opacity-40 transition">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-slate-500 text-sm font-light">Successfully sold listings</p>
                        </div>

                        <div class="group bg-gradient-to-br from-slate-900/60 to-slate-950/60 border border-white/10 p-8 rounded-xl hover:border-[#C5A880]/40 hover:shadow-[0_0_30px_rgba(197,168,128,0.1)] transition-all duration-300 backdrop-blur-sm">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-slate-500 text-[11px] font-bold uppercase tracking-[0.2em] mb-2">Portfolio Value</p>
                                    <div class="text-5xl font-light text-[#C5A880]">${{ number_format($totalPortfolioValue) }}</div>
                                </div>
                                <div class="text-[#C5A880] opacity-20 group-hover:opacity-40 transition">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-slate-500 text-sm font-light">Active listings value</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Luxury Add Property Modal --}}
        <div
            x-show="addPropertyOpen"
            x-transition.opacity
            class="fixed inset-0 z-[100] overflow-y-auto px-4 py-6 sm:py-10"
            role="dialog"
            aria-modal="true"
            aria-labelledby="add-property-title"
            style="display: none;"
        >
            <div class="fixed inset-0 bg-black/85 backdrop-blur-md" @click="addPropertyOpen = false"></div>

            <div
                x-show="addPropertyOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-6 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-6 scale-95"
                class="relative w-full max-w-5xl mx-auto overflow-hidden rounded-lg border border-[#C5A880]/30 bg-[#0a0a0a] shadow-[0_30px_90px_rgba(0,0,0,0.65)]"
            >
                <div class="flex items-start justify-between gap-6 border-b border-white/10 px-6 py-6 sm:px-8">
                    <div>
                        <p class="text-[#C5A880] text-[11px] font-bold uppercase tracking-[0.28em] mb-3">Molina Estate</p>
                        <h2 id="add-property-title" class="text-2xl sm:text-3xl font-light text-white uppercase tracking-[0.18em]">Submit Listing</h2>
                    </div>
                    <button
                        type="button"
                        @click="addPropertyOpen = false"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/20 bg-white/5 text-slate-300 hover:border-white/40 hover:bg-white/10 hover:text-white transition-all duration-200 active:bg-white/15"
                        aria-label="Close add property form"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ $propertyStoreAction }}" enctype="multipart/form-data" class="px-6 py-6 sm:px-6">
                    @csrf

                    <div class="grid gap-6 lg:grid-cols-2">
                        <div class="space-y-5">
                            <div>
                                <label for="name" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Property Title</label>
                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="off"
                                    placeholder="Skyline Villa at Forbes Park"
                                    class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                >
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <label for="description" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Description</label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required
                                    placeholder="Describe the residence, finishes, views, amenities, and lifestyle details."
                                    class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                >{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div class="rounded-lg border border-white/10 bg-white/[0.03] p-5">
                                <h3 class="mb-5 text-base font-semibold text-white">Unit details</h3>

                                <div class="space-y-4">
                                    <div class="grid gap-4 sm:grid-cols-[2.5rem_minmax(0,1fr)] sm:items-center">
                                        <div class="flex h-9 w-9 items-center justify-center text-slate-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3.75 21h16.5M4.5 21V7.5L12 3l7.5 4.5V21M8.25 21v-4.5h7.5V21M8.25 10.5h.008v.008H8.25V10.5Zm3.75 0h.008v.008H12V10.5Zm3.75 0h.008v.008h-.008V10.5Zm-7.5 3h.008v.008H8.25V13.5Zm3.75 0h.008v.008H12V13.5Zm3.75 0h.008v.008h-.008V13.5Z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <label for="type" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Residence Type</label>
                                            <select
                                                id="type"
                                                name="type"
                                                required
                                                class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                            >
                                                <option value="condo" @selected(old('type') === 'condo')>Flat / Apartment</option>
                                                <option value="house" @selected(old('type') === 'house')>House</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-[2.5rem_minmax(0,1fr)] sm:items-center">
                                        <div class="flex h-9 w-9 items-center justify-center text-slate-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 18.75V9.75A2.25 2.25 0 0 1 5.25 7.5h13.5A2.25 2.25 0 0 1 21 9.75v9M3 18.75h18M3 18.75V21m18-2.25V21M6 7.5V4.875C6 3.84 6.84 3 7.875 3h3.75c1.035 0 1.875.84 1.875 1.875V7.5M6 13.5h15"></path>
                                            </svg>
                                        </div>
                                        <div class="grid gap-4 sm:grid-cols-2">
                                            <div>
                                                <label for="bedrooms" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Bedrooms</label>
                                                <input
                                                    id="bedrooms"
                                                    type="number"
                                                    name="bedrooms"
                                                    value="{{ old('bedrooms') }}"
                                                    min="0"
                                                    max="20"
                                                    placeholder="1"
                                                    class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                                >
                                                <x-input-error :messages="$errors->get('bedrooms')" class="mt-2" />
                                            </div>
                                            <div>
                                                <label for="bathrooms" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Bathrooms</label>
                                                <input
                                                    id="bathrooms"
                                                    type="number"
                                                    name="bathrooms"
                                                    value="{{ old('bathrooms') }}"
                                                    min="0"
                                                    max="20"
                                                    placeholder="1"
                                                    class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                                >
                                                <x-input-error :messages="$errors->get('bathrooms')" class="mt-2" />
                                            </div>
                                        </div>
                                    </div>

                                    <label class="grid cursor-pointer gap-4 rounded-lg border border-white/10 bg-black/30 px-4 py-3 transition hover:border-[#C5A880]/50 sm:grid-cols-[2.5rem_minmax(0,1fr)_auto] sm:items-center">
                                        <span class="flex h-9 w-9 items-center justify-center text-slate-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 3v18m0-18 3 3m-3-3-3 3m3 15 3-3m-3 3-3-3m-6-6h18M3 12l3-3m-3 3 3 3m15-3-3-3m3 3-3 3M5.636 5.636l12.728 12.728m-12.728 0L18.364 5.636"></path>
                                            </svg>
                                        </span>
                                        <span class="text-sm text-slate-200">AC available</span>
                                        <input type="checkbox" name="has_ac" value="1" @checked(old('has_ac')) class="h-5 w-5 rounded border-white/20 bg-black text-[#C5A880] focus:ring-[#C5A880]/40">
                                    </label>

                                    <label class="grid cursor-pointer gap-4 rounded-lg border border-white/10 bg-black/30 px-4 py-3 transition hover:border-[#C5A880]/50 sm:grid-cols-[2.5rem_minmax(0,1fr)_auto] sm:items-center">
                                        <span class="flex h-9 w-9 items-center justify-center text-slate-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M5.25 4.5h13.5v15H5.25v-15Zm3 3h7.5M8.25 16.5h.008v.008H8.25V16.5Zm7.5-4.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"></path>
                                            </svg>
                                        </span>
                                        <span class="text-sm text-slate-200">Launderette available</span>
                                        <input type="checkbox" name="has_launderette" value="1" @checked(old('has_launderette')) class="h-5 w-5 rounded border-white/20 bg-black text-[#C5A880] focus:ring-[#C5A880]/40">
                                    </label>

                                    <label class="grid cursor-pointer gap-4 rounded-lg border border-white/10 bg-black/30 px-4 py-3 transition hover:border-[#C5A880]/50 sm:grid-cols-[2.5rem_minmax(0,1fr)_auto] sm:items-center">
                                        <span class="flex h-9 w-9 items-center justify-center text-slate-400">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M6.75 18.75h-.375A2.625 2.625 0 0 1 3.75 16.125V13.5l1.5-4.5A2.25 2.25 0 0 1 7.385 7.5h9.23A2.25 2.25 0 0 1 18.75 9l1.5 4.5v2.625a2.625 2.625 0 0 1-2.625 2.625h-.375m-10.5 0a1.5 1.5 0 1 0 3 0m-3 0a1.5 1.5 0 1 1 3 0m7.5 0a1.5 1.5 0 1 0 3 0m-3 0a1.5 1.5 0 1 1 3 0M5.25 13.5h13.5"></path>
                                            </svg>
                                        </span>
                                        <span class="text-sm text-slate-200">Parking available</span>
                                        <input type="checkbox" name="has_parking" value="1" @checked(old('has_parking')) class="h-5 w-5 rounded border-white/20 bg-black text-[#C5A880] focus:ring-[#C5A880]/40">
                                    </label>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="price" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Price</label>
                                    <input
                                        id="price"
                                        type="number"
                                        name="price"
                                        value="{{ old('price') }}"
                                        min="0"
                                        step="0.01"
                                        required
                                        placeholder="0.00"
                                        x-on:input="monthlyPrice = ($event.target.value * 0.15).toFixed(2)"
                                        class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                    >
                                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="monthly_price" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Monthly Price (15%)</label>
                                    <div class="relative">
                                        <input
                                            id="monthly_price"
                                            type="number"
                                            name="monthly_price"
                                            x-model="monthlyPrice"
                                            step="0.01"
                                            min="0"
                                            placeholder="0.00"
                                            class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                        >
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 text-xs">Auto-calculated (15% of price)</span>
                                    </div>
                                    <x-input-error :messages="$errors->get('monthly_price')" class="mt-2" />
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="location" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Location / Address</label>
                                    <input
                                        id="location"
                                        type="text"
                                        name="location"
                                        value="{{ old('location') }}"
                                        required
                                        autocomplete="street-address"
                                        placeholder="Makati, Metro Manila"
                                        class="block w-full rounded-lg bg-black/50 border border-white/20 px-4 py-3.5 text-white placeholder:text-slate-600 shadow-inner focus:border-[#C5A880] focus:ring-[#C5A880]/40 transition"
                                    >
                                    <x-input-error :messages="$errors->get('location')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="thumbnail" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Main Profile Picture</label>
                                <label
                                    for="thumbnail"
                                    class="group flex min-h-52 cursor-pointer flex-col items-center justify-center rounded-lg border border-dashed border-[#C5A880]/50 bg-black/50 px-6 py-8 text-center hover:border-[#C5A880] hover:bg-[#C5A880]/10 focus-within:border-[#C5A880] focus-within:ring-2 focus-within:ring-[#C5A880]/30 transition"
                                >
                                    <svg class="h-10 w-10 text-[#C5A880] mb-4 group-hover:scale-105 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94a3 3 0 0 1 4.243 4.243L8.56 18.31a1.5 1.5 0 1 1-2.121-2.121l9.879-9.879"></path>
                                    </svg>
                                    <span class="text-sm font-bold uppercase tracking-[0.2em] text-white" x-text="mainFileName || 'Choose Cover Image'"></span>
                                    <span class="mt-3 text-xs text-slate-500">JPG, PNG, or WEBP up to 5MB</span>
                                    <input
                                        id="thumbnail"
                                        type="file"
                                        name="thumbnail"
                                        accept="image/*"
                                        required
                                        class="sr-only"
                                        @change="mainFileName = $event.target.files[0]?.name || ''"
                                    >
                                </label>
                                <x-input-error :messages="$errors->get('thumbnail')" class="mt-2" />
                            </div>

                            <div>
                                <label for="gallery_images" class="block text-[11px] font-bold text-slate-300 mb-2 uppercase tracking-[0.22em]">Gallery Pictures</label>
                                <label
                                    for="gallery_images"
                                    class="group flex min-h-44 cursor-pointer flex-col items-center justify-center rounded-lg border border-dashed border-white/20 bg-black/50 px-6 py-7 text-center hover:border-[#C5A880]/80 hover:bg-white/[0.03] focus-within:border-[#C5A880] focus-within:ring-2 focus-within:ring-[#C5A880]/30 transition"
                                >
                                    <svg class="h-9 w-9 text-slate-400 mb-4 group-hover:text-[#C5A880] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"></path>
                                    </svg>
                                    <span class="text-sm font-bold uppercase tracking-[0.2em] text-white" x-text="galleryFileCount ? `${galleryFileCount} Image${galleryFileCount === 1 ? '' : 's'} Selected` : 'Add Gallery Images'"></span>
                                    <span class="mt-3 text-xs text-slate-500">Select multiple interior, exterior, and amenity photos</span>
                                    <input
                                        id="gallery_images"
                                        type="file"
                                        name="gallery_images[]"
                                        accept="image/*"
                                        multiple
                                        class="sr-only"
                                        @change="galleryFileCount = $event.target.files.length"
                                    >
                                </label>
                                <x-input-error :messages="$errors->get('gallery_images')" class="mt-2" />
                                <x-input-error :messages="$errors->get('gallery_images.*')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-white/10 pt-6">
                        <div class="flex flex-wrap items-center justify-end gap-3">
                            <button
                                type="button"
                                @click="addPropertyOpen = false"
                                class="inline-flex h-11 shrink-0 items-center justify-center rounded-lg border border-white/20 bg-white/5 px-6 text-xs font-bold uppercase tracking-[0.18em] text-slate-300 transition-all duration-200 hover:border-white/40 hover:bg-white/10 hover:text-white active:bg-white/15"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="inline-flex h-11 shrink-0 items-center justify-center rounded-lg bg-[#C5A880] px-8 text-xs font-black uppercase tracking-[0.18em] text-slate-950 shadow-[0_0_35px_rgba(197,168,128,0.2)] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#d4b98c] hover:shadow-[0_0_45px_rgba(197,168,128,0.3)] active:bg-[#c9ae7a]"
                            >
                                Submit Listing
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <main class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto bg-slate-950 space-y-16">
            {{-- My Properties --}}
            <section id="properties">
                <div class="mb-10">
                    <h2 class="text-3xl font-light text-white uppercase tracking-[0.2em] mb-2">My Properties</h2>
                    <p class="text-slate-400 text-lg font-light">Status and quick actions for your portfolio</p>
                </div>

                @php
                    $myProperties = auth()->user()->propertiesAsCustomer()->with('images')->latest()->take(9)->get();
                @endphp

                @if($myProperties->count() > 0)
                    <div class="bg-slate-900/50 border border-white/10 rounded-lg overflow-hidden shadow-2xl">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-slate-950/50 border-b border-white/10 uppercase tracking-[0.2em] text-[10px] text-slate-500 font-bold">
                                        <th class="p-6 text-left">Property</th>
                                        <th class="p-6 text-right">Price</th>
                                        <th class="p-6 text-center">Status</th>
                                        <th class="p-6 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @foreach($myProperties as $property)
                                        @php
                                            $normalizedStatus = strtolower($property->status ?? 'draft');
                                            $statusConfig = match($normalizedStatus) {
                                                'promoted', 'active', 'available' => ['bg-emerald-500/20 border-emerald-500/40 text-emerald-400', 'Active'],
                                                'pending review', 'pending' => ['bg-amber-500/20 border-amber-500/40 text-amber-400', 'Pending Review'],
                                                'reserved' => ['bg-blue-500/20 border-blue-500/40 text-blue-300', 'Reserved'],
                                                'sold' => ['bg-slate-500/20 border-slate-500/40 text-slate-400', 'Sold'],
                                                default => ['bg-slate-700/20 border-slate-700/40 text-slate-500', ucfirst($property->status ?? 'Draft')]
                                            };

                                            $rawThumbnail = $property->thumbnail ?? $property->images->first()?->image_path;
                                            $thumbnail = $rawThumbnail
                                                ? (str_starts_with($rawThumbnail, 'http') ? $rawThumbnail : asset('storage/' . $rawThumbnail))
                                                : 'https://images.unsplash.com/photo-1600607687920-4e3b72124a37?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                                        @endphp
                                        <tr class="hover:bg-slate-800/50 transition-colors group">
                                            <td class="p-6 font-light">
                                                <div class="flex items-center space-x-4">
                                                    <div class="w-16 h-16 rounded-lg overflow-hidden bg-slate-800 flex-shrink-0">
                                                        <img src="{{ $thumbnail }}" alt="{{ $property->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                                    </div>
                                                    <div>
                                                        <h4 class="font-bold text-white text-sm uppercase tracking-wide mb-1 line-clamp-1">{{ $property->name }}</h4>
                                                        <p class="text-slate-500 text-[11px]">{{ $property->location ?? ucfirst($property->type ?? 'Residence') }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-6 text-right">
                                                <span class="text-[#C5A880] font-black text-lg">${{ number_format($property->price ?? 0) }}</span>
                                            </td>
                                            <td class="p-6 text-center">
                                                <span class="px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-[0.2em] {{ $statusConfig[0] }} border inline-block">
                                                    {{ $statusConfig[1] }}
                                                </span>
                                            </td>
                                            <td class="p-6 text-right">
                                                <div class="flex items-center justify-end gap-3">
                                                    <a href="{{ route('properties.show', $property) }}" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-[0.15em] text-[#C5A880] hover:text-[#d4b98c] border border-[#C5A880]/30 hover:border-[#C5A880]/60 rounded-lg bg-[#C5A880]/5 hover:bg-[#C5A880]/10 transition-all duration-200">
                                                    View
                                                </a>
                                                @if(Route::has('client.properties.edit'))
                                                    <a href="{{ route('client.properties.edit', $property) }}" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-[0.15em] text-slate-300 hover:text-white border border-white/20 hover:border-white/40 rounded-lg bg-white/5 hover:bg-white/10 transition-all duration-200">
                                                    Edit
                                                </a>
                                                @elseif(strtolower(trim(auth()->user()->role ?? '')) === 'customer' && Route::has('customer.properties.edit'))
                                                    <a href="{{ route('customer.properties.edit', $property) }}" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-[0.15em] text-slate-300 hover:text-white border border-white/20 hover:border-white/40 rounded-lg bg-white/5 hover:bg-white/10 transition-all duration-200">
                                                    Edit
                                                </a>
                                                @endif
                                                @if(! $property->agent_id && Route::has('client.properties.destroy'))
                                                    <form method="POST" action="{{ route('client.properties.destroy', $property) }}" onsubmit="return confirm('Cancel this property submission?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-bold uppercase tracking-[0.15em] text-red-300 hover:text-slate-950 border border-red-400/30 hover:border-red-400 rounded-lg bg-red-400/5 hover:bg-red-400 transition-all duration-200">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <p class="border-l border-[#C5A880]/50 pl-4 text-slate-400 text-base sm:text-lg font-light">
                        Your portfolio is currently empty. Add a property to begin.
                    </p>
                @endif
            </section>
        </main>
    </div>
</x-app-layout>
