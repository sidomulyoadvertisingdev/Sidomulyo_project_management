<!-- Sidebar Navigation -->
<aside class="group fixed inset-y-0 left-0 z-40 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700
              w-16 hover:w-64 transition-all duration-300 flex flex-col">

    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-200 dark:border-gray-700">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-8">
            <span class="text-lg font-bold text-gray-800 dark:text-gray-200 opacity-0 group-hover:opacity-100 transition-opacity">
                AppName
            </span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-2 py-4 space-y-2 text-gray-700 dark:text-gray-200 text-sm">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700
                  {{ request()->routeIs('dashboard') ? 'bg-gray-200 dark:bg-gray-700 font-semibold' : '' }}">
            <span class="text-blue-600">📊</span>
            <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Dashboard</span>
        </a>

        <!-- Project -->
        <div x-data="{ open: {{ request()->routeIs('projects.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                    class="w-full flex justify-between items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                <div class="flex items-center">
                    <span class="text-blue-600">📁</span>
                    <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Project</span>
                </div>
                <svg :class="{ 'rotate-180': open }"
                     class="h-4 w-4 transform transition opacity-0 group-hover:opacity-100"
                     fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.24 4.63a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z"
                          clip-rule="evenodd"/>
                </svg>
            </button>
            <div x-show="open" class="ml-10 mt-1 space-y-1 opacity-0 group-hover:opacity-100 transition-opacity" x-cloak>
                <a href="{{ route('projects.index') }}" class="block px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                    📋 Daftar Project
                </a>
                <a href="{{ route('projects.create') }}" class="block px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                    ➕ Tambah Project
                </a>
            </div>
        </div>

        <!-- Invoice -->
        <a href="{{ route('invoices.index') }}"
           class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
            <span class="text-blue-600">💰</span>
            <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Invoice</span>
        </a>

        <!-- Keuangan -->
        <div x-data="{ open: {{ request()->routeIs('expenses.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                    class="w-full flex justify-between items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                <div class="flex items-center">
                    <span class="text-blue-600">💵</span>
                    <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Keuangan</span>
                </div>
                <svg :class="{ 'rotate-180': open }"
                     class="h-4 w-4 transform transition opacity-0 group-hover:opacity-100"
                     fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                          d="M5.23 7.21a.75.75 0 011.06.02L10 11.293l3.71-4.06a.75.75 0 111.08 1.04l-4.24 4.63a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z"
                          clip-rule="evenodd"/>
                </svg>
            </button>
            <div x-show="open" class="ml-10 mt-1 space-y-1 opacity-0 group-hover:opacity-100 transition-opacity" x-cloak>
                <a href="{{ route('invoices.index') }}" class="block px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">📈 Pemasukan</a>
                <a href="{{ route('expenses.index') }}" class="block px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700">📉 Pengeluaran</a>
            </div>
        </div>

        <!-- Laporan -->
        <a href="{{ route('reports.profitLoss') }}"
           class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
            <span class="text-blue-600">📊</span>
            <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Laporan</span>
        </a>

        <!-- Profile -->
        <a href="{{ route('profile.edit') }}"
           class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
            <span class="text-blue-600">👤</span>
            <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Profile</span>
        </a>

        <!-- User Management (super admin only) -->
        @if(auth()->user()->hasRole('super-admin'))
        <a href="{{ route('admin.users.index') }}"
           class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
            <span class="text-blue-600">🛠️</span>
            <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">User Management</span>
        </a>
        @endif

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center px-3 py-2 rounded hover:bg-red-100 dark:hover:bg-red-700 text-red-600 dark:text-red-400">
                <span>🚪</span>
                <span class="ml-3 opacity-0 group-hover:opacity-100 transition-opacity">Logout</span>
            </button>
        </form>
    </nav>
</aside>
