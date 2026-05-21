<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold uppercase tracking-tight text-white">Assignment Access Only</h2>
    </x-slot>

    <div class="min-h-screen bg-[#0a0a0a] py-12">
        <div class="mx-auto w-full max-w-[1600px]">
            <div class="border-l border-[#C5A880]/50 bg-white/[0.03] px-6 py-8 shadow-[0_30px_90px_rgba(0,0,0,0.35)]">
                <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.3em] text-[#C5A880]">Agent Workspace</p>
                <h3 class="text-3xl font-extralight uppercase tracking-[0.2em] text-white">Client Submissions Only</h3>
                <p class="mt-5 max-w-2xl text-sm font-light leading-7 text-slate-400">
                    Agent accounts manage active assignments, customer inquiries, and transaction status. New property submissions are handled through client accounts.
                </p>
                <a href="{{ route('agent.dashboard') }}" class="mt-8 inline-flex rounded-full border border-[#C5A880]/40 px-6 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#C5A880] transition hover:bg-[#C5A880] hover:text-slate-950">
                    Return To Active Property
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
