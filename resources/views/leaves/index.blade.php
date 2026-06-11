@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">My Leave Requests</h1>
                    <p class="text-sm text-slate-600">View the status of your submitted leave requests.</p>
                </div>
                <a href="{{ route('leaves.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500">Request New Leave</a>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-lg bg-white p-6 shadow-sm">
            @if($leaves->isEmpty())
                <p class="text-slate-600">You have no leave requests yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Start Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">End Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reason</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach($leaves as $leave)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $leave->start_date }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $leave->end_date }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $leave->reason }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ ucfirst($leave->status) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
