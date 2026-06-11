@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="rounded-lg theme-card p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-white">My Tasks</h1>
            <p class="text-sm theme-muted">View and update the status of tasks assigned to you.</p>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-[#222] bg-[#111] p-4 text-sm text-white">{{ session('success') }}</div>
        @endif

        <div class="grid gap-4">
            @forelse($tasks as $task)
                <div class="rounded-lg theme-card p-5 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-white">{{ $task->title }}</h2>
                            <p class="text-sm theme-muted">Assigned by: {{ $task->assigner?->name ?? 'Unknown' }}</p>
                        </div>
                        <span class="rounded-full bg-[#111] border border-[#222] px-3 py-1 text-xs uppercase tracking-wide text-white">{{ str_replace('_', ' ', $task->status) }}</span>
                    </div>
                    <p class="mt-4 text-white">{{ $task->description }}</p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-[#222] bg-[#111] p-4">
                            <p class="text-sm theme-muted">Priority</p>
                            <p class="text-base font-semibold text-white">{{ ucfirst($task->priority) }}</p>
                        </div>
                        <div class="rounded-lg border border-[#222] bg-[#111] p-4">
                            <p class="text-sm theme-muted">Due Date</p>
                            <p class="text-base font-semibold text-white">{{ $task->due_date?->format('Y-m-d') ?? 'Not set' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('tasks.update_status', $task) }}" class="mt-4 flex flex-wrap gap-2 items-center">
                        @csrf
                        @method('PATCH')
                        <label class="flex-1 min-w-[200px]">
                            <span class="block text-sm font-medium text-white">Update status</span>
                            <select name="status" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white">
                                <option value="pending" @selected($task->status === 'pending')>Pending</option>
                                <option value="in_progress" @selected($task->status === 'in_progress')>In Progress</option>
                                <option value="completed" @selected($task->status === 'completed')>Completed</option>
                            </select>
                        </label>
                        <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-[#dc2626]">Save status</button>
                    </form>
                </div>
            @empty
                <div class="rounded-lg border border-[#222] bg-[#111] p-6 text-white shadow-sm">
                    No tasks have been assigned to you yet.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $tasks->links() }}
        </div>
    </div>
@endsection
