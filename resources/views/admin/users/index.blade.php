<x-app-layout>
    <div class="bg-slate-950 border-b border-white/5 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h4 class="text-indigo-500 tracking-[0.4em] text-[10px] font-bold uppercase mb-3">System Oversight</h4>
            <h1 class="text-3xl md:text-4xl font-light text-white tracking-widest uppercase">
                Account Management
            </h1>
        </div>
    </div>

    <div class="bg-slate-900 min-h-screen py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-8 p-4 bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-xs tracking-widest uppercase text-center font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-slate-950 border border-white/10 shadow-2xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/50 text-slate-500 text-[10px] uppercase tracking-[0.2em] font-bold border-b border-white/5">
                            <th class="p-6">Account Name</th>
                            <th class="p-6">Contact Email</th>
                            <th class="p-6">Role</th>
                            <th class="p-6">System Status</th>
                            <th class="p-6 text-right">Access Control</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-300 font-light tracking-wider">
                        @foreach($users as $user)
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                
                                <td class="p-6 uppercase">{{ $user->name }}</td>
                                
                                <td class="p-6 text-slate-400 text-xs">{{ $user->email }}</td>
                                
                                <td class="p-6">
                                    <span class="px-3 py-1 text-[9px] font-bold uppercase tracking-widest border border-white/10
                                        {{ $user->role === 'agent' ? 'text-indigo-400 border-indigo-500/20' : 'text-slate-400' }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                
                                <td class="p-6">
                                    <span class="px-3 py-1 text-[9px] font-bold uppercase tracking-widest border 
                                        {{ $user->status === 'active' ? 'border-green-500/30 text-green-400 bg-green-500/10' : 'border-red-500/30 text-red-400 bg-red-500/10' }}">
                                        {{ $user->status }}
                                    </span>
                                </td>
                                
                                <td class="p-6 text-right">
                                    <div class="flex justify-end items-center gap-6">
                                        
                                        @if($user->role === 'agent')
                                            <a href="{{ route('admin.users.transactions', $user) }}" class="text-[10px] font-bold uppercase tracking-widest text-amber-400 hover:text-amber-300 px-3 py-1 border border-amber-500/30 rounded-full transition-all">
                                                View Transactions
                                            </a>
                                        @elseif($user->role === 'client')
                                            <div class="space-x-2">
                                                <form action="{{ route('admin.users.promote-agent', $user->id) }}" method="POST" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" onclick="return confirm('Promote {{ $user->name }} to Agent?')" class="text-[10px] font-bold uppercase tracking-widest text-amber-400 hover:text-white px-3 py-1 border border-amber-500/30 rounded-full transition-all">
                                                        Agent
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.users.promote-customer', $user->id) }}" method="POST" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" onclick="return confirm('Promote {{ $user->name }} to Customer?')" class="text-[10px] font-bold uppercase tracking-widest text-emerald-400 hover:text-emerald-300 px-3 py-1 border border-emerald-500/30 rounded-full transition-all">
                                                        Customer
                                                    </button>
                                                </form>
                                            </div>
                                        @endif

                                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                    onclick="return confirm('Change status for {{ $user->name }}?')"
                                                    class="text-[10px] font-bold uppercase tracking-widest transition-colors duration-300
                                                    {{ $user->status === 'active' ? 'text-slate-500 hover:text-red-500' : 'text-red-500 hover:text-green-400' }}">
                                                
                                                {{ $user->status === 'active' ? 'Disable' : 'Restore' }}
                                                
                                            </button>
                                        </form>

                                    </div>
                                </td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if($users->isEmpty())
                    <div class="p-10 text-center text-slate-500 text-xs uppercase tracking-widest font-light">
                        No other accounts registered in the system.
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>