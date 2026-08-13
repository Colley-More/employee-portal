<aside class="w-64 min-h-screen bg-black text-white border-r border-[#222]">
    <div class="p-6 border-b border-[#222] flex items-center gap-3">
        <img src="{{ asset('images/Aimsoft - Copy.jpg') }}" alt="Aimsoft" class="h-12 rounded" />
        <h2 class="text-2xl font-bold text-red-600">Employee Portal</h2>
    </div>

    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}" class="block rounded-md px-4 py-2 text-white hover:bg-red-600">Dashboard</a>

        @if(Auth::user()->role == 'manager')
            <a href="{{ route('tasks.index') }}" class="block rounded-md px-4 py-2 text-white hover:bg-red-600">Manage Tasks</a>
            <a href="/manager/leaves" class="block rounded-md px-4 py-2 text-white hover:bg-red-600">Leave Management</a>
        @endif

        <a href="{{ route('tasks.my_tasks') }}" class="block rounded-md px-4 py-2 text-white hover:bg-red-600">My Tasks</a>
        <a href="{{ route('leaves.index') }}" class="block rounded-md px-4 py-2 text-white hover:bg-red-600">My Leave Requests</a>
    </nav>
</aside>
