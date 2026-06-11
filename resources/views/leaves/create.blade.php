@extends('layouts.app')

@section('content')
    <div class="max-w-xl bg-white p-6 rounded shadow">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-red-600 mb-4">Request Leave</h1>

            @if ($errors->any())
                <div class="mb-4 rounded border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('leaves.store') }}" class="space-y-4">
                @csrf

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Start Date</span>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" class="w-full border rounded p-2 mb-4" required />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">End Date</span>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full border rounded p-2 mb-4" required />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Reason</span>
                    <textarea name="reason" class="w-full border rounded p-2 mb-4" rows="4">{{ old('reason') }}</textarea>
                </label>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Submit Leave Request</button>
                    <a href="{{ route('leaves.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-100">My Leave Requests</a>
                </div>
            </form>
        </div>
    </div>
@endsection
