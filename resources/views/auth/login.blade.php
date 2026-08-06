@extends('layouts.guest')

@section('content')
    <h1 class="text-10xl font-semibold mb-10 text-gray-900 text-center">Log in</h1>

    @if ($errors->any())
        <div class="mb-4 rounded border border-[#dc2626] bg-[#111] p-4 text-sm text-red-500">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4 mx-auto w-full max-w-sm">
        @csrf

        <label class="block text-sm font-medium text-gray-700">
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none" />
        </label>

        <label class="block text-sm font-medium text-gray-700">
            Password
            <input type="password" name="password" required class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none" />
        </label>

        <div class="flex items-center justify-between gap-4 text-sm">
            <label class="flex items-center gap-2 text-gray-700">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border border-gray-300 bg-white text-gray-900 focus:ring-red-600" />
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="underline text-red-600 hover:text-red-800">Forgot password?</a>
        </div>

        <button type="submit" class="inline-flex w-full justify-center rounded-sm bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-[#dc2626]">Log in</button>
    </form>

    <p class="mt-6 text-sm theme-muted">Don’t have an account? <a href="{{ route('register') }}" class="underline text-red-600 hover:text-red-800">Register</a></p>
    <p class="mt-2 text-sm theme-muted">Back to <a href="{{ url('/') }}" class="underline text-red-600 hover:text-red-800">home</a></p>
@endsection
