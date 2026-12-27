<nav x-data="{ open: false }"
     class="relative z-50 bg-[#241219] border-b border-[#603044] shadow-lg">

    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

        <div class="flex items-center justify-between min-h-[82px]">

            {{-- BRAND --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 group shrink-0">

                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#a83d58] to-[#70243c]
                            flex items-center justify-center shadow-lg
                            group-hover:scale-105 transition duration-300">

                    <svg class="w-7 h-7 text-white"
                         fill="none" stroke="currentColor"
                         stroke-width="1.7" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3L3 8l9 5 9-5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/>
                    </svg>

                </div>

                <div>
                    <h1 class="text-2xl font-black tracking-wider text-white">
                        SKUL<span class="text-orange-400">.</span>
                    </h1>

                    <p class="text-[10px] uppercase tracking-[2px] text-gray-300 font-semibold">
                        Attendance System
                    </p>
                </div>

            </a>


            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden lg:flex items-center gap-2">

                <a href="{{ route('dashboard') }}"
                   class="skul-nav-link {{ request()->routeIs('dashboard') ? 'skul-nav-active' : '' }}">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6"/>
                    </svg>

                    Dashboard
                </a>

                @if(Auth::user()->isAdministrator())

                    <a href="{{ route('admin.dashboard') }}"
                       class="skul-nav-link {{ request()->routeIs('admin.dashboard') ? 'skul-nav-active' : '' }}">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                        </svg>

                        Administration
                    </a>

                @endif

                @if(Auth::user()->isTeacher())

                    <a href="{{ route('teacher.dashboard') }}"
                       class="skul-nav-link {{ request()->routeIs('teacher.dashboard') ? 'skul-nav-active' : '' }}">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3L2 8l10 5 10-5-10-5z"/>
                            <path d="M5 10v6c4 3 10 3 14 0v-6"/>
                        </svg>

                        Teacher Portal
                    </a>

                @endif

            </div>


            {{-- PROFILE --}}
            <div class="hidden sm:flex items-center">

                <x-dropdown align="right" width="56">

                    <x-slot name="trigger">

                        <button type="button"
                                class="skul-profile-button">

                            <div class="skul-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="text-left">
                                <p class="text-sm font-bold text-white">
                                    {{ Auth::user()->name }}
                                </p>

                                <p class="text-xs text-orange-300 capitalize font-semibold">
                                    {{ Auth::user()->role }}
                                </p>
                            </div>

                            <svg class="w-4 h-4 text-gray-300 ml-2"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-bold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            My Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="block w-full px-4 py-2 text-left text-sm
                                           text-red-600 hover:bg-red-50 transition">
                                Log Out
                            </button>
                        </form>

                    </x-slot>

                </x-dropdown>

            </div>


            {{-- MOBILE MENU BUTTON --}}
            <button @click="open = !open"
                    class="lg:hidden p-3 rounded-xl text-white
                           bg-white/10 hover:bg-orange-500/20 transition">

                <svg x-show="!open" class="w-6 h-6"
                     fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="open" x-cloak class="w-6 h-6"
                     fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>

            </button>

        </div>

    </div>


    {{-- MOBILE NAVIGATION --}}
    <div x-show="open"
         x-cloak
         x-transition
         class="lg:hidden border-t border-white/10 bg-[#241219]">

        <div class="px-5 py-4 space-y-2">

            <a href="{{ route('dashboard') }}" class="skul-mobile-link">
                Dashboard
            </a>

            @if(Auth::user()->isAdministrator())
                <a href="{{ route('admin.dashboard') }}" class="skul-mobile-link">
                    Administration
                </a>
            @endif

            @if(Auth::user()->isTeacher())
                <a href="{{ route('teacher.dashboard') }}" class="skul-mobile-link">
                    Teacher Portal
                </a>
            @endif

            <div class="border-t border-white/10 pt-4 mt-4">

                <div class="flex items-center gap-3 mb-4">
                    <div class="skul-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="text-white font-bold text-sm">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-orange-300 text-xs capitalize">
                            {{ Auth::user()->role }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="skul-mobile-link">
                    My Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="skul-mobile-link w-full text-left text-red-300">
                        Log Out
                    </button>
                </form>

            </div>

        </div>

    </div>

</nav>


<style>
    .skul-nav-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 15px;
        border-radius: 9px;
        color: #f0e7e9;
        font-size: 13px;
        font-weight: 700;
        transition: all .3s ease;
    }

    .skul-nav-link svg {
        width: 18px;
        height: 18px;
        color: #e7a0ad;
        transition: all .3s ease;
    }

    .skul-nav-link:hover {
        color: white;
        background: rgba(255,255,255,.09);
        transform: translateY(-2px);
    }

    .skul-nav-link:hover svg {
        color: #fb923c;
        transform: scale(1.12);
    }

    .skul-nav-active {
        color: white;
        background: rgba(242,138,60,.14);
    }

    .skul-nav-active::after {
        content: "";
        position: absolute;
        bottom: 3px;
        left: 15px;
        right: 15px;
        height: 2px;
        background: #fb923c;
        border-radius: 10px;
    }

    .skul-profile-button {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 8px 12px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 12px;
        background: rgba(255,255,255,.06);
        transition: all .3s ease;
    }

    .skul-profile-button:hover {
        background: rgba(255,255,255,.12);
        border-color: rgba(242,138,60,.5);
    }

    .skul-avatar {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #b94a63, #ef873b);
        color: white;
        font-size: 16px;
        font-weight: 900;
        box-shadow: 0 4px 12px rgba(0,0,0,.2);
    }

    .skul-mobile-link {
        display: block;
        padding: 13px 15px;
        border-radius: 9px;
        color: #f0e7e9;
        font-size: 14px;
        font-weight: 650;
        transition: all .25s ease;
    }

    .skul-mobile-link:hover {
        color: #fb923c;
        background: rgba(255,255,255,.08);
        padding-left: 22px;
    }

    [x-cloak] {
        display: none !important;
    }
</style>
