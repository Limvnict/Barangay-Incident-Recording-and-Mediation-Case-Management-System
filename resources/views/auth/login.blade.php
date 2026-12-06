@extends('layout')

@section('page-title', 'Sign In')

@section('content')
<div class="min-h-screen w-full bg-white text-neutral-900 flex flex-col justify-between selection:bg-red-900 selection:text-white font-sans">

    {{-- Top Strip with Navigation --}}
    <header class="w-full border-b border-neutral-200 bg-white/95 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0 group">
                <div class="w-9 h-9 shrink-0 border bg-neutral-50 p-1 flex items-center justify-center">
                    <img src="{{ asset('image/Barangay Ugac Norte Mediation Emblem.png') }}"
                         alt="Barangay Seal"
                         class="w-full h-full object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="hidden w-full h-full items-center justify-center text-[10px] font-bold text-red-900">
                        BIMS
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-[11px] uppercase tracking-[0.16em] text-neutral-500">
                    <span class="font-semibold text-neutral-800">Republic of the Philippines</span>
                    <span class="hidden sm:inline text-red-900/50">/</span>
                    <span class="hidden sm:inline text-red-900 font-medium">E-Blotter Authentication</span>
                </div>
            </a>

            <a href="{{ url('/') }}" class="text-xs uppercase tracking-[0.14em] font-semibold text-neutral-500 hover:text-red-900 transition">
                ← Back to Portal
            </a>
        </div>
    </header>

    {{-- Main Auth Section --}}
    <main class="max-w-7xl w-full mx-auto px-6 sm:px-10 py-12 sm:py-20 flex-1 flex items-center justify-center">
        <div class="w-full max-w-md">

            <div class="mb-8 text-center space-y-2">
                <p class="text-[11px] uppercase tracking-[0.2em] font-semibold text-red-900">Account Access</p>
                <h1 class="text-3xl font-light text-neutral-950 tracking-tight">
                    Sign in to <span class="font-semibold text-red-900">E-Blotter</span>
                </h1>
                <p class="text-xs text-neutral-500">Enter your credentials to access your dashboard</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 border-l-2 border-red-900 bg-neutral-50 text-neutral-800 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] uppercase tracking-[0.16em] font-semibold text-neutral-700 mb-2">
                        Email Address
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="name@example.com"
                           class="w-full px-4 py-3 rounded-none border border-neutral-300 text-neutral-900 placeholder-neutral-400 text-sm focus:outline-none focus:border-red-900 transition">
                </div>

                <div>
                    <label for="password" class="block text-[11px] uppercase tracking-[0.16em] font-semibold text-neutral-700 mb-2">
                        Password
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-none border border-neutral-300 text-neutral-900 placeholder-neutral-400 text-sm focus:outline-none focus:border-red-900 transition">
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-neutral-600">
                        <input type="checkbox"
                               name="remember"
                               value="1"
                               @checked(old('remember'))
                               class="rounded-none border-neutral-300 text-red-900 focus:ring-0">
                        <span>Remember credentials</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-red-900 hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit"
                        class="w-full py-4 bg-red-900 hover:bg-red-950 text-white text-xs uppercase tracking-[0.18em] font-semibold transition mt-2">
                    Sign In →
                </button>
            </form>

            <div class="border-t border-neutral-200 mt-8 pt-6 text-center text-xs text-neutral-500">
                Need to file an incident or register?
                <a href="{{ route('register') }}" class="text-red-900 font-semibold hover:underline ml-1">
                    Register Account
                </a>
            </div>

        </div>
    </main>

    {{-- Footer --}}
    <footer class="w-full border-t border-neutral-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 py-5 flex flex-col sm:flex-row items-center justify-between text-[11px] uppercase tracking-[0.16em] text-neutral-400 gap-2">
            <span>Barangay Incident & Mediation System</span>
            <span>© {{ date('Y') }}</span>
        </div>
    </footer>

</div>
@endsection