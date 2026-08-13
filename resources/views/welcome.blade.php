@extends('layouts.welcome')

@section('content')
    <div class="flex justify-center mb-10">
        <span class="text-4xl font-bold text-white">Aimsoft Company Portal</span>
    </div>

    <h1 class="text-3xl font-bold text-white">Welcome To The Aimsoft Company Portal</h1>
    <p class="mt-2 text-blue-100">Use the links below to Log In or Register.</p>

    <div class="mt-6 flex gap-4">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700">Log in</a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="rounded-md border border-white px-4 py-2 text-white hover:bg-red-800">Register</a>
                @endif
            @endauth
        @endif
    </div>
@endsection