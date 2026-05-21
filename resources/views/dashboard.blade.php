<x-app-layout>
    
    @if(Auth::user()->role === 'admin')
        <x-slot name="header">
            <h2 class="font-extrabold text-2xl text-white tracking-tight uppercase">
                {{ __('Admin Command Center') }}
            </h2>
        </x-slot>

        <div class="py-12 bg-slate-950 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-slate-900 border border-white/5 rounded-3xl p-10 shadow-2xl relative overflow-hidden group hover:border-indigo-500/30 transition-all duration-500">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-500/10 rounded-full blur-[120px] group-hover:bg-indigo-500/20 transition-all duration-500"></div>
                    
                    <div class="relative z-10">
                        <h3 class="text-3xl font-extrabold text-white mb-2">Welcome, {{ Auth::user()->name }}</h3>
                        <p class="text-slate-400 mb-10 tracking-wide">Your real estate empire at a glance. Manage listings and track performance.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="bg-slate-950 p-8 rounded-2xl border border-white/5 shadow-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_10px_40px_rgba(99,102,241,0.2)] hover:border-indigo-500/50">
                                <h4 class="text-indigo-400 font-semibold tracking-[0.2em] text-xs uppercase mb-3">Total Properties</h4>
                                <p class="text-7xl font-extrabold text-white tracking-tighter">
                                    {{ $totalProperties ?? 0 }}
                                </p>
                                <p class="text-slate-500 text-[10px] mt-4 uppercase tracking-widest font-bold">Updated Live from Database</p>
                            </div>

                            <div class="bg-slate-950/40 p-8 rounded-2xl border border-dashed border-white/10 flex flex-col justify-center">
                                <h4 class="text-slate-500 font-semibold tracking-widest text-xs uppercase mb-3">Core System Status</h4>
                                <div class="flex items-center gap-3">
                                    <div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                                    <p class="text-slate-200 font-medium tracking-wide text-lg">Molina Cloud Sync Active</p>
                                </div>
                                <div class="mt-6 flex gap-4">
                                    <a href="{{ route('admin.properties.index') }}" class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest hover:text-white transition-colors">Manage →</a>
                                    <a href="{{ route('admin.properties.create') }}" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest hover:text-white transition-colors">Add New +</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        <div class="relative h-[85vh] w-full flex items-center justify-center overflow-hidden bg-slate-950">
            <div class="absolute inset-0">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=2075&auto=format&fit=crop" class="w-full h-full object-cover opacity-40 mix-blend-luminosity" alt="Luxury Architecture">
                <div class="absolute inset-0 bg-gradient-to-b from-slate-950/50 via-slate-950/20 to-slate-950"></div>
            </div>

            <div class="relative z-10 text-center px-4 mt-12">
                <h4 class="text-indigo-400 tracking-[0.4em] text-sm font-semibold uppercase mb-6 drop-shadow-lg">
                    Welcome, {{ Auth::user()->name }}
                </h4>
                <h1 class="text-5xl md:text-7xl font-light text-white tracking-tight mb-6 leading-tight">
                    Elevate Your <br>
                    <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400">Standard of Living</span>
                </h1>
                <p class="text-slate-300 text-lg font-light mb-10 max-w-2xl mx-auto tracking-wide">
                    Discover a curated portfolio of extraordinary properties designed for those who demand the absolute best.
                </p>
                
                <div class="flex justify-center items-center">
                    <a href="/properties" class="inline-block bg-white text-slate-900 px-12 py-4 text-xs tracking-[0.2em] font-bold uppercase hover:bg-indigo-500 hover:text-white transition-all duration-500">
                        Explore Collection
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-slate-950 py-24 border-t border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-light text-white tracking-widest uppercase mb-12">Featured Residency</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-0 overflow-hidden rounded-2xl border border-white/10 shadow-2xl">
                    <div class="h-96 md:h-auto relative">
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?q=80&w=2070&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover" alt="Interior">
                    </div>
                    <div class="bg-slate-900 p-12 flex flex-col justify-center text-left">
                        <h4 class="text-indigo-500 tracking-[0.2em] text-xs font-bold uppercase mb-2">The Obsidian Villa</h4>
                        <h3 class="text-4xl font-light text-white mb-6 uppercase tracking-wider">Masterpiece of Modernity</h3>
                        <p class="text-slate-400 font-light leading-relaxed mb-8">
                            Experience panoramic city views through floor-to-ceiling glass, private infinity pools, and smart-home integration in the heart of the exclusive Highlands District.
                        </p>
                        <div>
                            <a href="/properties" class="inline-flex items-center text-white text-xs tracking-[0.2em] uppercase font-bold group">
                                View Details 
                                <span class="ml-2 transform group-hover:translate-x-2 transition-transform duration-300">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</x-app-layout>