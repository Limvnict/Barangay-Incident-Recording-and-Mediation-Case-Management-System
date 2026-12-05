@extends('layout')

@section('page-title', 'Barangay Ugac Norte | Incident & Mediation Portal')

@section('content')

<div class="min-h-screen bg-[#FAF8F7] text-[#1E1719] font-sans selection:bg-[#762333] selection:text-white">

    {{-- HEADER --}}
    <header class="bg-white border-b border-neutral-200 sticky top-0 z-50 backdrop-blur-md bg-white/95">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 h-20 flex items-center justify-between">

            {{-- Brand Anchor --}}
            <a href="#home" class="flex items-center gap-3.5 group">
                <div class="w-11 h-11 border border-[#762333]/20 bg-stone-50 p-1 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/barangay-logo.png') }}"
                         alt="Barangay Logo"
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden text-[10px] font-bold text-[#762333]">UGAC</span>
                </div>

                <div>
                    <h2 class="font-bold text-sm tracking-wide text-neutral-900 group-hover:text-[#762333] transition">
                        BARANGAY UGAC NORTE
                    </h2>
                    <p class="text-[10px] text-neutral-500 uppercase tracking-widest font-medium">
                        Incident & Mediation Portal
                    </p>
                </div>
            </a>

            {{-- Navigation Links --}}
            <nav class="flex items-center gap-6 text-xs uppercase tracking-[0.14em]">
                <a href="#home" class="hidden sm:block text-neutral-600 hover:text-[#762333] font-medium transition">Home</a>
                <a href="#about" class="hidden sm:block text-neutral-600 hover:text-[#762333] font-medium transition">About</a>
                <a href="#services" class="hidden sm:block text-neutral-600 hover:text-[#762333] font-medium transition">Services</a>

                <a href="{{ route('login') }}"
                   class="font-semibold text-[#762333] hover:text-[#551724] transition">
                    Sign In
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="bg-[#762333] text-white px-5 py-2.5 font-semibold hover:bg-[#551724] transition">
                        Register
                    </a>
                @endif
            </nav>

        </div>
    </header>


    {{-- HERO SECTION --}}
    <section id="home" class="relative min-h-[640px] flex items-center overflow-hidden">

        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat"
             style="background-image: url('{{ asset('images/barangay-hall.jpg') }}');">
        </div>

        {{-- Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-r from-[#2B0E17]/95 via-[#35121E]/90 to-[#2B0E17]/80"></div>

        <div class="relative z-10 max-w-7xl mx-auto w-full px-6 sm:px-10 py-24">

            <div class="max-w-3xl space-y-6">

                <p class="text-[#DDA4AF] text-xs uppercase tracking-[0.3em] font-semibold">
                    Republic of the Philippines • City Jurisdiction
                </p>

                <div class="w-16 h-1 bg-[#B34A60]"></div>

                <h1 class="text-5xl sm:text-6xl lg:text-7xl text-white font-light leading-[1.08] tracking-tight">
                    Building a
                    <span class="font-bold text-[#D995A3]">Safer</span>
                    and Peaceful Community.
                </h1>

                <p class="text-neutral-200 leading-relaxed max-w-xl text-sm sm:text-base border-l-2 border-[#D995A3]/40 pl-4">
                    A digital platform of Barangay Ugac Norte for incident reporting,
                    complaint management, and organized community mediation.
                </p>

                <div class="pt-4 flex flex-col sm:flex-row gap-4">

                    <a href="{{ route('login') }}"
                       class="bg-[#852638] hover:bg-[#631a29] text-white px-8 py-4 text-center text-xs uppercase tracking-[0.16em] font-semibold transition">
                        Sign In to Portal →
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="border border-white/40 text-white hover:bg-white hover:text-[#762333] px-8 py-4 text-center text-xs uppercase tracking-[0.16em] font-semibold transition">
                            Create Resident Account
                        </a>
                    @endif

                </div>

            </div>

        </div>
    </section>


    {{-- ABOUT SECTION --}}
    <section id="about" class="py-24 px-6 sm:px-10">

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">

            <div class="space-y-6">
                <p class="text-[#852638] text-xs font-bold tracking-[0.25em] uppercase">
                    About the System
                </p>

                <h2 class="text-4xl sm:text-5xl font-bold leading-tight text-neutral-900">
                    Better Records.
                    <span class="text-[#852638]">Better Service.</span>
                </h2>

                <div class="w-16 h-1 bg-[#852638]"></div>

                <p class="text-neutral-600 leading-relaxed text-sm sm:text-base">
                    The Web-Based Barangay Incident Recording and Mediation
                    Case Management System provides residents with an online
                    platform to submit complaints and monitor incident reports.
                </p>

                <p class="text-neutral-600 leading-relaxed text-sm sm:text-base">
                    It also helps barangay officials manage incident records,
                    mediation schedules, notices, and case outcomes through
                    a centralized system.
                </p>
            </div>

            <div>
                <div class="border border-neutral-200 p-2 bg-white shadow-xl shadow-stone-200/50">
                    <img src="{{ asset('images/barangay-hall.jpg') }}"
                         alt="Barangay Hall"
                         class="w-full h-[360px] object-cover"
                         onerror="this.src='https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=800&q=80';">
                </div>
            </div>

        </div>

    </section>


    {{-- SERVICES SECTION --}}
    <section id="services" class="bg-[#F2ECEB] py-24 px-6 sm:px-10 border-y border-neutral-200">

        <div class="max-w-7xl mx-auto">

            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">

                <p class="text-[#852638] text-xs font-bold tracking-[0.25em] uppercase">
                    Our Services
                </p>

                <h2 class="text-4xl font-bold text-neutral-950">
                    What You Can Do
                </h2>

                <p class="text-neutral-600 text-sm">
                    Access essential barangay services through our online portal.
                </p>

            </div>

            <div class="grid md:grid-cols-3 gap-8">

                {{-- Service 1 --}}
                <div class="bg-white p-9 border border-neutral-200 hover:border-[#852638] transition duration-200 group flex flex-col justify-between">
                    <div>
                        <div class="text-[#852638] font-mono text-3xl font-bold mb-6">01</div>

                        <h3 class="text-xl font-bold text-neutral-900 mb-3 group-hover:text-[#852638] transition">
                            Incident Reporting
                        </h3>

                        <p class="text-neutral-600 text-sm leading-relaxed">
                            Submit complaints and provide incident details for barangay officials to review.
                        </p>
                    </div>

                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 mt-8 text-[#852638] text-xs uppercase tracking-wider font-bold group-hover:translate-x-1 transition-transform">
                        Get Started →
                    </a>
                </div>

                {{-- Service 2 --}}
                <div class="bg-white p-9 border border-neutral-200 hover:border-[#852638] transition duration-200 group flex flex-col justify-between">
                    <div>
                        <div class="text-[#852638] font-mono text-3xl font-bold mb-6">02</div>

                        <h3 class="text-xl font-bold text-neutral-900 mb-3 group-hover:text-[#852638] transition">
                            Complaint Monitoring
                        </h3>

                        <p class="text-neutral-600 text-sm leading-relaxed">
                            Monitor the status and updates of your submitted complaints through your account.
                        </p>
                    </div>

                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 mt-8 text-[#852638] text-xs uppercase tracking-wider font-bold group-hover:translate-x-1 transition-transform">
                        View Account →
                    </a>
                </div>

                {{-- Service 3 --}}
                <div class="bg-white p-9 border border-neutral-200 hover:border-[#852638] transition duration-200 group flex flex-col justify-between">
                    <div>
                        <div class="text-[#852638] font-mono text-3xl font-bold mb-6">03</div>

                        <h3 class="text-xl font-bold text-neutral-900 mb-3 group-hover:text-[#852638] transition">
                            Mediation Management
                        </h3>

                        <p class="text-neutral-600 text-sm leading-relaxed">
                            View mediation schedules, hearing notifications, and case updates.
                        </p>
                    </div>

                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 mt-8 text-[#852638] text-xs uppercase tracking-wider font-bold group-hover:translate-x-1 transition-transform">
                        View Schedule →
                    </a>
                </div>

            </div>

        </div>

    </section>


    {{-- HOW IT WORKS --}}
    <section class="bg-white py-24 px-6 sm:px-10 border-b border-neutral-200">

        <div class="max-w-7xl mx-auto">

            <div class="text-center mb-16 space-y-2">
                <p class="text-[#852638] text-xs font-bold tracking-[0.25em] uppercase">
                    Simple Process
                </p>

                <h2 class="text-4xl font-bold text-neutral-950">
                    How It Works
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-12 text-center">

                <div class="p-6">
                    <p class="text-5xl font-mono font-bold text-[#852638] mb-4">01</p>
                    <h3 class="font-bold text-lg text-neutral-900 mb-2">Register Account</h3>
                    <p class="text-neutral-600 text-sm leading-relaxed">
                        Create a resident or non-resident account and provide the required information.
                    </p>
                </div>

                <div class="p-6 border-y md:border-y-0 md:border-x border-neutral-200">
                    <p class="text-5xl font-mono font-bold text-[#852638] mb-4">02</p>
                    <h3 class="font-bold text-lg text-neutral-900 mb-2">Submit a Report</h3>
                    <p class="text-neutral-600 text-sm leading-relaxed">
                        Complete the incident reporting form and submit your complaint details.
                    </p>
                </div>

                <div class="p-6">
                    <p class="text-5xl font-mono font-bold text-[#852638] mb-4">03</p>
                    <h3 class="font-bold text-lg text-neutral-900 mb-2">Monitor Updates</h3>
                    <p class="text-neutral-600 text-sm leading-relaxed">
                        Check complaint status, mediation notices, and official case developments.
                    </p>
                </div>

            </div>

        </div>

    </section>


    {{-- CALL TO ACTION --}}
    <section class="bg-[#35121E] py-20 px-6 sm:px-10">

        <div class="max-w-4xl mx-auto text-center space-y-6">

            <p class="text-[#D995A3] text-xs font-bold tracking-[0.3em] uppercase">
                Barangay Ugac Norte
            </p>

            <h2 class="text-4xl sm:text-5xl font-bold text-white tracking-tight">
                Let Your Concerns Be Heard.
            </h2>

            <p class="text-neutral-300 leading-relaxed max-w-xl mx-auto text-sm sm:text-base">
                Be part of a more organized, responsive, and peaceful community.
            </p>

            <div class="pt-2">
                <a href="{{ route('register') }}"
                   class="inline-block bg-white text-[#762333] hover:bg-neutral-100 px-9 py-4 font-bold text-xs uppercase tracking-[0.18em] transition">
                    Register Account →
                </a>
            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="bg-[#1A1214] text-white py-12 px-6 sm:px-10">

        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between gap-10">

            <div class="space-y-3">
                <h3 class="font-bold text-base tracking-wide">
                    BARANGAY UGAC NORTE
                </h3>

                <p class="text-neutral-400 text-xs max-w-md leading-relaxed">
                    Web-Based Barangay Incident Recording and
                    Mediation Case Management System.
                </p>
            </div>

            <div>
                <h4 class="font-bold text-xs uppercase tracking-widest mb-4 text-neutral-300">Quick Access</h4>

                <div class="flex flex-col gap-2.5 text-xs text-neutral-400">
                    <a href="#home" class="hover:text-white transition">Home Page</a>
                    <a href="#about" class="hover:text-white transition">About System</a>
                    <a href="#services" class="hover:text-white transition">Barangay Services</a>
                    <a href="{{ route('login') }}" class="hover:text-white transition">Sign In</a>
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto border-t border-white/10 mt-10 pt-6 text-center">
            <p class="text-neutral-500 text-[11px] uppercase tracking-wider">
                © {{ date('Y') }} Barangay Ugac Norte. All Rights Reserved.
            </p>
        </div>

    </footer>

</div>

@endsection