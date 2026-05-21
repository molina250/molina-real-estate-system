<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="mb-1 text-2xl font-bold uppercase tracking-tight text-white">Assigned Portfolio</h2>
                <p class="text-sm uppercase tracking-wider text-slate-400">Admin-assigned properties ({{ $properties->count() }})</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#0a0a0a] py-12">
        <div class="mx-auto w-full max-w-[1600px]">
            @if (session('success'))
                <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-3xl text-sm uppercase tracking-wider font-bold shadow-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-lg border border-white/10 bg-white/[0.03] shadow-[0_30px_90px_rgba(0,0,0,0.45)]">
                <div class="bg-gradient-to-r from-slate-950 to-slate-900/50 p-6 border-b border-white/5">
                    <div class="flex flex-wrap gap-4 text-xs uppercase tracking-[0.3em] font-bold text-slate-400">
                        <span class="px-3 py-1 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 rounded-full">Assigned</span>
                        <span class="px-3 py-1 bg-slate-600/30 border border-slate-600/30 text-slate-400 rounded-full">Customer Owned</span>
                    </div>
                </div>
                <table class="w-full text-left border-collapse divide-y divide-white/5">
                    <thead>
                        <tr class="bg-slate-950/50 text-slate-400 text-[11px] uppercase tracking-[0.25em] font-bold">
                            <th class="p-6 font-mono">Property</th>
                            <th class="p-6 font-mono">Type / Owner</th>
                            <th class="p-6 font-mono">Status</th>
                            <th class="p-6 font-mono">Value</th>
                            <th class="p-6 text-right font-mono">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($properties as $property)
                            <tr class="hover:bg-slate-800/50 transition-all duration-200 group">
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ asset('storage/' . $property->thumbnail) }}" class="w-14 h-14 rounded-2xl object-cover shadow-2xl group-hover:scale-105 transition-transform">
                                        <div class="min-w-0 flex-1">
                                            <div class="font-bold uppercase tracking-wide text-white text-sm truncate">{{ $property->name }}</div>
                                            <div class="text-slate-500 text-xs font-mono truncate">{{ Str::limit($property->description, 60) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6 uppercase text-xs tracking-wider font-mono">
                                    {{ $property->type }}
                                    @if($property->customer)
                                        <div class="mt-1 text-emerald-400 text-[10px] font-bold bg-emerald-500/10 px-2 py-1 rounded-full border border-emerald-500/30">
                                            {{ $property->customer->name }}
                                        </div>
                                    @endif
                                </td>
                                <td class="p-6">
                                    <span class="px-4 py-2 rounded-full text-[11px] font-bold uppercase tracking-wide border shadow-sm
                                        {{ $property->status === 'available' ? 'border-emerald-400/50 bg-emerald-500/10 text-emerald-400 shadow-emerald-500/20' : '' }}
                                        {{ $property->status === 'reserved' ? 'border-amber-400/50 bg-amber-500/10 text-amber-400 shadow-amber-500/20' : '' }}
                                        {{ $property->status === 'sold' ? 'border-red-400/50 bg-red-500/10 text-red-400 shadow-red-500/20' : '' }}">
                                        {{ ucfirst($property->status) }}
                                    </span>
                                </td>
                                <td class="p-6">
                                    <div class="font-mono font-bold text-emerald-400 text-lg">${{ number_format($property->price) }}</div>
                                </td>
                                <td class="p-6 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('properties.show', $property) }}"
                                           class="text-[#C5A880] hover:text-[#d8bf95] px-4 py-2 border border-[#C5A880]/30 rounded-full text-xs uppercase font-bold tracking-wide transition-all group-hover:bg-[#C5A880]/10">
                                            View
                                        </a>
                                        @if($property->status === 'reserved' && $property->customer)
                                            @php
                                                $transaction = $property->relationLoaded('activeTransaction') ? $property->activeTransaction : null;
                                                $unreadMessages = $transaction
                                                    ? $transaction->messages
                                                        ->filter(fn ($message) => (int) $message->sender_id !== (int) auth()->id() && is_null($message->read_at))
                                                        ->count()
                                                    : 0;
                                            @endphp

                                            @if($transaction)
                                                <a href="{{ route('transactions.show', $transaction) }}"
                                                   class="text-emerald-300 hover:text-emerald-200 px-4 py-2 border border-emerald-500/30 rounded-full text-xs uppercase font-bold tracking-wide transition-all group-hover:bg-emerald-500/10">
                                                    Message
                                                    @if($unreadMessages > 0)
                                                        <span class="ml-1 rounded-full bg-emerald-400 px-2 text-slate-950">{{ $unreadMessages }}</span>
                                                    @endif
                                                </a>
                                            @else
                                                <form method="POST" action="{{ route('transactions.start', $property) }}">
                                                    @csrf
                                                    <button type="submit" class="text-emerald-300 hover:text-emerald-200 px-4 py-2 border border-emerald-500/30 rounded-full text-xs uppercase font-bold tracking-wide transition-all group-hover:bg-emerald-500/10">
                                                        Message
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                        <a href="{{ route('agent.properties.edit', $property->id) }}" 
                                           class="text-indigo-400 hover:text-indigo-300 px-4 py-2 border border-indigo-500/30 rounded-full text-xs uppercase font-bold tracking-wide transition-all group-hover:bg-indigo-500/20">
                                            Update Status
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-20 text-center">
                                    <div class="max-w-md mx-auto">
                                        <div class="w-20 h-20 bg-slate-800/50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                            <svg class="w-12 h-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-light text-white uppercase tracking-wider mb-3">No properties yet</h3>
                                        <p class="text-sm text-slate-500">No admin-assigned properties are waiting in your queue.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

