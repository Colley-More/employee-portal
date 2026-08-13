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
    <body class="min-h-screen flex items-center justify-center p-6" style="background-color: #051627;">
        <div class="w-full max-w-md rounded-lg p-8 shadow" style="background-color: #0b1f3a; border: 1px solid #173559;">
            @if(isset($logo) && $logo)
                <div class="flex justify-center mb-6">
                    <img src="{{ $logo }}" alt="Logo" class="h-20" />
                </div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
