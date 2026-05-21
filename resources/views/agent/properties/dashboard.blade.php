<x-app-layout>
    <div class="border-b border-white/5 bg-[#0a0a0a] py-16">
        <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8">
<h4 class="text-amber-400 tracking-[0.4em] text-[10px] font-bold uppercase mb-3">Executive Dashboard</h4>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <h1 class="text-3xl md:text-4xl font-light text-white tracking-widest uppercase">
    Agent Portfolio <span class="font-bold text-amber-300">{{ Auth::user()->name }}</span>
                </h1>
                <a href="{{ route('agent.properties.index') }}" class="inline-block px-8 py-4 bg-amber-500 text-slate-900 text-[10px] font-bold uppercase tracking-[0.3em] hover:bg-slate-900 hover:text-amber-400 transition-all duration-500 hover:shadow-xl hover:scale-105">
                    View Assignments
                </a>
            </div>
        </div>
    </div>

    <div class="min-h-screen bg-[#0a0a0a] py-16">
        <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8">
            
            {{-- PORTFOLIO METRICS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="bg-slate-950 border border-white/5 p-8 shadow-2xl rounded-3xl">
                    <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] mb-4">Active Listings</h3>
                    <div class="flex items-end justify-between">
                        <p class="text-4xl text-white font-light">{{ $propertyCount }}</p>
                        <a href="{{ route('agent.properties.index') }}" class="text-amber-400 text-[9px] uppercase font-bold tracking-widest hover:text-white transition-colors">Manage All →</a>
                    </div>
                </div>

                <div class="bg-slate-950 border border-white/5 p-8 shadow-2xl rounded-3xl">
                    <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] mb-4">Completed Sales</h3>
                    <p class="text-4xl text-emerald-400 font-light font-bold">{{ $soldCount }}</p>
                </div>

                <div class="bg-slate-950 border border-white/5 p-8 shadow-2xl rounded-3xl">
                    <h3 class="text-slate-500 text-[10px] uppercase tracking-[0.3em] mb-4">Portfolio Value</h3>
                    <p class="text-2xl md:text-3xl text-white font-light font-mono">${{ number_format($totalValue) }}</p>
                </div>
            </div>

            {{-- HIGHLIGHT SECTION --}}
            <div class="bg-slate-950 border border-white/5 p-12 rounded-3xl shadow-2xl text-center md:text-left">
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-3xl font-light text-white uppercase tracking-[0.15em] mb-6">Professional Workflow</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                        <div>
                            <p class="text-slate-400 text-lg leading-relaxed mb-8 max-w-lg">
                                Handle assigned customer properties, manage transactions, mark deals complete. Post-deal properties return to admin pool for reassignment.
                            </p>
                            <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                                <a href="{{ route('agent.properties.index') }}" class="text-amber-400 text-[11px] font-bold uppercase tracking-[0.25em] border-b border-amber-500/30 pb-1 hover:text-white hover:border-white transition-all">
                                    View Properties
                                </a>
                                <a href="{{ route('properties.index') }}" class="text-slate-400 text-[11px] font-bold uppercase tracking-[0.25em] border-b pb-1 hover:text-slate-300 transition-all">
                                    Market Overview
                                </a>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-8 md:mt-0">
                            <div class="bg-amber-500/10 border border-amber-500/20 p-6 rounded-2xl">
                                <div class="text-2xl font-light text-amber-400 mb-2">Customer</div>
                                <div class="text-amber-300 font-bold text-sm uppercase tracking-wide">Property Owners</div>
                            </div>
                            <div class="bg-emerald-500/10 border border-emerald-500/20 p-6 rounded-2xl">
                                <div class="text-2xl font-light text-emerald-400 mb-2">Agent</div>
                                <div class="text-emerald-300 font-bold text-sm uppercase tracking-wide">Transaction Handler</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

