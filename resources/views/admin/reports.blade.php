<x-app-layout>
    <div class="bg-slate-950 border-b border-white/5 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h4 class="text-indigo-500 tracking-[0.4em] text-[10px] font-bold uppercase mb-3">System Oversight</h4>
            <h1 class="text-3xl md:text-4xl font-light text-white tracking-widest uppercase">Sales Reports</h1>
        </div>
    </div>

    <div class="bg-slate-900 min-h-screen py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            
            {{-- SOLD PROPERTIES --}}
            <div>
                <h2 class="text-xl font-light text-white tracking-[0.2em] uppercase mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-green-500"></span> Confirmed Sales ({{ $soldProperties->count() }})
                </h2>
                <div class="bg-slate-950 border border-white/10 shadow-2xl overflow-hidden rounded-3xl">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-slate-900/50 text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold border-b border-white/5">
                                <th class="p-6">Property</th>
                                <th class="p-6">Customer</th>
                                <th class="p-6">Agent</th>
                                <th class="p-6">Revenue</th>
                                <th class="p-6">Sold Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($soldProperties as $property)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('storage/' . $property->thumbnail) }}" class="w-12 h-12 rounded-xl object-cover shadow-lg">
                                            <div>
                                                <div class="font-bold uppercase tracking-wide text-sm">{{ $property->name }}</div>
                                                <div class="text-slate-500 text-xs">{{ Str::limit($property->type, 10) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <div class="text-emerald-400 font-semibold text-sm">{{ $property->customer?->name ?? 'Direct' }}</div>
                                    </td>
                                    <td class="p-6 text-indigo-400">{{ $property->agent?->name ?? '-' }}</td>
                                    <td class="p-6 font-mono text-lg font-bold text-green-400">${{ number_format($property->price) }}</td>
                                    <td class="p-6 text-slate-400 text-sm">{{ $property->updated_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-16 text-center text-slate-500 uppercase tracking-wider font-light text-lg">
                                        No completed sales yet. Your first luxury transaction awaits.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- RESERVED --}}
            <div>
                <h2 class="text-xl font-light text-white tracking-[0.2em] uppercase mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-yellow-500"></span> Active Reservations ({{ $reservedProperties->count() }})
                </h2>
                <div class="bg-slate-950 border border-white/10 shadow-2xl overflow-hidden rounded-3xl">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-slate-900/50 text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold border-b border-white/5">
                                <th class="p-6">Property</th>
                                <th class="p-6">Customer</th>
                                <th class="p-6">Agent</th>
                                <th class="p-6">Pending Value</th>
                                <th class="p-6">Reserved On</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($reservedProperties as $property)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('storage/' . $property->thumbnail) }}" class="w-12 h-12 rounded-xl object-cover shadow-lg">
                                            <div>
                                                <div class="font-bold uppercase tracking-wide text-sm">{{ $property->name }}</div>
                                                <div class="text-slate-500 text-xs">{{ Str::limit($property->type, 10) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <div class="text-emerald-400 font-semibold text-sm">{{ $property->customer?->name ?? 'Direct' }}</div>
                                    </td>
                                    <td class="p-6 text-indigo-400">{{ $property->agent?->name ?? '-' }}</td>
                                    <td class="p-6 font-mono text-lg font-bold text-yellow-400">${{ number_format($property->price) }}</td>
                                    <td class="p-6 text-slate-400 text-sm">{{ $property->updated_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-16 text-center text-slate-500 uppercase tracking-wider font-light text-lg">
                                        No active reservations. The pipeline is ready to fill.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- CANCELLED TRANSACTIONS --}}
            <div>
                <h2 class="text-xl font-light text-white tracking-[0.2em] uppercase mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-red-500"></span> Cancelled Transactions ({{ $cancelledTransactions->count() }})
                </h2>
                <div class="bg-slate-950 border border-white/10 shadow-2xl overflow-hidden rounded-3xl">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-slate-900/50 text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold border-b border-white/5">
                                <th class="p-6">Property</th>
                                <th class="p-6">Customer</th>
                                <th class="p-6">Agent</th>
                                <th class="p-6">Value</th>
                                <th class="p-6">Cancelled Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($cancelledTransactions as $transaction)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('storage/' . $transaction->property?->thumbnail) }}" class="w-12 h-12 rounded-xl object-cover shadow-lg">
                                            <div>
                                                <div class="font-bold uppercase tracking-wide text-sm">{{ $transaction->property?->name ?? 'Deleted Property' }}</div>
                                                <div class="text-slate-500 text-xs">{{ Str::limit($transaction->property?->type ?? 'N/A', 10) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <div class="text-red-400 font-semibold text-sm">{{ $transaction->customer?->name ?? '-' }}</div>
                                    </td>
                                    <td class="p-6 text-indigo-400">{{ $transaction->agent?->name ?? '-' }}</td>
                                    <td class="p-6 font-mono text-lg font-bold text-red-400">${{ number_format($transaction->property?->price ?? 0) }}</td>
                                    <td class="p-6 text-slate-400 text-sm">{{ $transaction->updated_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-16 text-center text-slate-500 uppercase tracking-wider font-light text-lg">
                                        No cancelled transactions. All deals are progressing smoothly.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
