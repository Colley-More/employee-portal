@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="rounded-lg theme-card p-6 shadow-sm">
            <h1 class="text-2xl font-semibold mb-4 text-white">Assign New Task</h1>

            @if ($errors->any())
                <div class="mb-4 rounded border border-[#dc2626] bg-[#111] p-4 text-sm text-red-500">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
                @csrf

                <label class="block">
                    <span class="text-sm font-medium text-white">Assign To</span>
                    <select name="assigned_to" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white">
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" @selected(old('assigned_to') == $employee->id)>{{ $employee->name }} ({{ ucfirst($employee->role) }})</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-white">Title</span>
                    <input type="text" name="title" value="{{ old('title') }}" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white" required />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-white">Description</span>
                    <textarea name="description" rows="4" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white">{{ old('description') }}</textarea>
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-medium text-white">Status</span>
                        <select name="status" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white" required>
                            <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                            <option value="in_progress" @selected(old('status') === 'in_progress')>In Progress</option>
                            <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-sm font-medium text-white">Priority</span>
                        <select name="priority" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white" required>
                            <option value="low" @selected(old('priority') === 'low')>Low</option>
                            <option value="medium" @selected(old('priority') === 'medium')>Medium</option>
                            <option value="high" @selected(old('priority') === 'high')>High</option>
                        </select>
                    </label>
                </div>

                <label class="block">
                    <span class="text-sm font-medium text-white">Due Date</span>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" class="mt-1 block w-full rounded border border-[#222] bg-[#111] px-3 py-2 text-white" />
                </label>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-[#dc2626]">Create Task</button>
                    <a href="{{ route('tasks.index') }}" class="rounded-md border border-[#222] px-4 py-2 text-white hover:bg-[#111]">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
