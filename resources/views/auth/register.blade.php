<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-[30px] font-extrabold tracking-[-0.04em] text-[#183153]">Create account</h2>
        <p class="mt-2 text-sm leading-6 text-[#6b7a90]">
            Set up your account to access the student management system.
        </p>
    </div>

    <x-auth-session-status class="mb-5 rounded-2xl border border-[#dbeafe] bg-[#eff6ff] px-4 py-3 text-sm text-[#1d4ed8]" :status="session('status')" />

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-sm font-semibold text-[#355070]" />
            <x-text-input id="name" class="mt-2 block h-[52px] w-full rounded-2xl border-[#d7e3f4] bg-white px-4 text-[15px] text-[#334155] shadow-[0_10px_24px_rgba(148,163,184,0.08)] focus:border-[#3b82f6] focus:ring-[#3b82f6]" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-[#355070]" />
            <x-text-input id="email" class="mt-2 block h-[52px] w-full rounded-2xl border-[#d7e3f4] bg-white px-4 text-[15px] text-[#334155] shadow-[0_10px_24px_rgba(148,163,184,0.08)] focus:border-[#3b82f6] focus:ring-[#3b82f6]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-[#355070]" />

            <x-text-input id="password"
                            class="mt-2 block h-[52px] w-full rounded-2xl border-[#d7e3f4] bg-white px-4 text-[15px] text-[#334155] shadow-[0_10px_24px_rgba(148,163,184,0.08)] focus:border-[#3b82f6] focus:ring-[#3b82f6]"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-[#355070]" />

            <x-text-input id="password_confirmation"
                            class="mt-2 block h-[52px] w-full rounded-2xl border-[#d7e3f4] bg-white px-4 text-[15px] text-[#334155] shadow-[0_10px_24px_rgba(148,163,184,0.08)] focus:border-[#3b82f6] focus:ring-[#3b82f6]"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="flex h-[52px] w-full items-center justify-center rounded-2xl border-0 bg-[#2563eb] text-sm font-bold normal-case tracking-normal shadow-[0_16px_30px_rgba(37,99,235,0.22)] hover:bg-[#1d4ed8] focus:bg-[#1d4ed8] active:bg-[#1e40af]">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm text-[#6b7a90]">
                {{ __("Already have an account?") }} 
                <a href="{{ route('login') }}" class="font-semibold text-[#2563eb] transition hover:text-[#1d4ed8]">
                    {{ __('Log in here') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
