<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-white tracking-tight">
            @if(Auth::user()->role === 'admin')
                {{ __('Admin Command Center') }}
            @else
                {{ __('Client Portal') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(Auth::user()->role === 'admin')
                <div class="bg-slate-900 border border-white/5 rounded-3xl p-8 shadow-2xl relative overflow-hidden group hover:border-indigo-500/30 transition-all duration-500">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-[80px] group-hover:bg-indigo-500/20 transition-all duration-500"></div>
                    
                    <h3 class="text-3xl font-extrabold text-white mb-2 relative z-10">Welcome back, {{ Auth::user()->name }}</h3>
                    <p class="text-slate-400 mb-8 relative z-10">Manage your real estate empire, oversee users, and track analytics.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative z-10">
                        <div class="bg-slate-950 p-6 rounded-2xl border border-white/5 shadow-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_10px_40px_rgba(99,102,241,0.15)] hover:border-indigo-500/50">
                            <h4 class="text-indigo-400 font-semibold tracking-wider text-sm uppercase mb-1">Total Properties</h4>
                            <p class="text-4xl font-extrabold text-white">12</p>
                        </div>
                        <div class="bg-slate-950 p-6 rounded-2xl border border-white/5 shadow-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_10px_40px_rgba(236,72,153,0.15)] hover:border-pink-500/50">
                            <h4 class="text-pink-400 font-semibold tracking-wider text-sm uppercase mb-1">Active Users</h4>
                            <p class="text-4xl font-extrabold text-white">45</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-slate-900 border border-white/5 rounded-3xl p-8 shadow-2xl transform transition-all duration-300 hover:shadow-indigo-500/10">
                    <h3 class="text-3xl font-extrabold text-white mb-2">Welcome, {{ Auth::user()->name }}</h3>
                    <p class="text-slate-400">You are successfully logged in. Browse available properties and find your dream home.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>