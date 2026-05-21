<x-app-layout>
    @php
        $fallbackImage = 'https://images.unsplash.com/photo-1600607687920-4e3b72124a37?auto=format&fit=crop&w=1800&q=85';

        $imageUrl = function (?string $path) use ($fallbackImage) {
            if (! $path) {
                return $fallbackImage;
            }

            return str_starts_with($path, 'http') ? $path : asset('storage/' . $path);
        };

        $activeImage = $activeAssignment
            ? $imageUrl($activeAssignment->thumbnail ?? $activeAssignment->images->first()?->image_path)
            : $fallbackImage;

        $statusLabel = $activeAssignment ? 'Status: Deployed' : 'Status: Awaiting Assignment';
        $statusDot = $activeAssignment ? 'bg-[#C5A880] shadow-[0_0_24px_rgba(197,168,128,0.85)]' : 'bg-slate-500 shadow-[0_0_18px_rgba(148,163,184,0.35)]';

        $statusStyles = [
            'available' => 'border-emerald-400/40 bg-emerald-400/10 text-emerald-300',
            'reserved' => 'border-[#C5A880]/50 bg-[#C5A880]/10 text-[#C5A880]',
            'sold' => 'border-slate-400/40 bg-slate-400/10 text-slate-300',
        ];

        $requestStatusStyles = [
            \App\Models\PropertyTransaction::REQUEST_PENDING => ['Agent Review', 'border-amber-400/40 bg-amber-400/10 text-amber-300'],
            \App\Models\PropertyTransaction::REQUEST_CANCELLED => ['Cancelled by Customer', 'border-red-400/40 bg-red-400/10 text-red-300'],
        ];
    @endphp

    <main class="min-h-screen bg-[#0a0a0a] text-slate-200">
        {{-- Welcome & Status Header --}}
        <section class="relative -mx-4 -mt-10 overflow-hidden px-4 py-20 md:-mx-8 md:px-8 lg:-mx-16 lg:px-16 2xl:-mx-20 2xl:px-20">
            <div class="absolute inset-0">
                <img src="{{ $activeImage }}" alt="" class="h-full w-full object-cover opacity-25">
                <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-slate-950/90 to-slate-950"></div>
            </div>

            <div class="relative mx-auto w-full max-w-[1600px]">
                @if (session('success'))
                    <div class="mb-8 border-l border-emerald-400/60 bg-emerald-400/10 px-5 py-4 text-sm font-light text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-8 border-l border-red-400/60 bg-red-400/10 px-5 py-4 text-sm font-light text-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">Molina Estate Concierge Desk</p>
                        <h1 class="max-w-4xl text-4xl font-extralight uppercase leading-tight tracking-[0.22em] text-white sm:text-5xl lg:text-6xl">
                            Agent Portfolio & Active Assignment
                        </h1>
                        <p class="mt-6 max-w-2xl text-base font-light leading-8 text-slate-400">
                            One active property. One focused mandate. Review customer requests, then carry the accepted reservation to closing.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-full border border-white/10 bg-black/45 px-5 py-3 backdrop-blur-xl">
                        <span class="h-3 w-3 rounded-full {{ $statusDot }}"></span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.24em] text-white">{{ $statusLabel }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto w-full max-w-[1600px] space-y-24 pb-24">
            {{-- Current Mission --}}
            <section>
                <div class="mb-10">
                    <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">Current Mission</p>
                    <h2 class="text-3xl font-extralight uppercase tracking-[0.24em] text-white sm:text-4xl">Active Assignment</h2>
                </div>

                @if($activeAssignment)
                    <article class="group relative min-h-[680px] overflow-hidden rounded-lg bg-white/[0.03] shadow-[0_30px_90px_rgba(0,0,0,0.5)] ring-1 ring-white/10">
                        <img src="{{ $activeImage }}" alt="{{ $activeAssignment->name }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/45 to-transparent"></div>
                        <div class="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-black/55 to-transparent"></div>

                        <div class="absolute left-6 top-6 flex flex-wrap gap-3">
                            <span class="rounded-full border px-4 py-2 text-[10px] font-bold uppercase tracking-[0.22em] {{ $statusStyles[$activeAssignment->status] ?? 'border-slate-500/40 bg-slate-500/10 text-slate-300' }}">
                                {{ ucfirst($activeAssignment->status) }}
                            </span>
                            <span class="rounded-full border border-white/15 bg-black/45 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.22em] text-slate-300 backdrop-blur">
                                {{ ucfirst($activeAssignment->type ?? 'Residence') }}
                            </span>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10 lg:p-12">
                            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-end">
                                <div>
                                    <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.3em] text-[#C5A880]">Assigned Property</p>
                                    <h3 class="max-w-4xl text-3xl font-extralight uppercase leading-tight tracking-[0.18em] text-white sm:text-5xl">
                                        {{ $activeAssignment->name }}
                                    </h3>
                                    <p class="mt-5 max-w-2xl text-sm font-light leading-7 text-slate-300">
                                        {{ $activeAssignment->location ?? 'Private address on request' }} &middot;
                                        Submitted by {{ $activeAssignment->customer?->name ?? 'Client' }}
                                    </p>
                                    <p class="mt-6 text-3xl font-light text-[#C5A880]">${{ number_format($activeAssignment->price, 0) }}</p>
                                </div>

                                <div class="space-y-3 rounded-lg border border-white/10 bg-black/45 p-4 backdrop-blur-xl">
                                    @if($activeTransaction)
                                        <a href="{{ route('transactions.show', $activeTransaction) }}" class="block rounded-full bg-[#C5A880] px-5 py-3 text-center text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                                            Open Transaction
                                            @if($unreadTransactionMessages > 0)
                                                <span class="ml-2 rounded-full bg-slate-950 px-2 text-[#C5A880]">{{ $unreadTransactionMessages }}</span>
                                            @endif
                                        </a>
                                    @endif
                                    <a href="{{ route('agent.properties.edit', $activeAssignment) }}" class="block rounded-full border border-white/15 px-5 py-3 text-center text-[10px] font-bold uppercase tracking-[0.2em] text-white transition hover:border-[#C5A880] hover:text-[#C5A880]">
                                        Update Listing Status
                                    </a>
                                    <a href="{{ route('properties.show', $activeAssignment) }}" class="block rounded-full border border-white/15 px-5 py-3 text-center text-[10px] font-bold uppercase tracking-[0.2em] text-white transition hover:border-[#C5A880] hover:text-[#C5A880]">
                                        View Full Gallery
                                    </a>
                                    <form method="POST" action="{{ route('agent.properties.update', $activeAssignment) }}" onsubmit="return confirm('Mark this property as sold and close the active assignment?');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="sold">
                                        <button type="submit" class="w-full rounded-full bg-[#C5A880] px-5 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                                            Mark as Sold
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </article>
                @else
                    <p class="max-w-2xl border-l border-[#C5A880]/50 pl-5 text-lg font-light leading-8 text-slate-400">
                        You currently have no active assignments. Awaiting dispatch from Admin.
                    </p>
                @endif
            </section>

            {{-- Reservation Requests --}}
            <section id="requests">
                <div class="mb-10 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">Reservation Requests</p>
                        <h2 class="text-3xl font-extralight uppercase tracking-[0.24em] text-white sm:text-4xl">Customer Request Queue</h2>
                    </div>
                    <p class="max-w-xl text-sm font-light leading-7 text-slate-400">
                        Review customer reservation/inquiry requests first. Accepting opens the transaction desk; declining keeps the property available.
                    </p>
                </div>

                <div class="space-y-4">
                    @forelse($reservationRequests as $request)
                        @php
                            $property = $request->property;
                            $customerMessage = $request->messages->firstWhere('sender_id', $request->customer_id);
                            $requestStatus = $requestStatusStyles[$request->status] ?? [ucfirst(str_replace('_', ' ', $request->status)), 'border-slate-500/40 bg-slate-500/10 text-slate-300'];
                        @endphp

                        <article class="grid gap-5 border-b border-white/10 py-5 transition hover:border-[#C5A880]/40 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)_180px_auto] lg:items-center">
                            <div class="flex items-center gap-4">
                                <img
                                    src="{{ $property?->thumbnail ? (str_starts_with($property->thumbnail, 'http') ? $property->thumbnail : asset('storage/' . $property->thumbnail)) : $fallbackImage }}"
                                    alt="{{ $property?->name ?? 'Requested property' }}"
                                    class="h-16 w-16 rounded-lg object-cover"
                                >
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Requested Property</p>
                                    <h3 class="mt-2 font-light uppercase tracking-[0.16em] text-white">{{ $property?->name ?? 'Unavailable Property' }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $property?->location ?? 'Private address on request' }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Customer</p>
                                <h3 class="mt-2 text-lg font-light uppercase tracking-[0.16em] text-white">{{ $request->customer?->name ?? 'Customer' }}</h3>
                                <p class="mt-2 max-w-2xl text-sm font-light leading-6 text-slate-400">
                                    {{ $customerMessage?->body ?? 'Reservation/inquiry request submitted.' }}
                                </p>
                            </div>
                            <div class="text-sm text-slate-400">
                                <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Received</p>
                                <p class="mt-2">{{ $request->updated_at?->format('M d, Y') ?? 'Today' }}</p>
                                <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">Preferred Viewing</p>
                                <p class="mt-2">{{ $request->viewing_at?->format('M d, Y') ?? 'Not scheduled' }}</p>
                                <span class="mt-3 inline-flex rounded-full border px-3 py-1 text-[9px] font-bold uppercase tracking-[0.18em] {{ $requestStatus[1] }}">
                                    {{ $requestStatus[0] }}
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-3 md:justify-end">
                                @if($request->status === \App\Models\PropertyTransaction::REQUEST_PENDING)
                                    <form method="POST" action="{{ route('transactions.requests.accept', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full bg-[#C5A880] px-5 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                                            Accept
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('transactions.requests.decline', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full border border-red-400/40 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-red-300 transition hover:bg-red-400 hover:text-slate-950">
                                            Decline
                                        </button>
                                    </form>
                                @else
                                    <span class="text-right text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">
                                        No Action Needed
                                    </span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="border-l border-white/15 pl-5 text-sm font-light leading-7 text-slate-400">
                            No pending reservation requests are attached to your assignment yet.
                        </p>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</x-app-layout>
