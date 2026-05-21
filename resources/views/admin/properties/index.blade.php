<x-app-layout>
    <div class="bg-slate-950 border-b border-white/5 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h4 class="text-indigo-500 tracking-[0.4em] text-[10px] font-bold uppercase mb-3">Assignment Center</h4>
            <h1 class="text-3xl md:text-4xl font-light text-white tracking-widest uppercase">
                Assign Agents to Properties
            </h1>
        </div>
    </div>

    <div class="bg-slate-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-xl text-sm uppercase tracking-wider font-bold text-center">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-8 p-4 bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl text-sm uppercase tracking-wider font-bold text-center">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-slate-950 border border-white/5 shadow-2xl rounded-3xl overflow-hidden">
                <div class="bg-slate-900/50 p-6 border-b border-white/5">
                    <h3 class="text-white text-lg font-bold uppercase tracking-wider">
                        {{ $properties->total() }} Unassigned Customer Properties
                    </h3>
                    <p class="text-slate-400 text-sm mt-1">Properties submitted by customers waiting for agent assignment</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-900/50 text-slate-400 text-[10px] uppercase tracking-[0.3em] font-bold border-b border-white/10">
                                <th class="p-6">Property</th>
                                <th class="p-6">Customer</th>
                                <th class="p-6">Price</th>
                                <th class="p-6">Status</th>
                                <th class="p-8 text-right">Assign Agent</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($properties as $property)
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <img src="{{ asset('storage/' . $property->thumbnail) }}" class="w-16 h-16 rounded-xl object-cover shadow-lg">
                                            <div>
                                                <div class="font-bold text-white text-sm uppercase tracking-wide">{{ $property->name }}</div>
                                                <div class="text-slate-500 text-xs max-w-xs">{{ Str::limit($property->description, 100) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <div class="font-semibold text-indigo-400 text-sm">{{ $property->customer->name }}</div>
                                        <div class="text-slate-500 text-xs">{{ $property->customer->email }}</div>
                                    </td>
                                    <td class="p-6 font-mono text-lg text-emerald-400">${{ number_format($property->price) }}</td>
                                    <td class="p-6">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider border bg-slate-800/50 border-slate-500/30 text-slate-400">
                                            {{ ucfirst($property->status) }}
                                        </span>
                                    </td>
                                    <td class="p-8">
                                        <form method="POST" action="{{ route('admin.properties.assign', $property) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <select name="agent_id" class="bg-slate-800 border border-slate-600 text-white text-sm rounded-lg px-3 py-2 mr-3 focus:border-indigo-500 focus:ring-indigo-500/20" required>
                                                <option value="">Select Agent</option>
                                                @foreach($agents as $agent)
                                                    <option value="{{ $agent->id }}" {{ old('agent_id', $property->agent_id) == $agent->id ? 'selected' : '' }}>
                                                        {{ $agent->name }} ({{ $agent->propertiesAsAgent->count() }} properties)
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-6 py-2 rounded-lg text-sm uppercase tracking-wide shadow-md hover:shadow-lg transition-all">
                                                Assign
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-16 text-center">
                                        <div class="text-slate-500 text-lg">
                                            🎉 All customer properties have been assigned to agents!
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-slate-900/50 px-6 py-4 border-t border-white/10">
                    {{ $properties->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

