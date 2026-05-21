<nav class="sticky top-0 z-50 border-b border-white/10 bg-[#0a0a0a]/90 backdrop-blur-xl">
    <div class="mx-auto flex h-16 w-full max-w-[1600px] items-center justify-between px-4 md:px-8 lg:px-16">
        <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="shrink-0 text-xl font-extralight uppercase tracking-[0.24em] text-white transition-colors duration-500 hover:text-[#C5A880] sm:text-2xl">
            Molina Estate
        </a>

        @auth
            @php $role = strtolower(trim(Auth::user()->role ?? '')); @endphp

            <div class="hidden items-center gap-8 md:flex">
                @if($role === 'customer')
                    <a href="{{ route('customer.dashboard') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Browse Collection</a>
                    <a href="{{ route('customer.dashboard') }}#reservations" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">My Reservations</a>
                @elseif($role === 'client')
                    <a href="{{ route('client.dashboard') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">My Portfolio</a>
                    @php
                        $clientProperties = Auth::user()->propertiesAsCustomer()->get();
                        $hasListings = $clientProperties->count() > 0;
                        $firstProperty = $clientProperties->first();
                        $propertyStatus = $firstProperty ? strtolower($firstProperty->status ?? 'draft') : '';
                        $statusDisplay = match($propertyStatus) {
                            'sold' => 'View Listings - Sold',
                            'reserved' => 'View Listings - Reserved',
                            'pending', 'pending review' => 'View Listings - Pending',
                            'active', 'promoted', 'available' => 'View My Listings',
                            default => $hasListings ? 'View My Listings' : 'Submit Listing'
                        };
                    @endphp
                    @if($hasListings)
                        <a href="{{ route('client.dashboard') }}#properties" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">{{ $statusDisplay }}</a>
                    @else
                        <a href="{{ route('client.dashboard') }}#add-property" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Submit Listing</a>
                    @endif
                @elseif($role === 'agent')
                    <a href="{{ route('agent.dashboard') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Active Property</a>
                    <a href="{{ route('agent.dashboard') }}#requests" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Requests</a>
                    <a href="{{ route('agent.transactions.history') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Transaction History</a>
                @elseif($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">System Overview</a>
                    <a href="{{ route('admin.properties.index') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Assign Agents</a>
                    <a href="{{ route('admin.properties.assigned-agents') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Assigned Agents</a>
                    <a href="{{ route('admin.users.index') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Manage Users</a>
                    <a href="{{ route('admin.reports') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Sales Reports</a>
                @endif
            </div>
        @endauth

        <div class="flex items-center gap-4">
            @guest
                <a href="{{ route('login') }}" class="text-[11px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Login</a>
            @else
                <span class="hidden text-[11px] font-light uppercase tracking-[0.18em] text-white/60 sm:inline">{{ Auth::user()->name }}</span>
                <a href="{{ route('profile.edit') }}" class="hidden rounded-full border border-white/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-white/70 transition hover:border-[#C5A880]/60 hover:text-[#C5A880] sm:inline-flex">
                    Account
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-full border border-[#C5A880]/30 bg-[#C5A880]/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#C5A880] transition hover:border-[#C5A880] hover:bg-[#C5A880] hover:text-slate-950">
                        Logout
                    </button>
                </form>
            @endguest
        </div>
    </div>

    @auth
        @php $role = strtolower(trim(Auth::user()->role ?? '')); @endphp

        <div class="border-t border-white/5 md:hidden">
            <div class="mx-auto flex w-full max-w-[1600px] gap-5 overflow-x-auto px-4 py-3">
                <a href="{{ route('profile.edit') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Account</a>

                @if($role === 'customer')
                    <a href="{{ route('customer.dashboard') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Browse Collection</a>
                    <a href="{{ route('customer.dashboard') }}#reservations" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">My Reservations</a>
                @elseif($role === 'client')
                    <a href="{{ route('client.dashboard') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">My Portfolio</a>
                    @php
                        $clientProperties = Auth::user()->propertiesAsCustomer()->get();
                        $hasListings = $clientProperties->count() > 0;
                        $firstProperty = $clientProperties->first();
                        $propertyStatus = $firstProperty ? strtolower($firstProperty->status ?? 'draft') : '';
                        $statusDisplay = match($propertyStatus) {
                            'sold' => 'Sold',
                            'reserved' => 'Reserved',
                            'pending', 'pending review' => 'Pending',
                            'active', 'promoted', 'available' => 'View Listings',
                            default => $hasListings ? 'View Listings' : 'Submit'
                        };
                    @endphp
                    @if($hasListings)
                        <a href="{{ route('client.dashboard') }}#properties" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">{{ $statusDisplay }}</a>
                    @else
                        <a href="{{ route('client.dashboard') }}#add-property" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Submit</a>
                    @endif
                @elseif($role === 'agent')
                    <a href="{{ route('agent.dashboard') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Active Property</a>
                    <a href="{{ route('agent.dashboard') }}#requests" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Requests</a>
                    <a href="{{ route('agent.transactions.history') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">History</a>
                @elseif($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">System Overview</a>
                    <a href="{{ route('admin.properties.index') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Assign Agents</a>
                    <a href="{{ route('admin.properties.assigned-agents') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Assigned Agents</a>
                    <a href="{{ route('admin.users.index') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Manage Users</a>
                    <a href="{{ route('admin.reports') }}" class="shrink-0 text-[10px] font-light uppercase tracking-[0.2em] text-white/75 transition hover:text-[#C5A880]">Sales Reports</a>
                @endif
            </div>
        </div>
    @endauth
</nav>
