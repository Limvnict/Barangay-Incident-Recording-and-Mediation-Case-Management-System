@extends('layout')

@section('page-title', 'Barangay Incident & Mediation System')

@section('content')
    <div
        class="min-h-screen w-full bg-white text-neutral-900 flex flex-col justify-between selection:bg-red-900 selection:text-white">

        {{-- Top Index Strip with Logo --}}
        <header class="w-full border-b border-neutral-200 bg-white/95 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-9 h-9 shrink-0 border border-red-900/20 bg-neutral-50 p-1 flex items-center justify-center">
                        <img src="{{ asset('images/barangay-logo.png') }}" alt="Barangay Seal"
                            class="w-full h-full object-contain"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <span class="hidden w-full h-full items-center justify-center text-[10px] font-bold text-red-900">
                            BIMS
                        </span>
                    </div>

                    <div
                        class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-[11px] uppercase tracking-[0.16em] text-neutral-500">
                        <span class="font-semibold text-neutral-800">Barangay Incident & Mediation System</span>
                    </div>
                </div>

                <nav class="flex items-center gap-6 shrink-0 text-xs uppercase tracking-[0.14em]">
                    <a href="{{ route('login') }}" class="font-semibold text-red-900 hover:text-red-950 transition">
                        Sign In
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 border border-neutral-300 hover:border-red-900 text-neutral-800 hover:text-red-900 font-medium transition">
                            Register
                        </a>
                    @endif
                </nav>
            </div>
        </header>

        {{-- Main Editorial Layout --}}
        <main class="max-w-7xl w-full mx-auto px-6 sm:px-10 py-14 sm:py-24 flex-1 flex items-center">
            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-10 items-start">

                {{-- Left Primary Editorial Column --}}
                <div class="lg:col-span-7 space-y-8">
                    <div
                        class="inline-flex items-center gap-2.5 text-[11px] uppercase tracking-[0.2em] text-red-900 font-semibold">
                    </div>
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-light tracking-tight text-neutral-950 leading-[1.03]">
                        Structured <span class="font-semibold text-red-900">incident</span><br>
                        records & <span class="font-semibold text-neutral-950">mediation.</span>
                    </h1>

                    <p
                        class="text-sm sm:text-base text-neutral-600 max-w-xl leading-relaxed border-l-2 border-red-900 pl-5">
                        A focused digital workspace for logging community incidents, tracking scheduled mediation sessions,
                        and sharing verified barangay notices.
                    </p>

                    <div class="pt-3 flex flex-wrap items-center gap-6">
                        <a href="{{ route('login') }}"
                            class="px-8 py-4 bg-red-900 hover:bg-red-950 text-white text-xs uppercase tracking-[0.18em] font-semibold transition">
                            Sign In to Portal →
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="text-xs uppercase tracking-[0.18em] font-semibold text-neutral-700 hover:text-red-900 border-b border-neutral-300 hover:border-red-900 pb-1.5 transition">
                                Create Resident Account
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Right Numbered Index Column --}}
                <div class="lg:col-span-5 lg:border-l lg:border-neutral-200 lg:pl-12">
                    <div
                        class="flex items-center justify-between pb-3 text-[11px] uppercase tracking-[0.18em] text-neutral-400">
                        <span>Core Modules</span>
                        <span class="text-red-900 font-semibold">01 — 03</span>
                    </div>

                    <div class="divide-y divide-neutral-200 border-t border-b border-neutral-200">
                        <div class="py-6 flex items-start justify-between gap-6 group">
                            <span class="text-xs font-mono font-semibold text-red-900 pt-0.5">01</span>
                            <div class="flex-1">
                                <h2 class="text-sm font-semibold text-neutral-900 group-hover:text-red-900 transition">
                                    Incident Reporting
                                </h2>
                                <p class="text-xs text-neutral-500 mt-1.5 leading-relaxed">
                                    Submit clear incident accounts, involved parties, and case details for official review.
                                </p>
                            </div>
                        </div>

                        <div class="py-6 flex items-start justify-between gap-6 group">
                            <span class="text-xs font-mono font-semibold text-red-900 pt-0.5">02</span>
                            <div class="flex-1">
                                <h2 class="text-sm font-semibold text-neutral-900 group-hover:text-red-900 transition">
                                    Mediation & Hearings
                                </h2>
                                <p class="text-xs text-neutral-500 mt-1.5 leading-relaxed">
                                    Track hearing schedules, conference updates, and settlement milestones.
                                </p>
                            </div>
                        </div>

                        <div class="py-6 flex items-start justify-between gap-6 group">
                            <span class="text-xs font-mono font-semibold text-red-900 pt-0.5">03</span>
                            <div class="flex-1">
                                <h2 class="text-sm font-semibold text-neutral-900 group-hover:text-red-900 transition">
                                    Community Advisories
                                </h2>
                                <p class="text-xs text-neutral-500 mt-1.5 leading-relaxed">
                                    Access official announcements, public reminders, and barangay updates.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        {{-- Clean Footer --}}
        <footer class="w-full border-t border-neutral-200 bg-white">
            <div
                class="max-w-7xl mx-auto px-6 sm:px-10 py-5 flex flex-col sm:flex-row items-center justify-between text-[11px] uppercase tracking-[0.16em] text-neutral-400 gap-2">
                <span>Barangay Incident & Mediation System</span>
                <span>© {{ date('Y') }}</span>
            </div>
        </footer>

    </div>
@endsection