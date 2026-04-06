<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-white tracking-tight">
                {{ __('Property Listings') }}
            </h2>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('properties.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-6 rounded-xl shadow-[0_4px_14px_0_rgba(99,102,241,0.39)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.23)] hover:-translate-y-1 transition-all duration-300">
                    + Add Property
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 border border-white/5 shadow-2xl sm:rounded-3xl overflow-hidden">
                <table class="w-full text-left text-slate-300">
                    <thead class="bg-slate-950 border-b border-white/10">
                        <tr>
                            <th class="p-5 font-semibold text-xs tracking-widest text-slate-400 uppercase">Title</th>
                            <th class="p-5 font-semibold text-xs tracking-widest text-slate-400 uppercase">Price</th>
                            <th class="p-5 font-semibold text-xs tracking-widest text-slate-400 uppercase">Status</th>
                            @if(auth()->user()->role === 'admin')
                                <th class="p-5 font-semibold text-xs tracking-widest text-slate-400 uppercase text-right">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($properties as $property)
                        <tr class="hover:bg-slate-800/50 transition-colors duration-200 group">
                            <td class="p-5">
                                <div class="font-bold text-lg text-white group-hover:text-indigo-400 transition-colors">{{ $property->title }}</div>
                                <div class="text-sm text-slate-500 line-clamp-1">{{ $property->description }}</div>
                            </td>
                            <td class="p-5 text-indigo-400 font-bold tracking-wide">₱{{ number_format($property->price, 2) }}</td>
                            <td class="p-5">
                                <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-full {{ $property->status === 'Available' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-pink-500/10 text-pink-400 border border-pink-500/20' }}">
                                    {{ $property->status }}
                                </span>
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td class="p-5 text-right flex justify-end gap-3">
                                <a href="{{ route('properties.edit', $property->id) }}" class="px-3 py-1.5 text-sm font-medium bg-slate-800 text-slate-300 rounded-lg hover:bg-indigo-600 hover:text-white transition-all duration-300">Edit</a>
                                <form action="{{ route('properties.destroy', $property->id) }}" method="POST" onsubmit="return confirm('Delete this property?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-sm font-medium bg-slate-800 text-slate-300 rounded-lg hover:bg-red-500 hover:text-white transition-all duration-300">Delete</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>