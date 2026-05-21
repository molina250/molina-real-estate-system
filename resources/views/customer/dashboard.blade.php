<x-app-layout>
    @php
        $placeholderImages = [
            'https://images.unsplash.com/photo-1600607687920-4e3b72124a37?auto=format&fit=crop&w=1400&q=85',
            'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1400&q=85',
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1400&q=85',
        ];

        $imageUrl = function (?string $path, int $fallbackIndex = 0) use ($placeholderImages) {
            if (! $path) {
                return $placeholderImages[$fallbackIndex % count($placeholderImages)];
            }

            return str_starts_with($path, 'http') ? $path : asset('storage/' . $path);
        };

        $formatPropertyType = function (?string $type) {
            return match ($type) {
                'condo' => 'Condo',
                'house' => 'House',
                default => ucfirst($type ?? 'Residence'),
            };
        };

        $propertyCards = $availableProperties->getCollection()->values()->map(function ($property, $index) use ($imageUrl, $formatPropertyType) {
            $gallery = collect([$property->thumbnail])
                ->merge($property->images->pluck('image_path'))
                ->filter()
                ->map(fn ($path) => $imageUrl($path, $index))
                ->values();

            if ($gallery->isEmpty()) {
                $gallery = collect([$imageUrl(null, $index), $imageUrl(null, $index + 1), $imageUrl(null, $index + 2)]);
            }

            return [
                'id' => $property->id,
                'name' => $property->name,
                'type' => $formatPropertyType($property->type),
                'location' => $property->location ?? 'Private address on request',
                'has_agent' => (bool) $property->agent_id,
                'agent' => $property->agent?->name ?? 'No assigned agent yet',
                'agent_email' => $property->agent?->email ?? null,
                'price' => '$' . number_format($property->price, 0),
                'image' => $gallery->first(),
                'gallery' => $gallery->values()->all(),
                'show_url' => route('properties.show', $property),
            ];
        });

        $requestStatusMeta = [
            \App\Models\PropertyTransaction::REQUEST_PENDING => ['Agent Review', 'border-amber-400/40 bg-amber-400/10 text-amber-300', false],
            \App\Models\PropertyTransaction::REQUEST_DECLINED => ['Declined', 'border-red-400/40 bg-red-400/10 text-red-300', false],
            \App\Models\PropertyTransaction::REQUEST_CANCELLED => ['Cancelled', 'border-red-400/40 bg-red-400/10 text-red-300', false],
            'reserved' => ['Accepted', 'border-[#C5A880]/40 bg-[#C5A880]/10 text-[#C5A880]', true],
            'viewing_scheduled' => ['Viewing Scheduled', 'border-blue-400/40 bg-blue-400/10 text-blue-300', true],
            'offer_negotiation' => ['Offer Negotiation', 'border-amber-400/40 bg-amber-400/10 text-amber-300', true],
            'closed' => ['Closed', 'border-slate-400/40 bg-slate-400/10 text-slate-300', false],
            'cancelled' => ['Cancelled', 'border-red-400/40 bg-red-400/10 text-red-300', false],
        ];

        $reservationCards = $customerReservations->values()->map(function ($transaction, $index) use ($imageUrl, $formatPropertyType, $requestStatusMeta) {
            $reservation = $transaction->property;

            if (! $reservation) {
                return null;
            }

            $meta = $requestStatusMeta[$transaction->status] ?? ['Pending', 'border-slate-500/40 bg-slate-500/10 text-slate-300', false];
            $canOpenTransaction = $meta[2] && $transaction->agent_id;
            $unreadMessages = $canOpenTransaction
                ? $transaction->messages
                    ->filter(fn ($message) => (int) $message->sender_id !== (int) auth()->id() && is_null($message->read_at))
                    ->count()
                : 0;

            return [
                'id' => $reservation->id,
                'transaction_id' => $transaction->id,
                'name' => $reservation->name,
                'type' => $formatPropertyType($reservation->type),
                'location' => $reservation->location ?? 'Private address on request',
                'agent' => $transaction->agent?->name ?? $reservation->agent?->name ?? 'Pending Assignment',
                'agent_email' => $transaction->agent?->email ?? $reservation->agent?->email ?? 'inquiries@molinaestate.com',
                'price' => '$' . number_format($reservation->price, 0),
                'image' => $imageUrl($reservation->thumbnail, $index),
                'gallery' => [$imageUrl($reservation->thumbnail, $index)],
                'show_url' => route('properties.show', $reservation),
                'status' => $meta[0],
                'raw_status' => $transaction->status,
                'status_class' => $meta[1],
                'viewing_date' => $transaction->viewing_at?->format('M d, Y') ?? 'Not scheduled',
                'viewing_date_value' => $transaction->viewing_at?->format('Y-m-d'),
                'can_manage_request' => $transaction->status === \App\Models\PropertyTransaction::REQUEST_PENDING,
                'can_open_transaction' => $canOpenTransaction,
                'unread_messages' => $unreadMessages,
                'schedule_url' => route('customer.reservations.schedule', $transaction),
                'cancel_url' => route('customer.reservations.cancel', $transaction),
            ];
        })->filter()->values();
    @endphp

    <main
        x-data="customerDashboard()"
        @keydown.escape.window="closeModal()"
        class="bg-[#0a0a0a] text-slate-200"
    >
        @if (session('success'))
            <div class="mx-auto mb-8 w-full max-w-[1600px] border-l border-emerald-400/60 bg-emerald-400/10 px-5 py-4 text-sm font-light text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto mb-8 w-full max-w-[1600px] border-l border-red-400/60 bg-red-400/10 px-5 py-4 text-sm font-light text-red-200">
                {{ session('error') }}
            </div>
        @endif

        {{-- Cinematic Buyer Hero & Search --}}
        <section class="relative -mx-4 -mt-10 overflow-hidden px-4 py-24 md:-mx-8 md:px-8 lg:-mx-16 lg:px-16 2xl:-mx-20 2xl:px-20">
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1600607688969-a5bfcd646154?auto=format&fit=crop&w=1800&q=85"
                    alt=""
                    class="h-full w-full object-cover opacity-35"
                >
                <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-slate-950/80 to-slate-950"></div>
            </div>

            <div class="relative mx-auto w-full max-w-[1600px]">
                <div class="max-w-4xl">
                    <p class="mb-5 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">Private Buyer Salon</p>
                    <h1 class="text-4xl font-extralight uppercase leading-tight tracking-[0.22em] text-white sm:text-6xl lg:text-7xl">
                        Discover Your<br>
                        <span class="text-[#C5A880]">Next Masterpiece</span>
                    </h1>
                    <p class="mt-8 max-w-2xl text-base font-light leading-8 text-slate-300 sm:text-lg">
                        Explore a curated collection of houses and condominiums selected for rare architecture, location, and quiet prestige.
                    </p>
                </div>

                <form method="GET" action="{{ route('customer.dashboard') }}" class="mt-12 grid gap-3 rounded-[2rem] border border-white/10 bg-white/[0.06] p-2 shadow-[0_30px_90px_rgba(0,0,0,0.45)] backdrop-blur-2xl lg:grid-cols-[minmax(0,1fr)_180px_220px_auto]">
                    <label for="search" class="sr-only">Search properties</label>
                    <div class="flex items-center gap-3 rounded-full bg-black/45 px-5 focus-within:ring-1 focus-within:ring-[#C5A880]/60">
                        <svg class="h-5 w-5 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"></path>
                        </svg>
                        <input
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search by residence, city, or architectural detail"
                            class="w-full border-0 bg-transparent py-4 text-sm font-light text-white placeholder:text-slate-500 focus:ring-0"
                        >
                    </div>

                    <label for="type" class="sr-only">Property type</label>
                    <select id="type" name="type" class="rounded-full border-0 bg-black/45 px-5 py-4 text-sm font-light text-white focus:ring-1 focus:ring-[#C5A880]/60">
                        <option class="bg-slate-950" value="">All Types</option>
                        <option class="bg-slate-950" value="condo" @selected(request('type') === 'condo')>Condo</option>
                        <option class="bg-slate-950" value="house" @selected(request('type') === 'house')>House</option>
                    </select>

                    <label for="price_range" class="sr-only">Price range</label>
                    <select id="price_range" name="price_range" class="rounded-full border-0 bg-black/45 px-5 py-4 text-sm font-light text-white focus:ring-1 focus:ring-[#C5A880]/60">
                        <option class="bg-slate-950" value="">Any Price</option>
                        <option class="bg-slate-950" value="under-5m" @selected(request('price_range') === 'under-5m')>Under $5M</option>
                        <option class="bg-slate-950" value="5m-15m" @selected(request('price_range') === '5m-15m')>$5M - $15M</option>
                        <option class="bg-slate-950" value="15m-30m" @selected(request('price_range') === '15m-30m')>$15M - $30M</option>
                        <option class="bg-slate-950" value="over-30m" @selected(request('price_range') === 'over-30m')>Over $30M</option>
                    </select>

                    <button type="submit" class="rounded-full bg-[#C5A880] px-8 py-4 text-sm font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                        Search
                    </button>
                </form>
            </div>
        </section>

        <div class="mx-auto w-full max-w-[1600px] space-y-24 pb-24">
            {{-- Exclusive Collection --}}
            <section>
                <div class="mb-12 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">The Exclusive Collection</p>
                        <h2 class="text-3xl font-extralight uppercase tracking-[0.24em] text-white sm:text-4xl">Available Residences</h2>
                    </div>
                    <p class="max-w-xl text-sm font-light leading-7 text-slate-400">
                        Each property is presented as a private viewing candidate, with gallery access and a reservation/inquiry request path.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 xl:grid-cols-3">
                    @forelse($propertyCards as $property)
                        <article class="group relative min-h-[520px] overflow-hidden rounded-lg bg-white/[0.03] shadow-[0_30px_90px_rgba(0,0,0,0.42)] ring-1 ring-white/10 transition duration-700 hover:-translate-y-1 hover:ring-[#C5A880]/50">
                        <img src="{{ $property['image'] }}" alt="{{ $property['name'] }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/45 to-transparent"></div>
                        <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-black/45 to-transparent"></div>

                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                            <div class="mb-5 flex items-center justify-between gap-3">
                                <span class="rounded-full border border-[#C5A880]/40 bg-[#C5A880]/10 px-4 py-1.5 text-[10px] font-bold uppercase tracking-[0.24em] text-[#C5A880]">{{ $property['type'] }}</span>
                                <span class="text-2xl font-light text-[#C5A880]">{{ $property['price'] }}</span>
                            </div>
                            <h3 class="max-w-2xl text-2xl font-extralight uppercase tracking-[0.18em] text-white sm:text-3xl">{{ $property['name'] }}</h3>
                            <p class="mt-3 text-sm font-light leading-6 text-slate-300">{{ $property['location'] }} &middot; {{ $property['agent'] }}</p>

                            <div class="mt-7 grid grid-cols-2 gap-3">
                                <button type="button" @click="openModal('gallery', @js($property))" class="rounded-full border border-white/15 bg-white/10 px-4 py-3 text-[10px] font-bold uppercase tracking-[0.18em] text-white backdrop-blur transition hover:border-[#C5A880] hover:text-[#C5A880]">
                                    View Gallery
                                </button>
                                <a href="{{ $property['show_url'] }}" class="rounded-full border border-white/15 bg-white/10 px-4 py-3 text-center text-[10px] font-bold uppercase tracking-[0.18em] text-white backdrop-blur transition hover:border-[#C5A880] hover:text-[#C5A880]">
                                    Details
                                </a>
                                <button type="button" @click="requestReservation(@js($property))" class="col-span-2 rounded-full bg-[#C5A880] px-4 py-3 text-[10px] font-black uppercase tracking-[0.18em] text-slate-950 transition hover:bg-[#d8bf95]">
                                    Request Reservation / Inquiry
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full border-l border-[#C5A880]/50 pl-5">
                        <h3 class="text-2xl font-extralight uppercase tracking-[0.24em] text-white">No Residences Found</h3>
                        <p class="mt-3 text-slate-400">Refine your search to reveal more private opportunities.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-14">
                {{ $availableProperties->appends(request()->query())->links() }}
            </div>
        </section>

        {{-- Reservation Requests --}}
        <section id="reservations">
            <div class="mb-10">
                <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">My Reservations</p>
                <h2 class="text-3xl font-extralight uppercase tracking-[0.24em] text-white sm:text-4xl">Reservation Requests</h2>
            </div>

            <div class="space-y-4">
                @forelse($reservationCards as $reservation)
                    <article x-data="{ editingSchedule: false }" class="group grid gap-5 border-b border-white/10 py-5 transition hover:border-[#C5A880]/40 md:grid-cols-[minmax(0,1.4fr)_1fr_auto_auto] md:items-center">
                        <div class="flex items-center gap-5">
                            <img src="{{ $reservation['image'] }}" alt="{{ $reservation['name'] }}" class="h-20 w-20 rounded-[1.25rem] object-cover">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Property Name</p>
                                <h3 class="mt-2 font-light uppercase tracking-[0.16em] text-white">{{ $reservation['name'] }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $reservation['type'] }} &middot; {{ $reservation['price'] }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Assigned Agent</p>
                            <p class="mt-2 text-sm text-slate-300">{{ $reservation['agent'] }}</p>
                            <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Preferred Viewing</p>
                            <div x-show="!editingSchedule" class="mt-2 flex flex-wrap items-center gap-3">
                                <p class="text-sm text-slate-300">{{ $reservation['viewing_date'] }}</p>
                                @if($reservation['can_manage_request'])
                                    <button type="button" @click="editingSchedule = true" class="rounded-full border border-white/15 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-300 transition hover:border-[#C5A880] hover:text-[#C5A880]">
                                        Edit
                                    </button>
                                @endif
                            </div>
                            @if($reservation['can_manage_request'])
                                <form x-show="editingSchedule" x-transition method="POST" action="{{ $reservation['schedule_url'] }}" class="mt-3 flex flex-col gap-2 sm:flex-row" style="display: none;">
                                    @csrf
                                    @method('PATCH')
                                    <label for="reservation_schedule_{{ $reservation['transaction_id'] }}" class="sr-only">Preferred viewing date</label>
                                    <input
                                        id="reservation_schedule_{{ $reservation['transaction_id'] }}"
                                        type="date"
                                        name="private_viewing_date"
                                        value="{{ $reservation['viewing_date_value'] }}"
                                        class="rounded-full border border-white/15 bg-black/50 px-4 py-3 text-[11px] text-white focus:border-[#C5A880] focus:ring-[#C5A880]/40"
                                    >
                                    <button type="submit" class="rounded-full bg-[#C5A880] px-5 py-3 text-[10px] font-black uppercase tracking-[0.18em] text-slate-950 transition hover:bg-[#d8bf95]">
                                        Save
                                    </button>
                                    <button type="button" @click="editingSchedule = false" class="rounded-full border border-white/15 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400 transition hover:border-white/35 hover:text-white">
                                        Close
                                    </button>
                                </form>
                            @endif
                        </div>
                        <div>
                            <p class="mb-2 text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500 md:hidden">Status</p>
                            <span class="rounded-full border px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] {{ $reservation['status_class'] }}">
                                {{ $reservation['status'] }}
                            </span>
                        </div>
                        <div class="md:text-right">
                            @if($reservation['can_manage_request'])
                                <div class="space-y-3">
                                    <form method="POST" action="{{ $reservation['cancel_url'] }}" onsubmit="return confirm('Cancel this reservation request?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full border border-red-400/40 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-red-300 transition hover:bg-red-400 hover:text-slate-950">
                                            Cancel Request
                                        </button>
                                    </form>
                                </div>
                            @elseif($reservation['can_open_transaction'])
                                <a href="{{ route('transactions.show', $reservation['transaction_id']) }}" class="inline-flex rounded-full border border-[#C5A880]/40 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#C5A880] transition hover:bg-[#C5A880] hover:text-slate-950">
                                    Message Agent
                                    @if($reservation['unread_messages'] > 0)
                                        <span class="ml-2 rounded-full bg-[#C5A880] px-2 text-slate-950">{{ $reservation['unread_messages'] }}</span>
                                    @endif
                                </a>
                            @elseif($reservation['status'] === 'Declined')
                                <a href="{{ $reservation['show_url'] }}" class="inline-flex rounded-full border border-white/15 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-300 transition hover:border-[#C5A880] hover:text-[#C5A880]">
                                    View Property
                                </a>
                            @else
                                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Awaiting Agent Review</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="border-l border-white/15 pl-5 text-sm font-light text-slate-400">No reservation requests yet.</p>
                @endforelse
            </div>
        </section>
        </div>

        {{-- Modal Overlay --}}
        <div x-show="modal" x-transition.opacity class="fixed inset-0 z-[100] overflow-y-auto bg-black/85 px-4 py-8 backdrop-blur-md" style="display: none;">
            <div class="min-h-full w-full" @click.self="closeModal()">
                <template x-if="activeProperty">
                    <div class="mx-auto max-w-5xl overflow-hidden rounded-[2rem] border border-[#C5A880]/25 bg-[#0a0a0a] shadow-[0_30px_90px_rgba(0,0,0,0.7)]">
                        <div class="flex items-start justify-between gap-6 border-b border-white/10 px-6 py-5 sm:px-8">
                            <div>
                                <p class="mb-2 text-[10px] font-bold uppercase tracking-[0.3em] text-[#C5A880]" x-text="activeProperty.type"></p>
                                <h3 class="text-2xl font-extralight uppercase tracking-[0.18em] text-white" x-text="activeProperty.name"></h3>
                            </div>
                            <button type="button" @click="closeModal()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-300 transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Close modal">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <div x-show="modal === 'gallery'" class="p-5 sm:p-8">
                            <div class="relative overflow-hidden rounded-[1.5rem] border border-white/10 bg-black">
                                <img :src="galleryImages()[galleryIndex] || activeProperty.image" :alt="`${activeProperty.name} gallery image`" class="h-[70vh] w-full object-cover">

                                <button type="button" @click="previousGallery()" class="absolute left-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/50 text-white backdrop-blur transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Previous image">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"></path>
                                    </svg>
                                </button>
                                <button type="button" @click="nextGallery()" class="absolute right-4 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 bg-black/50 text-white backdrop-blur transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Next image">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"></path>
                                    </svg>
                                </button>

                                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full border border-white/15 bg-black/55 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-white backdrop-blur" x-text="`${galleryIndex + 1} / ${galleryImages().length}`"></div>
                            </div>

                            <div class="mt-4 flex gap-3 overflow-x-auto pb-1">
                                <template x-for="(image, index) in galleryImages()" :key="`${activeProperty.id}-${index}`">
                                    <button type="button" @click="galleryIndex = index" class="h-20 w-28 shrink-0 overflow-hidden rounded-lg border transition" :class="galleryIndex === index ? 'border-[#C5A880]' : 'border-white/10 opacity-70 hover:opacity-100'">
                                        <img :src="image" :alt="`${activeProperty.name} thumbnail`" class="h-full w-full object-cover">
                                    </button>
                                </template>
                            </div>
                        </div>

                        <form x-show="modal === 'request'" method="POST" :action="reserveAction()" class="grid gap-6 p-6 sm:p-8 lg:grid-cols-[0.9fr_1.1fr]">
                            @csrf
                            <img :src="activeProperty.image" :alt="activeProperty.name" class="h-80 w-full rounded-[1.5rem] object-cover">
                            <div class="space-y-5">
                                <div>
                                    <label class="mb-2 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">Assigned Agent</label>
                                    <input type="text" :value="activeProperty.agent" readonly class="w-full rounded-[1.25rem] border border-white/10 bg-black/50 px-4 py-3 text-white focus:border-[#C5A880] focus:ring-[#C5A880]/40">
                                </div>
                                <div>
                                    <label for="private_viewing_date" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">Private Viewing Date</label>
                                    <input id="private_viewing_date" type="date" name="private_viewing_date" class="w-full rounded-[1.25rem] border border-white/15 bg-black/50 px-4 py-3 text-white focus:border-[#C5A880] focus:ring-[#C5A880]/40">
                                </div>
                                <div>
                                    <label for="reservation_message" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">Reservation / Inquiry Note</label>
                                    <textarea id="reservation_message" name="message" rows="5" class="w-full rounded-[1.25rem] border border-white/15 bg-black/50 px-4 py-3 text-white placeholder:text-slate-600 focus:border-[#C5A880] focus:ring-[#C5A880]/40" placeholder="Share your inquiry, preferred viewing time, guests, or financing questions."></textarea>
                                </div>
                                <button type="submit" class="w-full rounded-full bg-[#C5A880] px-6 py-4 text-sm font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                                    Send Request
                                </button>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
        </div>

        <div x-show="noAgentNotice" x-transition.opacity class="fixed inset-0 z-[110] flex items-center justify-center bg-black/75 px-4 backdrop-blur-md" style="display: none;">
            <div class="w-full max-w-md rounded-[1.5rem] border border-[#C5A880]/30 bg-[#0a0a0a] p-6 text-center shadow-[0_30px_90px_rgba(0,0,0,0.7)]">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#C5A880]">Reservation Unavailable</p>
                <h3 class="mt-4 text-2xl font-extralight uppercase tracking-[0.18em] text-white">No Assigned Agent Yet</h3>
                <p class="mt-4 text-sm font-light leading-7 text-slate-400">
                    This property cannot be reserved until an admin assigns an agent.
                </p>
                <button type="button" @click="noAgentNotice = false" class="mt-6 w-full rounded-full bg-[#C5A880] px-6 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                    Got It
                </button>
            </div>
        </div>
    </main>

    <script>
        window.molinaCustomerProperties = @json($propertyCards->values());
        window.molinaReserveRouteTemplate = @json(route('customer.properties.reserve', ['property' => '__PROPERTY_ID__']));

        function customerDashboard() {
            return {
                modal: null,
                activeProperty: null,
                galleryIndex: 0,
                noAgentNotice: false,

                openModal(modal, property) {
                    this.modal = modal;
                    this.activeProperty = property;
                    this.galleryIndex = 0;
                    document.body.classList.add('overflow-hidden');
                },

                requestReservation(property) {
                    if (!property.has_agent) {
                        this.noAgentNotice = true;
                        return;
                    }

                    this.openModal('request', property);
                },

                closeModal() {
                    this.modal = null;
                    this.activeProperty = null;
                    this.noAgentNotice = false;
                    document.body.classList.remove('overflow-hidden');
                },

                galleryImages() {
                    return this.activeProperty?.gallery?.length ? this.activeProperty.gallery : [this.activeProperty?.image].filter(Boolean);
                },

                nextGallery() {
                    const images = this.galleryImages();
                    this.galleryIndex = images.length ? (this.galleryIndex + 1) % images.length : 0;
                },

                previousGallery() {
                    const images = this.galleryImages();
                    this.galleryIndex = images.length ? (this.galleryIndex - 1 + images.length) % images.length : 0;
                },

                reserveAction() {
                    return this.activeProperty
                        ? window.molinaReserveRouteTemplate.replace('__PROPERTY_ID__', this.activeProperty.id)
                        : '#';
                },
            };
        }
    </script>
</x-app-layout>
