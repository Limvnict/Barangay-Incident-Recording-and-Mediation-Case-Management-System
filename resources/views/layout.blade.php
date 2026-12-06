<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Barangay Incident & Mediation System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FAF8F7] text-[#1E1719] antialiased selection:bg-[#762333] selection:text-white">
    <div class="min-h-screen flex flex-col md:flex-row">
        @auth
            <aside class="w-full md:w-64 bg-white border-b md:border-b-0 md:border-r border-stone-200 flex flex-col justify-between shrink-0">
                <div>
                    <div class="px-5 py-5 border-b border-stone-200 flex items-center gap-3">
                        <div class="w-10 h-10 border border-stone-200 bg-[#FAF8F7] p-1 flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/barangay-logo.png') }}"
                                 alt="Barangay Logo"
                                 class="w-full h-full object-contain"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <span class="hidden text-[10px] font-bold tracking-wider text-[#762333]">UGAC</span>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[9px] font-semibold tracking-[0.22em] text-[#852638] uppercase truncate">
                                Barangay Ugac Norte
                            </span>
                            <span class="block text-sm font-bold tracking-tight text-stone-900 truncate">
                                BIMS Portal
                            </span>
                        </div>
                    </div>

                    <div class="px-5 pt-5 pb-2">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-stone-400">
                            Navigation
                        </span>
                    </div>

                    <nav class="px-3 pb-5 flex flex-wrap md:flex-col gap-1">
                        @if(auth()->user()->isResident())
                            <a href="{{ route('resident.dashboard.index') }}"
                               class="group flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition {{ request()->routeIs('resident.dashboard.*') ? 'bg-[#FAF8F7] text-[#762333] font-bold border-r-2 border-[#762333]' : 'text-stone-600 font-medium hover:bg-stone-50 hover:text-stone-900' }}">
                                <span>Incident Monitor</span>
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('resident.dashboard.*') ? 'bg-[#762333]' : 'bg-transparent group-hover:bg-stone-300' }}"></span>
                            </a>

                            <a href="{{ route('resident.calendar') }}"
                               class="group flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition {{ request()->routeIs('resident.calendar') ? 'bg-[#FAF8F7] text-[#762333] font-bold border-r-2 border-[#762333]' : 'text-stone-600 font-medium hover:bg-stone-50 hover:text-stone-900' }}">
                                <span>Calendar</span>
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('resident.calendar') ? 'bg-[#762333]' : 'bg-transparent group-hover:bg-stone-300' }}"></span>
                            </a>

                            <a href="{{ route('resident.notices.index') }}"
                               class="group flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition {{ request()->routeIs('resident.notices.*') ? 'bg-[#FAF8F7] text-[#762333] font-bold border-r-2 border-[#762333]' : 'text-stone-600 font-medium hover:bg-stone-50 hover:text-stone-900' }}">
                                <span>Notices</span>
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('resident.notices.*') ? 'bg-[#762333]' : 'bg-transparent group-hover:bg-stone-300' }}"></span>
                            </a>

                            <a href="{{ route('resident.profile.edit') }}"
                               class="group flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition {{ request()->routeIs('resident.profile.*') ? 'bg-[#FAF8F7] text-[#762333] font-bold border-r-2 border-[#762333]' : 'text-stone-600 font-medium hover:bg-stone-50 hover:text-stone-900' }}">
                                <span>Profile</span>
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('resident.profile.*') ? 'bg-[#762333]' : 'bg-transparent group-hover:bg-stone-300' }}"></span>
                            </a>
                        @endif

                        @if(auth()->user()->isOfficial())
                            <a href="{{ route('official.dashboard') }}"
                               class="group flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition {{ request()->routeIs('official.dashboard') ? 'bg-[#FAF8F7] text-[#762333] font-bold border-r-2 border-[#762333]' : 'text-stone-600 font-medium hover:bg-stone-50 hover:text-stone-900' }}">
                                <span>Official Dashboard</span>
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('official.dashboard') ? 'bg-[#762333]' : 'bg-transparent group-hover:bg-stone-300' }}"></span>
                            </a>

                            <a href="{{ route('official.verifications.index') }}"
                               class="group flex items-center justify-between px-3 py-2.5 text-xs tracking-wide transition {{ request()->routeIs('official.verifications.*') ? 'bg-[#FAF8F7] text-[#762333] font-bold border-r-2 border-[#762333]' : 'text-stone-600 font-medium hover:bg-stone-50 hover:text-stone-900' }}">
                                <span>ID Verifications</span>
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('official.verifications.*') ? 'bg-[#762333]' : 'bg-transparent group-hover:bg-stone-300' }}"></span>
                            </a>
                        @endif
                    </nav>
                </div>

                <div class="p-4 border-t border-stone-200 bg-[#FAF8F7] space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-bold text-stone-900 truncate">{{ auth()->user()->name }}</p>
                        <span class="shrink-0 text-[9px] font-bold uppercase tracking-[0.14em] px-2 py-0.5 border {{ auth()->user()->isOfficial() ? 'bg-stone-200/80 text-stone-800 border-stone-300' : 'bg-white text-[#762333] border-[#762333]/25' }}">
                            {{ auth()->user()->role }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full border border-stone-300 bg-white hover:border-[#762333] hover:bg-[#762333] text-stone-700 hover:text-white text-[11px] font-bold uppercase tracking-[0.14em] px-3 py-2 transition">
                            Log Out
                        </button>
                    </form>
                </div>
            </aside>
        @endauth

        <main class="flex-1 @guest w-full @endguest">
            @yield('content')
        </main>
    </div>
</body>
</html>