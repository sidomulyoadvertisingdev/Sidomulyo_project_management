<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div 
        class="fixed top-0 left-0 h-screen z-50
               bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 
               transition-all duration-300 flex flex-col group"
        @mouseenter="sidebarOpen = true" 
        @mouseleave="sidebarOpen = false"
        :class="sidebarOpen ? 'w-64' : 'w-16'">

        <!-- ====== Logo ====== -->
        <div class="flex items-center justify-center p-4">
            <a href="{{ route('dashboard') }}" class="block">
                <img src="{{ asset('images/logo.svg') }}" 
                     alt="Logo"
                     class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- ====== Navigation ====== -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">
            @php
                $navItems = [
                    ['route'=>'dashboard','icon'=>'dashboard','label'=>'Dashboard'],
                    ['route'=>'projects.index','icon'=>'folder','label'=>'Daftar Project'],
                    ['route'=>'invoices.index','icon'=>'receipt','label'=>'Invoice'],
                    ['route'=>'production.index','icon'=>'build','label'=>'Produksi'],
                    ['route'=>'keuangan.index','icon'=>'account_balance','label'=>'Keuangan'],
                    // ✅ Menu Surat Jalan sekarang diarahkan ke index, bukan create
                    ['route'=>'delivery_notes.index','icon'=>'local_shipping','label'=>'Surat Jalan'],
                    ['route'=>'profile.edit','icon'=>'person','label'=>'Profile'],
                ];
            @endphp

            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center p-2 rounded 
                          text-gray-700 dark:text-gray-200
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons text-gray-500 group-hover/item:text-blue-500">
                        {{ $item['icon'] }}
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>{{ $item['label'] }}</span>
                </a>
            @endforeach

            @can('manage_users')
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center p-2 rounded 
                          text-gray-700 dark:text-gray-200
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons text-gray-500 group-hover/item:text-blue-500">group</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>User Management</span>
                </a>
            @endcan

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center p-2 rounded 
                               text-left text-gray-700 dark:text-gray-200
                               hover:bg-gray-100 dark:hover:bg-gray-700
                               transition-colors duration-200 group/item">
                    <span class="material-icons text-gray-500 group-hover/item:text-blue-500">logout</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col transition-all duration-300"
         :class="sidebarOpen ? 'ml-64' : 'ml-16'">

        @if (isset($header))
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
