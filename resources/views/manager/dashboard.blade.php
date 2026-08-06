@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">

    @php
        $logo = null;

        if (file_exists(public_path('images/aimsoft-Copy.jpg'))) {
            $logo = asset('images/aimsoft-Copy.jpg');
        } elseif (file_exists(public_path('images/Aimsoft - Copy.jpg'))) {
            $logo = asset('images/Aimsoft - Copy.jpg');
        }
    @endphp

    @if(session('show_logo') && $logo)
        <div class="mb-6">
            <img src="{{ $logo }}" alt="Aimsoft Logo"
                 class="h-24 object-contain">
        </div>
    @endif

    <div class="mb-8">
        <h1 class="text-4xl font-bold text-white">
            Manager Dashboard
        </h1>

        <p class="theme-muted mt-2">
            Welcome back, {{ Auth::user()->name }}
        </p>
    </div>

    @if(session('status'))
        <div class="mb-6 rounded-lg border border-red-600 bg-[#061c36] p-4 text-white">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Task Management -->
        <div class="rounded-lg theme-card shadow-md p-6 border-l-4 border-red-600">

            <h2 class="text-xl font-semibold mb-2 text-white">
                Task Management
            </h2>

            <p class="theme-muted mb-4">
                View all employee tasks.
            </p>

            <a href="{{ route('tasks.index') }}"
               class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                View Tasks
            </a>

        </div>

        <!-- Assign Tasks -->
        <div class="rounded-lg theme-card shadow-md p-6 border-l-4 border-red-600">

            <h2 class="text-xl font-semibold mb-2 text-white">
                Assign Tasks
            </h2>

            <p class="theme-muted mb-4">
                Create and assign new tasks.
            </p>

            <a href="{{ route('tasks.create') }}"
               class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Assign Task
            </a>

        </div>

        <!-- Leave Management -->
        <div class="rounded-lg theme-card shadow-md p-6 border-l-4 border-red-600">

            <h2 class="text-xl font-semibold mb-2 text-white">
                Leave Management
            </h2>

            <p class="theme-muted mb-4">
                Review and approve employee leave requests.
            </p>

            <a href="/manager/leaves"
               class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Manage Leaves
            </a>

        </div>

    </div>

</div>
@endsection
