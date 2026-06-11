@extends('layouts.guest')

@section('content')
    <h1 class="text-2xl font-semibold mb-6 text-white">Reset password</h1>

    @if ($errors->any())
        <div class="mb-4 rounded border border-[#dc2626] bg-[#111] p-4 text-sm text-red-500">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}" />

        <label class="block text-sm font-medium text-white">
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-sm border border-[#222] bg-[#111] px-3 py-2 text-sm text-white focus:border-red-600 focus:outline-none" />
        </label>

        <label class="block text-sm font-medium text-white">
            New Password
            <input type="password" name="password" required class="mt-1 block w-full rounded-sm border border-[#222] bg-[#111] px-3 py-2 text-sm text-white focus:border-red-600 focus:outline-none" />
        </label>

        <label class="block text-sm font-medium text-white">
            Confirm Password
            <input type="password" name="password_confirmation" required class="mt-1 block w-full rounded-sm border border-[#222] bg-[#111] px-3 py-2 text-sm text-white focus:border-red-600 focus:outline-none" />
        </label>

        <button type="submit" class="inline-flex w-full justify-center rounded-sm bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-[#dc2626]">Reset password</button>
    </form>

    <p class="mt-6 text-sm theme-muted">Back to <a href="{{ route('login') }}" class="underline text-red-300 hover:text-white">Log in</a></p>
    <p class="mt-2 text-sm theme-muted">Back to <a href="{{ url('/') }}" class="underline text-red-300 hover:text-white">home</a></p>
@endsection
