<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full border border-[#C5A880]/40 bg-[#C5A880] px-5 py-2 text-xs font-bold uppercase tracking-widest text-slate-950 transition hover:border-[#C5A880] hover:bg-[#d8bd95] focus:outline-none focus:ring-2 focus:ring-[#C5A880]/50 disabled:opacity-60']) }}>
    {{ $slot }}
</button>
