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
    <body class="min-h-screen" style="background-color: #ffffff;">
        <div class="min-h-screen flex">
            @include('partials.sidebar')
            <div class="flex-1 flex flex-col">
                @include('partials.navbar')

                <main class="flex-1 px-6 py-6">
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
