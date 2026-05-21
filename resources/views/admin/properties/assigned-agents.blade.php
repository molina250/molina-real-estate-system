<x-app-layout>
    <div class="bg-slate-950 border-b border-white/5 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <h4 class="text-indigo-500 tracking-[0.4em] text-[10px] font-bold uppercase mb-3">Assignment Records</h4>
                    <h1 class="text-3xl md:text-4xl font-light text-white tracking-widest uppercase">
                        Assigned Agents
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm text-slate-400">
                        View each active agent and the customer properties currently attached to them.
                    </p>
                </div>

                <a href="{{ route('admin.properties.index') }}" class="inline-flex items-center justify-center rounded-full border border-[#C5A880]/40 px-6 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#C5A880] transition hover:bg-[#C5A880] hover:text-slate-950">
                    Assign More
                </a>
            </div>
        </div>
    </div>

    <div class="bg-slate-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-8 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-center text-sm font-bold uppercase tracking-wider text-emerald-400">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-8 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-center text-sm font-bold uppercase tracking-wider text-red-400">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-8 grid gap-4 md:grid-cols-3">
                <div class="rounded-3xl border border-white/5 bg-slate-950 p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Active Agents</p>
                    <p class="mt-3 text-3xl font-light text-white">{{ $agents->count() }}</p>
                </div>
                <div class="rounded-3xl border border-white/5 bg-slate-950 p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Assigned Properties</p>
                    <p class="mt-3 text-3xl font-light text-emerald-400">{{ $assignedPropertiesCount }}</p>
                </div>
                <div class="rounded-3xl border border-white/5 bg-slate-950 p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Available for Assignment</p>
                    <p class="mt-3 text-3xl font-light text-indigo-400">{{ $agents->where('assigned_properties_count', 0)->count() }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-white/5 bg-slate-950 shadow-2xl">
                <div class="border-b border-white/5 bg-slate-900/50 p-6">
                    <h3 class="text-lg font-bold uppercase tracking-wider text-white">
                        Agent Assignments Table
                    </h3>
                    <p class="mt-1 text-sm text-slate-400">Assigned properties are grouped by agent for faster review.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-white/10 bg-slate-900/50 text-[10px] font-bold uppercase tracking-[0.3em] text-slate-400">
                                <th class="p-6">Agent</th>
                                <th class="p-6">Assigned Properties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($agents as $agent)
                                <tr class="align-top transition-colors hover:bg-slate-800/30">
                                    <td class="w-72 p-6">
                                        <div class="font-bold uppercase tracking-wide text-white">{{ $agent->name }}</div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $agent->email }}</div>
                                        <span class="mt-4 inline-flex rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-indigo-300">
                                            {{ $agent->assigned_properties_count }} assigned
                                        </span>
                                    </td>
                                    <td class="p-6">
                                        @if($agent->assignedProperties->isNotEmpty())
                                            <div class="overflow-hidden rounded-2xl border border-white/5">
                                                <table class="w-full text-left">
                                                    <thead>
                                                        <tr class="bg-slate-900/70 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500">
                                                            <th class="p-4">Property</th>
                                                            <th class="p-4">Customer</th>
                                                            <th class="p-4">Price</th>
                                                            <th class="p-4">Status</th>
                                                            <th class="p-4 text-right">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-white/5">
                                                        @foreach($agent->assignedProperties as $property)
                                                            <tr>
                                                                <td class="p-4">
                                                                    <div class="flex items-center gap-3">
                                                                        @if($property->thumbnail)
                                                                            <img src="{{ asset('storage/' . $property->thumbnail) }}" alt="{{ $property->name }}" class="h-12 w-12 rounded-xl object-cover">
                                                                        @else
                                                                            <div class="h-12 w-12 rounded-xl border border-white/10 bg-slate-900"></div>
                                                                        @endif
                                                                        <div>
                                                                            <div class="text-sm font-bold uppercase tracking-wide text-white">{{ $property->name }}</div>
                                                                            <div class="max-w-xs text-xs text-slate-500">{{ Str::limit($property->location ?? $property->description, 80) }}</div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="p-4">
                                                                    <div class="text-sm font-semibold text-indigo-300">{{ $property->customer?->name ?? 'No customer' }}</div>
                                                                    <div class="text-xs text-slate-500">{{ $property->customer?->email ?? '-' }}</div>
                                                                </td>
                                                                <td class="p-4 font-mono text-sm text-emerald-400">${{ number_format($property->price) }}</td>
                                                                <td class="p-4">
                                                                    <span class="rounded-full border border-slate-500/30 bg-slate-800/50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">
                                                                        {{ ucfirst($property->status) }}
                                                                    </span>
                                                                </td>
                                                                <td class="p-4 text-right">
                                                                    <form method="POST" action="{{ route('admin.properties.unassign', $property) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Unassign this agent from ' . $property->name . '?') }});">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="rounded-full border border-red-500/30 px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-red-300 transition hover:bg-red-500 hover:text-white">
                                                                            Unassign
                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="rounded-2xl border border-dashed border-white/10 bg-slate-900/40 p-8 text-center text-sm text-slate-500">
                                                No assigned properties yet.
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="p-16 text-center text-lg text-slate-500">
                                        No active agents found.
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
