<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Barangay Incident & Mediation System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen flex">
        @auth
            {{-- Ilagay dito ang existing sidebar/nav mo para sa logged-in users --}}
        @endauth

        <main class="flex-1 @guest w-full @endguest">
            @yield('content')
        </main>
    </div>
</body>
</html>