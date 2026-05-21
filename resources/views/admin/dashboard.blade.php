<x-app-layout>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 border-b border-white/5">

    {{-- HEADER --}}
    <div class="bg-slate-950/50 backdrop-blur-sm border-b border-white/5 py-12 px-8">
        <div class="max-w-7xl mx-auto">
            <h4 class="text-amber-400 tracking-[0.4em] text-[10px] font-bold uppercase mb-4">Executive Dashboard</h4>
            <h1 class="text-4xl md:text-5xl font-light text-white tracking-widest uppercase leading-tight">
                System Performance Overview
            </h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-8 py-16 space-y-16">
        
        {{-- KEY METRICS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group bg-slate-950/70 border border-white/5 backdrop-blur-sm p-8 rounded-3xl shadow-2xl hover:border-indigo-500/50 transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(79,70,229,0.25)]">
                <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold mb-4 group-hover:text-amber-300 transition-colors">Total Revenue</h3>
                <p class="text-3xl md:text-4xl font-extralight text-white mb-2">${{ number_format($revenue) }}</p>
                <div class="flex items-center text-amber-400 text-sm font-mono tracking-wider">
                    <svg class="w-4 h-4 mr-1" fill="currentColor">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    {{ $soldCount }} sales
                </div>
            </div>

            <div class="group bg-slate-950/70 border border-white/5 backdrop-blur-sm p-8 rounded-3xl shadow-2xl hover:border-emerald-500/50 transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(34,197,94,0.25)]">
                <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold mb-4 group-hover:text-emerald-400 transition-colors">Active Agents</h3>
                <p class="text-3xl md:text-4xl font-light text-white">{{ $agentsCount }}</p>
            </div>

            <div class="group bg-slate-950/70 border border-white/5 backdrop-blur-sm p-8 rounded-3xl shadow-2xl hover:border-indigo-500/50 transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(79,70,229,0.25)]">
                <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold mb-4 group-hover:text-indigo-400 transition-colors">Active Customers</h3>
                <p class="text-3xl md:text-4xl font-light text-white">{{ $customersCount }}</p>
            </div>

            <div class="group bg-slate-950/70 border border-white/5 backdrop-blur-sm p-8 rounded-3xl shadow-2xl hover:border-amber-500/50 transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_25px_50px_-12px_rgba(251,191,36,0.25)]">
                <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] font-bold mb-4 group-hover:text-amber-400 transition-colors">Unassigned Properties</h3>
                <p class="text-3xl md:text-4xl font-light text-white">{{ $unassignedProperties }}</p>
                @if($unassignedProperties > 0)
                    <a href="{{ route('admin.properties.index') }}" class="text-xs uppercase tracking-widest text-amber-400 hover:text-amber-300 font-bold mt-2 inline-flex items-center gap-1">
                        Assign Now → 
                    </a>
                @endif
            </div>
        </div>

        {{-- CHART --}}
        <div class="bg-slate-950/50 border border-white/5 backdrop-blur-sm rounded-3xl p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-light text-white tracking-[0.1em] uppercase">Sales Performance YTD</h2>
                <div class="flex gap-4 text-sm text-slate-400">
                    <span class="flex items-center gap-2"><div class="w-3 h-3 bg-indigo-500 rounded-full"></div>Sold</span>
                    <span class="flex items-center gap-2"><div class="w-3 h-3 bg-slate-500 rounded-full"></div>Reserved</span>
                </div>
            </div>
            <div class="relative h-96">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        {{-- LISTING ASSIGNMENT HUB --}}
        @if(isset($pendingProperties) && $pendingProperties->count() > 0)
        <div class="bg-slate-950/50 border border-white/5 backdrop-blur-sm rounded-3xl p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-light text-white tracking-[0.1em] uppercase">Listing Assignment Hub</h2>
                    <p class="text-slate-400 text-sm mt-2">{{ $pendingProperties->count() }} Pending Client Submissions</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="p-4 text-left font-light uppercase tracking-wider text-xs text-slate-400">Property</th>
                            <th class="p-4 text-left font-light uppercase tracking-wider text-xs text-slate-400">Client</th>
                            <th class="p-4 text-right font-light uppercase tracking-wider text-xs text-slate-400">Price</th>
                            <th class="p-4 text-right font-light uppercase tracking-wider text-xs text-slate-400">Assign Agent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingProperties as $property)
                        <tr class="hover:bg-slate-900/50 transition-colors group">
                            <td class="p-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-xl flex items-center justify-center border border-amber-500/30 overflow-hidden">
                                        @if($property->images->first())
                                        <img src="{{ Storage::url($property->images->first()->image) }}" alt="" class="w-full h-full object-cover">
                                        @else
                                        <span class="text-xs font-bold text-amber-400">🏠</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-white text-sm">{{ Str::limit($property->name, 30) }}</div>
                                        <div class="text-slate-500 text-xs">{{ $property->location }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="font-semibold text-indigo-400 text-sm">{{ $property->customer->name ?? 'N/A' }}</div>
                                <div class="text-slate-500 text-xs">{{ $property->customer->email ?? '' }}</div>
                            </td>
                            <td class="p-4 text-right">
                                <div class="text-amber-400 font-mono text-lg font-bold">${{ number_format($property->price) }}</div>
                            </td>
                            <td class="p-4">
                                <form method="POST" action="{{ route('admin.properties.assign', $property) }}" class="inline-flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="agent_id" class="bg-slate-800/50 border border-slate-700/50 text-white text-sm rounded-xl px-3 py-2 focus:border-indigo-500 focus:ring-indigo-500/20 backdrop-blur-sm hover:border-slate-600 transition-all min-w-[200px]" required>
                                        <option value="">Select Agent</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}">{{ $agent->name }} ({{ $agent->properties()->whereNotNull('agent_id')->count() }} active)</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-xl text-sm font-bold uppercase tracking-wider transition-all whitespace-nowrap shadow-lg hover:shadow-xl">Assign</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- ACTION LINKS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-12 border-t border-white/5"> 
            <a href="{{ route('admin.users.index') }}" class="group bg-slate-950/70 border border-white/5 backdrop-blur p-8 rounded-3xl text-center hover:border-indigo-500/50 hover:bg-indigo-500/5 transition-all duration-300">
                <div class="text-4xl mb-4">👥</div>
                <h3 class="text-lg font-light uppercase tracking-wider mb-2 text-white">Manage Users</h3>
                <p class="text-slate-400 text-sm group-hover:text-indigo-400 transition-colors">Promote, disable accounts</p>
            </a>
            <a href="{{ route('admin.properties.index') }}" class="group bg-slate-950/70 border border-white/5 backdrop-blur p-8 rounded-3xl text-center hover:border-emerald-500/50 hover:bg-emerald-500/5 transition-all duration-300">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-lg font-light uppercase tracking-wider mb-2 text-white">Assign Properties</h3>
                <p class="text-slate-400 text-sm group-hover:text-emerald-400 transition-colors">{{ $unassignedProperties }} waiting</p>
            </a>
            <a href="{{ route('admin.reports') }}" class="group bg-slate-950/70 border border-white/5 backdrop-blur p-8 rounded-3xl text-center hover:border-amber-500/50 hover:bg-amber-500/5 transition-all duration-300">
                <div class="text-4xl mb-4">📊</div>
                <h3 class="text-lg font-light uppercase tracking-wider mb-2 text-white">Sales Reports</h3>
                <p class="text-slate-400 text-sm group-hover:text-amber-400 transition-colors">Sold & reserved transactions</p>
            </a>
        </div>

    </div>

    <script>
        const ctx = document.getElementById('performanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Sold Properties',
                        data: [{{ implode(',', array_values($soldMonths)) }}],
                        backgroundColor: 'rgba(79, 70, 229, 0.8)',
                        borderColor: 'rgba(79, 70, 229, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                        barThickness: 30
                    },
                    {
                        label: 'Reservations',
                        data: [{{ implode(',', array_values($reservedMonths)) }}],
                        backgroundColor: 'rgba(148, 163, 184, 0.6)',
                        borderColor: 'rgba(148, 163, 184, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                        barThickness: 30
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(255, 255, 255, 0.08)' },
                        ticks: { color: '#94a3b8', font: { size: 12 } } 
                    },
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: '#94a3b8', font: { size: 12 } } 
                    }
                },
                plugins: { 
                    legend: { 
                        labels: { 
                            color: '#e2e8f0', 
                            font: { family: 'Figtree', size: 13 },
                            padding: 30
                        } 
                    } 
                }
            }
        });
    </script>
</x-app-layout>

