<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - {{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen theme-bg text-white flex items-start justify-center pt-8 pb-8 px-6">
        <div class="w-full max-w-3xl rounded-lg theme-card p-4 shadow">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/Aimsoft - Copy.jpg') }}" alt="Aimsoft Logo" class="h-20 w-auto rounded-sm border border-[#222] bg-[#111]" />
                    <div>
                        <h1 class="text-3xl font-semibold text-white">Dashboard</h1>
                        <p class="text-sm theme-muted">Welcome back, {{ auth()->user()->name ?? auth()->user()->email }}.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-sm bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-[#dc2626]">Log out</button>
                </form>
            </div>
            <div class="rounded-sm border border-[#222] bg-[#111] p-6 text-sm text-white">
                <p>This is your dashboard.</p>
                <p class="mt-4 text-sm theme-muted">Role: <strong>{{ auth()->user()->role ?? 'not set' }}</strong></p>
            </div>
        </div>
    </body>
</html>
