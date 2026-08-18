@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    @php
        $logo = null;
        if (file_exists(public_path('images/aimsoft-Copy.jpg'))) {
            $logo = asset('images/aimsoft-Copy.jpg');
        } elseif (file_exists(public_path('images/Aimsoft - Copy.jpg'))) {
            $logo = asset('images/Aimsoft - Copy.jpg');
        }
    @endphp

    @if($logo)
        <div class="mb-6 flex justify-start">
            <img src="{{ $logo }}" alt="Aimsoft Logo" class="h-20 rounded-lg object-contain bg-white p-1 shadow-md">
        </div>
    @endif

    <div class="rounded-xl theme-card shadow-lg p-6 mb-6 border-l-8 border-red-600">
        <h1 class="text-3xl font-bold text-white">Dashboard</h1>
        <p class="mt-2 theme-muted">Welcome back, {{ auth()->user()->name ?? auth()->user()->email }}.</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-xl theme-card border border-[#222] p-6">
            <h2 class="text-xl font-semibold text-white">Account Info</h2>
            <div class="mt-4 space-y-3 text-sm text-white/80">
                <p><span class="font-semibold text-white">Name:</span> {{ auth()->user()->name ?? 'Unknown' }}</p>
                <p><span class="font-semibold text-white">Email:</span> {{ auth()->user()->email }}</p>
                <p><span class="font-semibold text-white">Role:</span> {{ auth()->user()->role ?? 'Not assigned' }}</p>
            </div>
        </div>

        <div class="rounded-xl theme-card border border-[#222] p-6">
            <h2 class="text-xl font-semibold text-white">Quick Actions</h2>
            <div class="mt-4 space-y-4">
                <a href="{{ route('tasks.my_tasks') }}" class="block rounded-lg bg-red-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-red-700">View My Tasks</a>
                <a href="{{ route('leaves.index') }}" class="block rounded-lg bg-gray-900 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/10">View Leave Requests</a>
            </div>
        </div>
    </div>

    <div class="rounded-xl theme-card border border-[#222] p-6 mt-6">
        <h2 class="text-xl font-semibold text-white">Role Details</h2>
        <p class="mt-4 text-sm theme-muted">
            @if(auth()->user()->role === 'manager')
                You have manager access. Use the sidebar links to manage tasks and review leave requests.
            @elseif(auth()->user()->role === 'employee')
                You have employee access. Submit leave requests and update your task status from the links above.
            @else
                Your account currently does not have a role assigned. Please contact your administrator if you believe this is incorrect.
            @endif
        </p>
    </div>
</div>
@endsection
