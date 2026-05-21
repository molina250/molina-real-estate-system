<x-app-layout>
    <div class="bg-slate-950 border-b border-white/5 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.users.index') }}" class="text-slate-500 hover:text-slate-400 text-sm mb-3 inline-flex items-center gap-1">
                        ← Back to Users
                    </a>
                    <h4 class="text-indigo-500 tracking-[0.4em] text-[10px] font-bold uppercase mb-3">Agent Overview</h4>
                    <h1 class="text-3xl md:text-4xl font-light text-white tracking-widest uppercase">
                        {{ $user->name }}'s Negotiations
                    </h1>
                    <p class="text-slate-400 text-sm mt-2">{{ $user->email }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-slate-900 min-h-screen py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-8 p-4 bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-xs tracking-widest uppercase text-center font-bold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 p-4 bg-red-500/10 border border-red-500/30 text-red-400 text-xs tracking-widest uppercase text-center font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                <div class="bg-slate-950 border border-white/10 p-6 rounded-lg">
                    <p class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold mb-2">Total Negotiations</p>
                    <p class="text-3xl font-light text-white">{{ $transactions->total() }}</p>
                </div>
                <div class="bg-slate-950 border border-white/10 p-6 rounded-lg">
                    <p class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold mb-2">Closed Deals</p>
                    <p class="text-3xl font-light text-emerald-400">{{ $transactions->getCollection()->where('status', 'closed')->count() }}</p>
                </div>
                <div class="bg-slate-950 border border-white/10 p-6 rounded-lg">
                    <p class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold mb-2">Active Offers</p>
                    <p class="text-3xl font-light text-amber-400">{{ $transactions->getCollection()->where('status', 'offer_negotiation')->count() }}</p>
                </div>
                <div class="bg-slate-950 border border-white/10 p-6 rounded-lg">
                    <p class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold mb-2">Under Contract</p>
                    <p class="text-3xl font-light text-indigo-400">{{ $transactions->getCollection()->where('status', 'under_contract')->count() }}</p>
                </div>
            </div>

            <div class="bg-slate-950 border border-white/10 shadow-2xl overflow-hidden rounded-lg">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/50 text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold border-b border-white/5">
                            <th class="p-6">Property</th>
                            <th class="p-6">Customer</th>
                            <th class="p-6">Status</th>
                            <th class="p-6">Last Message</th>
                            <th class="p-6 text-center">Offer Amount</th>
                            <th class="p-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-300 font-light tracking-wider">
                        @forelse($transactions as $transaction)
                            @php
                                $statuses = \App\Models\PropertyTransaction::STATUSES;
                                $statusLabel = $statuses[$transaction->status] ?? ucfirst(str_replace('_', ' ', $transaction->status));
                                $statusColors = [
                                    'reservation_requested' => 'border-amber-500/30 text-amber-400 bg-amber-500/10',
                                    'reservation_declined' => 'border-red-500/30 text-red-400 bg-red-500/10',
                                    'reserved' => 'border-slate-500/30 text-slate-300 bg-slate-500/10',
                                    'viewing_scheduled' => 'border-blue-500/30 text-blue-400 bg-blue-500/10',
                                    'offer_negotiation' => 'border-amber-500/30 text-amber-400 bg-amber-500/10',
                                    'under_contract' => 'border-indigo-500/30 text-indigo-400 bg-indigo-500/10',
                                    'closing' => 'border-purple-500/30 text-purple-400 bg-purple-500/10',
                                    'closed' => 'border-emerald-500/30 text-emerald-400 bg-emerald-500/10',
                                    'cancelled' => 'border-red-500/30 text-red-400 bg-red-500/10',
                                ];
                                $colorClass = $statusColors[$transaction->status] ?? $statusColors['reserved'];
                            @endphp
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="p-6">
                                    <div class="flex items-center gap-3">
                                        @if($transaction->property->thumbnail)
                                            <img src="{{ asset('storage/' . $transaction->property->thumbnail) }}" alt="" class="w-12 h-12 rounded-lg object-cover">
                                        @else
                                            <div class="w-12 h-12 bg-slate-800 rounded-lg flex items-center justify-center">
                                                <span class="text-xs">🏠</span>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-white">{{ Str::limit($transaction->property->name, 30) }}</div>
                                            <div class="text-slate-500 text-xs">{{ $transaction->property->location }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <div class="font-semibold text-indigo-400">{{ $transaction->customer?->name ?? 'N/A' }}</div>
                                    <div class="text-slate-500 text-xs">{{ $transaction->customer?->email ?? '' }}</div>
                                </td>
                                <td class="p-6">
                                    <span class="px-3 py-1 text-[9px] font-bold uppercase tracking-widest border rounded-full {{ $colorClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="p-6">
                                    <div class="text-slate-400 text-xs">
                                        @if($transaction->last_message_at)
                                            {{ $transaction->last_message_at->diffForHumans() }}
                                        @else
                                            <span class="text-slate-600 italic">No messages</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-6 text-center">
                                    @if($transaction->offer_amount)
                                        <span class="text-emerald-400 font-semibold font-mono">${{ number_format($transaction->offer_amount, 2) }}</span>
                                    @else
                                        <span class="text-slate-600 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="p-6 text-right">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="text-[10px] font-bold uppercase tracking-widest text-[#C5A880] hover:text-[#d4b98c] px-3 py-1 border border-[#C5A880]/30 rounded-full transition-all">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-16 text-center text-slate-500">
                                    <div class="flex flex-col items-center gap-4">
                                        <div class="w-20 h-20 bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                        <span>No transactions found for this agent.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
