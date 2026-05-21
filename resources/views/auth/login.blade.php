<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4 relative">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative" x-data="{ showPassword: false }">
                <input 
                    id="password" 
                    class="block mt-1 w-full pr-12 bg-slate-950 border border-slate-800 text-white focus:border-[#C5A880] focus:ring focus:ring-[#C5A880]/30 rounded-xl shadow-inner transition-all duration-300 placeholder-slate-600 font-medium"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    required 
                    autocomplete="current-password" />
                <button 
                    type="button"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                    @click="showPassword = !showPassword"
                    title="Toggle password visibility">
                    <svg x-show="!showPassword" class="h-5 w-5 text-slate-400 hover:text-[#C5A880] transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" class="h-5 w-5 text-slate-400 hover:text-[#C5A880] transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L19 19" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-800 text-[#C5A880] shadow-sm focus:ring-[#C5A880]/30 bg-slate-950" name="remember">
                <span class="ms-2 text-sm text-slate-400 font-thin">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-8">
            
            @if (Route::has('register'))
                <a class="text-sm font-thin text-slate-400 hover:text-[#C5A880] underline transition-colors duration-300" href="{{ route('register') }}">
                    {{ __("Don't have an account?") }}
                </a>
            @endif

            <div class="flex items-center gap-5">
                @if (Route::has('password.request'))
                    <a class="text-sm font-thin text-slate-500 hover:text-slate-300 transition-colors duration-300" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="!px-6 !py-3 !text-sm font-bold tracking-widest uppercase flex-shrink-0 bg-[#C5A880]/10 hover:bg-[#C5A880]/20 border-[#C5A880]/30 text-[#C5A880] transition-all duration-300">
                    {{ __('LOG IN') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>
