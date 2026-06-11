@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold mb-4">Edit Task</h1>

            @if ($errors->any())
                <div class="mb-4 rounded border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Assign To</span>
                    <select name="assigned_to" class="mt-1 block w-full rounded border border-slate-300 bg-white px-3 py-2">
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('assigned_to', $task->assigned_to) == $employee->id)>{{ $employee->name }} ({{ ucfirst($employee->role) }})</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Title</span>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2" required />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Description</span>
                    <textarea name="description" rows="4" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $task->description) }}</textarea>
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Status</span>
                        <select name="status" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2" required>
                            <option value="pending" @selected(old('status', $task->status) === 'pending')>Pending</option>
                            <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In Progress</option>
                            <option value="completed" @selected(old('status', $task->status) === 'completed')>Completed</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-slate-700">Priority</span>
                        <select name="priority" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2" required>
                            <option value="low" @selected(old('priority', $task->priority) === 'low')>Low</option>
                            <option value="medium" @selected(old('priority', $task->priority) === 'medium')>Medium</option>
                            <option value="high" @selected(old('priority', $task->priority) === 'high')>High</option>
                        </select>
                    </label>
                </div>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Due Date</span>
                    <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="mt-1 block w-full rounded border border-slate-300 px-3 py-2" />
                </label>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Save Changes</button>
                    <a href="{{ route('tasks.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-slate-700 hover:bg-slate-100">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
