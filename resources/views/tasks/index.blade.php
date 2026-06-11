@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold">All Tasks</h1>
                    <p class="text-sm text-slate-600">Manage tasks assigned to employees and teams.</p>
                </div>
                <a href="{{ route('tasks.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-500">Assign New Task</a>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        <div class="grid gap-4">
            @forelse($tasks as $task)
                <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h2 class="text-xl font-semibold">{{ $task->title }}</h2>
                            <p class="text-sm text-slate-600">Assigned to: {{ $task->assignee?->name ?? 'Unknown' }}</p>
                            <p class="text-sm text-slate-600">Assigned by: {{ $task->assigner?->name ?? 'Unknown' }}</p>
                        </div>
                        <div class="space-x-2 text-right">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs uppercase tracking-wide text-slate-700">{{ str_replace('_', ' ', $task->status) }}</span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs uppercase tracking-wide text-slate-700">{{ ucfirst($task->priority) }}</span>
                        </div>
                    </div>
                    <p class="mt-4 text-slate-700">{{ $task->description }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="rounded-md bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-500">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-6 text-slate-700 shadow-sm">
                    No tasks found. Start by assigning a new task.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $tasks->links() }}
        </div>
    </div>
@endsection
