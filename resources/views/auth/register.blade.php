@extends('layouts.guest')

@section('content')
    <h1 class="text-2xl font-semibold mb-6 text-gray-900 text-center">Create an account</h1>

    @if ($errors->any())
        <div class="mb-4 rounded border border-[#dc2626] bg-[#111] p-4 text-sm text-red-500">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}" class="space-y-4 mx-auto w-full max-w-sm">
        @csrf

        <label class="block text-sm font-medium text-gray-700">
            Name
            <input type="text" name="name" value="{{ old('name') }}" required autofocus class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none" />
        </label>

        <label class="block text-sm font-medium text-gray-700">
            Email
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none" />
        </label>

        <label class="block text-sm font-medium text-gray-700">
            Password
            <input type="password" name="password" required class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none" />
        </label>

        <label class="block text-sm font-medium text-gray-700">
            Role
            <select name="role" required class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none">
                <option value="employee" {{ old('role') === 'employee' ? 'selected' : '' }}>Employee</option>
                <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
            </select>
        </label>

        <label class="block text-sm font-medium text-gray-700">
            Confirm Password
            <input type="password" name="password_confirmation" required class="mt-1 block w-full rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-red-600 focus:outline-none" />
        </label>

        <button type="submit" class="inline-flex w-full justify-center rounded-sm bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-[#dc2626]">Register</button>
    </form>

    <p class="mt-6 text-sm theme-muted">Already registered? <a href="{{ route('login') }}" class="underline text-red-600 hover:text-red-800">Log in</a></p>
    <p class="mt-2 text-sm theme-muted">Back to <a href="{{ url('/') }}" class="underline text-red-600 hover:text-red-800">home</a></p>
@endsection
