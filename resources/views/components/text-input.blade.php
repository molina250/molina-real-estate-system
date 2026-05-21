@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'bg-slate-950 border border-slate-800 text-white focus:border-[#C5A880] focus:ring focus:ring-[#C5A880]/30 rounded-xl shadow-inner transition-all duration-300 placeholder-slate-600 font-medium pr-12']) !!}>

