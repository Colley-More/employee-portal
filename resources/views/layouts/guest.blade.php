<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Employee Portal') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    </head>
    @php $isAuth = request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('password.request') || request()->routeIs('password.reset'); @endphp
    <body class="min-h-screen {{ $isAuth ? 'bg-gray-50 text-gray-900' : 'theme-bg text-white' }} flex items-center justify-center p-6">
        <div class="w-full max-w-md rounded-lg p-8 shadow" @if($isAuth) style="background-color:#0f0b0b;border:1px solid #e5e7eb;" @else class="theme-card p-8" @endif>
            @if(isset($logo) && $logo)
                <div class="flex justify-center mb-6">
                    <img src="{{ $logo }}" alt="Logo" class="h-20" />
                </div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
