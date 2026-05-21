<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold uppercase tracking-tight text-white">My Reservations</h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#0a0a0a] py-12">
        <div class="mx-auto w-full max-w-[1600px]">
            <div class="overflow-hidden rounded-lg border border-white/10 bg-white/[0.03] shadow-[0_30px_90px_rgba(0,0,0,0.45)]">
                @if (session('success'))
                    <div class="bg-green-500/10 border border-green-500/30 text-green-400 text-sm p-4 mb-4 rounded-xl">
                        {{ session('success') }}
                    </div>
                @endif
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-950/50 text-slate-400 text-xs uppercase tracking-widest font-bold">
                            <th class="p-6 text-left">Property</th>
                            <th class="p-6 text-left">Type</th>
                            <th class="p-6 text-left">Status</th>
                            <th class="p-6 text-left">Price</th>
                            <th class="p-6 text-right">Agent</th>
                            <th class="p-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($properties as $property)
                            <tr class="hover:bg-slate-800/50 transition-colors">
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ asset('storage/' . $property->thumbnail) }}" alt="{{ $property->name }}" class="w-16 h-16 rounded-xl object-cover shadow-lg">
                                        <div>
                                            <div class="font-bold text-white text-sm uppercase tracking-wide">{{ $property->name }}</div>
                                            <div class="text-slate-500 text-xs">{{ Str::limit($property->description, 80) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <span class="px-3 py-1 bg-slate-800 text-indigo-400 text-xs font-bold rounded-full uppercase tracking-wide">{{ $property->type }}</span>
                                </td>
                                <td class="p-6">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border 
                                        {{ $property->status === 'available' ? 'border-emerald-500/50 bg-emerald-500/10 text-emerald-400' : '' }}
                                        {{ $property->status === 'reserved' ? 'border-amber-500/50 bg-amber-500/10 text-amber-400' : '' }}
                                        {{ $property->status === 'sold' ? 'border-red-500/50 bg-red-500/10 text-red-400' : '' }}">
                                        {{ ucfirst($property->status) }}
                                    </span>
                                </td>
                                <td class="p-6 font-mono text-lg text-emerald-400 font-bold">${{ number_format($property->price) }}</td>
                                <td class="p-6 text-right">
                                    @if($property->agent)
                                        <div class="text-indigo-400 text-sm font-semibold">{{ $property->agent->name }}</div>
                                    @else
                                        <span class="text-slate-500 text-xs italic">Unassigned</span>
                                    @endif
                                </td>
                                <td class="p-6 text-right space-x-2">
                                    <a href="{{ route('properties.show', $property) }}" class="text-[#C5A880] hover:text-[#d4b98c] text-xs uppercase tracking-wider font-bold px-3 py-1 border border-[#C5A880]/30 rounded-full transition-all">View</a>

                                    @if($property->agent)
                                        @php
                                            $transaction = $property->relationLoaded('activeTransaction') ? $property->activeTransaction : null;
                                            $unreadMessages = $transaction
                                                ? $transaction->messages
                                                    ->filter(fn ($message) => (int) $message->sender_id !== (int) auth()->id() && is_null($message->read_at))
                                                    ->count()
                                                : 0;
                                        @endphp

                                        @if($transaction)
                                            <a href="{{ route('transactions.show', $transaction) }}" class="text-emerald-300 hover:text-emerald-200 text-xs uppercase tracking-wider font-bold px-3 py-1 border border-emerald-500/30 rounded-full transition-all">
                                                Message
                                                @if($unreadMessages > 0)
                                                    <span class="ml-1 rounded-full bg-emerald-400 px-2 text-slate-950">{{ $unreadMessages }}</span>
                                                @endif
                                            </a>
                                        @else
                                            <form method="POST" action="{{ route('transactions.start', $property) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-emerald-300 hover:text-emerald-200 text-xs uppercase tracking-wider font-bold px-3 py-1 border border-emerald-500/30 rounded-full transition-all">
                                                    Message
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-16 text-center text-slate-500 text-lg">
                                    <div class="flex flex-col items-center gap-4">
                                        <div class="w-20 h-20 bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                        <span>No active reservations or assigned property records yet.</span>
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

