@extends('layouts.guest')

@section('content')
    <div class="flex justify-center mb-10">
        <span class="text-20xl font-bold text-red">LARAVEL</span>
    </div>

    <h1 class="text-3xl font-bold text-black">Welcome To The Aimsoft Company Portal</h1>
    <p class="mt-2 theme-muted">Use the links below to Log In or Register.</p>

    <div class="mt-6 flex gap-4">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-[#dc2626]">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-[#dc2626]">Log in</a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="rounded-md border border-[#222] px-4 py-2 text-white hover:bg-[#111]">Register</a>
                @endif
            @endauth
        @endif
    </div>
@endsection