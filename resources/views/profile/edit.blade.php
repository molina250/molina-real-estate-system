<x-app-layout>
    @php
        $role = strtolower(trim($user->role ?? ''));
        $dashboardRoute = in_array($role, ['admin', 'agent', 'client', 'customer'])
            ? $role . '.dashboard'
            : 'dashboard';
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#C5A880]">{{ __('Account Settings') }}</p>
                <h2 class="mt-2 text-3xl font-extralight uppercase tracking-[0.18em] text-white">
                    {{ $user->name }}
                </h2>
                <p class="mt-2 text-sm text-slate-400">{{ ucfirst($role ?: 'user') }} account</p>
            </div>

            <a href="{{ route($dashboardRoute) }}" class="inline-flex w-fit items-center rounded-full border border-white/10 px-5 py-2 text-[10px] font-bold uppercase tracking-[0.18em] text-white/70 transition hover:border-[#C5A880]/60 hover:text-[#C5A880]">
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </x-slot>

    <div class="mx-auto w-full max-w-5xl space-y-6 py-8">
            <div class="rounded-lg border border-white/10 bg-white/[0.03] p-5 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="rounded-lg border border-white/10 bg-white/[0.03] p-5 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="rounded-lg border border-red-500/20 bg-red-950/10 p-5 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
    </div>
</x-app-layout>
