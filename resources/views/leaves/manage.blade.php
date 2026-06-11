@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto p-6 space-y-6">
        <div class="rounded-lg theme-card p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-white">Manage Leave Requests</h1>
                    <p class="text-sm theme-muted">Review and follow up on leave requests from employees.</p>
                </div>
                <a href="{{ route('manager.dashboard') }}" class="rounded-md border border-[#222] bg-[#111] px-4 py-2 text-white hover:bg-red-600">Back to Dashboard</a>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-[#222] bg-[#111] p-4 text-sm text-white">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-lg theme-card p-6 shadow-sm">
            @if($leaves->isEmpty())
                <p class="theme-muted">No leave requests found.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full theme-card rounded shadow overflow-hidden theme-table">
                        <thead>
                            <tr>
                                <th class="p-3">Employee</th>
                                <th class="p-3">Start Date</th>
                                <th class="p-3">End Date</th>
                                <th class="p-3">Reason</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-b">
                            @foreach($leaves as $leave)
                                <tr class="hover:bg-[#111]">
                                    <td class="p-3">{{ $leave->user?->name ?? 'Unknown' }}</td>
                                    <td class="p-3">{{ $leave->start_date }}</td>
                                    <td class="p-3">{{ $leave->end_date }}</td>
                                    <td class="p-3">{{ $leave->reason }}</td>
                                    <td class="p-3">{{ ucfirst($leave->status) }}</td>
                                    <td class="p-3 flex gap-2">
                                        @if($leave->status === 'pending')
                                            <div class="flex flex-wrap gap-2">
                                                <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="bg-[#16a34a] text-white px-3 py-1 rounded hover:bg-[#15803d]">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('leaves.reject', $leave) }}" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-[#dc2626]">Reject</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="theme-muted">No actions</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
