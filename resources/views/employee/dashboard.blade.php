@extends('layouts.app')

@section('content')
<div class="min-h-screen text-white p-6">

    <div class="max-w-6xl mx-auto">

        {{-- Logo --}}
        @php
            $logo = null;
            if (file_exists(public_path('images/aimsoft-Copy.jpg'))) {
                $logo = asset('images/aimsoft-Copy.jpg');
            } elseif (file_exists(public_path('images/Aimsoft - Copy.jpg'))) {
                $logo = asset('images/Aimsoft - Copy.jpg');
            }
        @endphp

        @if(session('show_logo') && $logo)
            <div class="flex justify-center mb-6">
                <img src="{{ $logo }}" alt="Logo" class="h-24">
            </div>
        @endif

        {{-- Header --}}
        <div class="rounded-xl theme-card shadow-lg p-6 mb-6 border-l-8 border-red-600">
            <h1 class="text-3xl font-bold text-white">Employee Dashboard</h1>

            <p class="mt-2 theme-muted">
                Welcome back,
                <span class="font-semibold text-white">
                    {{ Auth::user()->name }}
                </span>
            </p>

            <p class="text-sm theme-muted">
                Employee Portal
            </p>
        </div>

        {{-- Status Message --}}
        @if(session('status'))
            <div class="rounded-lg theme-card border border-red-600 bg-[#061c36] text-white p-4 mb-6">
                {{ session('status') }}
            </div>
        @endif

        {{-- Dashboard Cards --}}
        <div class="grid md:grid-cols-3 gap-6">

            {{-- My Tasks --}}
            <div class="rounded-xl theme-card p-6 shadow-lg border border-[#173559]">
                <h2 class="text-xl font-bold mb-3 text-red-600">My Tasks</h2>

                <p class="theme-muted mb-4">View assigned tasks and update progress.</p>

                <a href="{{ route('tasks.my_tasks') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">View Tasks</a>
            </div>

            {{-- Request Leave --}}
            <div class="rounded-xl theme-card p-6 shadow-lg border border-[#173559]">
                <h2 class="text-xl font-bold mb-3 text-red-600">Request Leave</h2>

                <p class="theme-muted mb-4">Submit a new leave application.</p>

                <a href="{{ route('leaves.create') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Apply Leave</a>
            </div>

            {{-- Leave History --}}
            <div class="rounded-xl theme-card p-6 shadow-lg border border-[#173559]">
                <h2 class="text-xl font-bold mb-3 text-red-600">My Leave Requests</h2>

                <p class="theme-muted mb-4">Track approved, rejected and pending requests.</p>

                <a href="{{ route('leaves.index') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">View Requests</a>
            </div>

        </div>

    </div>

</div>
@endsection
