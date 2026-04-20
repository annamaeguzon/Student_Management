@php
    $userInitial = strtoupper(substr(trim(Auth::user()->name), 0, 1));
@endphp

<nav x-data="{ open: false }" class="border-b border-[#e8eef7] bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04)]">
    <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center text-[#3b82f6]">
                <svg class="h-9 w-9" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M22.378 5.48 34.52 11.1 22.378 16.72 10.255 11.1 22.378 5.48Z" fill="#3B82F6"/>
                    <path d="M15.48 16.588v7.105c0 .457.248.88.647 1.105l5.543 3.113a1.38 1.38 0 0 0 1.354 0l5.543-3.113c.4-.224.648-.648.648-1.105v-7.105" stroke="#3B82F6" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.44 18.078v6.295M8.44 24.373l4.44 2.552M8.44 24.373 4 21.84" stroke="#3B82F6" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M4 15.205v6.636l8.88 5.084" stroke="#3B82F6" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="text-[18px] font-bold tracking-[-0.02em] text-[#1e3a67] sm:text-[20px]">Student Management</span>
        </a>

        <div class="hidden items-center sm:flex">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center gap-1 rounded-full px-1 py-1 text-[15px] font-semibold text-[#1f365c] transition hover:bg-[#f5f9ff] focus:outline-none focus:ring-2 focus:ring-[#60a5fa] focus:ring-offset-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#eaf2ff] text-[12px] font-bold text-[#4f7df0]">
                            {{ $userInitial }}
                        </span>
                        <svg class="h-4 w-4 text-[#6f86b4]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 10.17l3.71-2.94a.75.75 0 1 1 .93 1.18l-4.18 3.3a.75.75 0 0 1-.93 0l-4.18-3.3a.75.75 0 0 1-.12-1.2Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('My Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <div class="flex items-center sm:hidden">
            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-[#1f365c] transition hover:bg-[#f5f9ff] hover:text-[#1f365c] focus:outline-none focus:ring-2 focus:ring-[#60a5fa] focus:ring-offset-2">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{ 'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden border-t border-[#e8eef7] bg-white sm:hidden">
        <div class="space-y-1 px-4 py-4">
            <div class="pb-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#dbeafe] text-lg font-extrabold text-[#2563eb] shadow-[0_8px_18px_rgba(59,130,246,0.18)]">
                    {{ $userInitial }}
                </div>
                <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <x-responsive-nav-link :href="route('profile.edit')">
                {{ __('My Profile') }}
            </x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
