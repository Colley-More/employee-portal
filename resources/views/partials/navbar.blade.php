<header class="bg-[#111] border-b border-[#222] shadow-sm px-6 py-4 flex items-center justify-between text-white">
    <div class="flex items-center gap-3">
        <img src="{{ asset('images/Aimsoft - Copy.jpg') }}" alt="Aimsoft" class="h-10 rounded" />
        <h1 class="text-2xl font-bold text-red-600">Employee Portal</h1>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-[#dc2626]">Logout</button>
    </form>
</header>
