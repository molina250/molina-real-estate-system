@php
    $accountUser = auth()->user();
    $accountRole = strtolower(trim($accountUser->role ?? 'user'));
    $accountStatus = strtolower(trim($accountUser->status ?? 'active'));
@endphp

<section class="rounded-lg border border-white/10 bg-black/35 p-5 shadow-[0_24px_70px_rgba(0,0,0,0.28)] backdrop-blur sm:p-6">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#C5A880]">Account Profile</p>
            <h2 class="mt-3 truncate text-2xl font-extralight uppercase tracking-[0.16em] text-white">
                {{ $accountUser->name }}
            </h2>
            <p class="mt-2 break-all text-sm font-light text-slate-400">{{ $accountUser->email }}</p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:min-w-[22rem]">
            <div class="rounded-lg border border-white/10 bg-white/[0.04] px-4 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Role</p>
                <p class="mt-1 text-sm font-semibold uppercase tracking-[0.16em] text-slate-200">{{ ucfirst($accountRole) }}</p>
            </div>
            <div class="rounded-lg border border-white/10 bg-white/[0.04] px-4 py-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">Status</p>
                <p class="mt-1 text-sm font-semibold uppercase tracking-[0.16em] text-slate-200">{{ ucfirst($accountStatus) }}</p>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="inline-flex shrink-0 items-center justify-center rounded-full border border-[#C5A880]/40 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#C5A880] transition hover:bg-[#C5A880] hover:text-slate-950">
            Edit Account
        </a>
    </div>
</section>
