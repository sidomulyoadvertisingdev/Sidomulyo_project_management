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

    <!-- 🔔 Suara Notifikasi -->
    <audio id="notifSound" src="{{ asset('sounds/notification.mp3') }}" preload="auto"></audio>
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

        <!-- Logo -->
        <div class="flex items-center justify-center p-4">
            <a href="{{ route('dashboard') }}" class="block">
                <img src="{{ asset('images/logo.svg') }}" 
                     alt="Logo"
                     class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">
            
            {{-- Dashboard --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_dashboard'))
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons">dashboard</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Dashboard</span>
                </a>
            @endif

            {{-- Project --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_project'))
                <a href="{{ route('projects.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('projects.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons">folder</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Daftar Project</span>
                </a>
            @endif

            {{-- Invoice --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_invoice'))
                <a href="{{ route('invoices.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('invoices.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons">receipt</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Invoice</span>
                </a>
            @endif

            {{-- Produksi + Progress --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_produksi'))
                <div x-data="{ open: {{ request()->routeIs('production.*') || request()->routeIs('progress.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button @click="open = !open"
                            class="w-full flex items-center p-2 rounded 
                                   {{ request()->routeIs('production.*') || request()->routeIs('progress.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                                   hover:bg-gray-100 dark:hover:bg-gray-700">
                        <span class="material-icons">build</span>
                        <span class="ml-3 flex-1 text-left" x-show="sidebarOpen" x-cloak>Produksi</span>
                        <span class="material-icons ml-auto" x-show="sidebarOpen" :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="open" x-cloak class="ml-10 space-y-1">
                        <a href="{{ route('production.index') }}" class="block p-2 rounded text-sm {{ request()->routeIs('production.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                            Daftar Produksi
                        </a>
                        <a href="{{ route('progress.index') }}" class="block p-2 rounded text-sm {{ request()->routeIs('progress.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">
                            Progress Produksi
                        </a>
                    </div>
                </div>
            @endif

            {{-- Surat Jalan --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Produksi'))
                <a href="{{ route('delivery_notes.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('delivery_notes.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">local_shipping</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Surat Jalan</span>
                </a>
            @endif

            {{-- Keuangan --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->canany(['view_buku_besar','view_neraca_saldo','view_laba_rugi','view_neraca','view_arus_kas']))
                <a href="{{ route('keuangan.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('keuangan.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">account_balance</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Keuangan</span>
                </a>
            @endif

            {{-- Client --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_client'))
                <a href="{{ route('clients.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('clients.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">people</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>List Client</span>
                </a>
            @endif

            {{-- Produk --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_product'))
                <a href="{{ route('products.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('products.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">inventory_2</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Produk</span>
                </a>
            @endif

            {{-- ✅ Absensi --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_absensi'))
                <a href="{{ route('absensi.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('absensi.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons">schedule</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Absensi</span>
                </a>
            @endif

            {{-- ✅ CRM --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_crm'))
                <a href="{{ route('crm.dashboard') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('crm.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons">support_agent</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>CRM</span>
                </a>
            @endif

            {{-- ✅ Marketplace (tanpa submenu) --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_marketplace'))
                <a href="{{ route('admin.marketplace.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('admin.marketplace.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons">shopping_bag</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Marketplace</span>
                </a>
            @endif

            {{-- Marketing --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_marketing_share'))
                <div x-data="{ open: {{ request()->routeIs('marketing_rules.*') || request()->routeIs('marketing_shares.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <button @click="open = !open"
                            class="w-full flex items-center p-2 rounded 
                                   {{ request()->routeIs('marketing_rules.*') || request()->routeIs('marketing_shares.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                                   hover:bg-gray-100 dark:hover:bg-gray-700">
                        <span class="material-icons">trending_up</span>
                        <span class="ml-3 flex-1 text-left" x-show="sidebarOpen" x-cloak>Marketing</span>
                        <span class="material-icons ml-auto" x-show="sidebarOpen" :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="open" x-cloak class="ml-10 space-y-1">
                        <a href="{{ route('marketing_rules.index') }}" class="block p-2 rounded text-sm {{ request()->routeIs('marketing_rules.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">Rules</a>
                        <a href="{{ route('marketing_shares.index') }}" class="block p-2 rounded text-sm {{ request()->routeIs('marketing_shares.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600' }}">Shares</a>
                    </div>
                </div>
            @endif

            {{-- User Management --}}
            @if(Auth::user()->hasRole('Super Admin') || Auth::user()->can('view_users'))
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('admin.users.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">group</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>User Management</span>
                </a>
            @endif

            {{-- Chatify + Unread Badge --}}
            <a href="{{ url('/chatify') }}" 
               class="relative flex items-center p-2 rounded 
                      {{ request()->is('chatify*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700
                      transition-colors duration-200 group/item">
                <span class="material-icons">chat</span>
                <span class="ml-3 flex-1" x-show="sidebarOpen" x-cloak>Chat</span>
                @php
                    use Illuminate\Support\Facades\DB;
                    $unreadCount = DB::table('ch_messages')
                        ->where('to_id', Auth::id())
                        ->where('seen', 0)
                        ->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="absolute right-3 top-2 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center p-2 rounded 
                               text-left text-gray-700 dark:text-gray-200
                               hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">logout</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-16">
        <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-40">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                <h1 class="text-lg font-bold text-gray-700 dark:text-gray-200">
                    {{ $header ?? 'Dashboard' }}
                </h1>
                <div class="flex items-center gap-4">
                    <!-- Dark Mode -->
                    <button @click="document.documentElement.classList.toggle('dark')" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">
                        <span class="material-icons dark:hidden">light_mode</span>
                        <span class="material-icons hidden dark:block">dark_mode</span>
                    </button>
                    <!-- Notifikasi -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open">
                            <span class="material-icons text-2xl">notifications</span>
                            @if(isset($activities) && $activities->count() > 0)
                                <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1 rounded-full">
                                    {{ $activities->where('is_read', false)->count() }}
                                </span>
                            @endif
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 border rounded-lg shadow-lg z-50">
                            <div class="p-3 border-b font-semibold">Aktivitas</div>
                            <ul class="max-h-64 overflow-y-auto divide-y text-sm">
                                @forelse($activities ?? [] as $activity)
                                    <li><a href="{{ $activity->url }}" class="block p-3 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <span class="block text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                                        <span>{{ $activity->title }}</span>
                                    </a></li>
                                @empty
                                    <li class="p-3 text-center text-gray-500">📭 Tidak ada aktivitas</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    <!-- Profil -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <span class="material-icons text-2xl">account_circle</span>
                            <span class="hidden sm:inline">{{ Auth::user()->name ?? 'User' }}</span>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border rounded-lg shadow-lg z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <main class="flex-1 p-6">@yield('content')</main>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const notifCount = {{ isset($activities) ? $activities->where('is_read', false)->count() : 0 }};
        if (notifCount > 0) {
            const audio = document.getElementById("notifSound");
            if (audio) audio.play().catch(()=>{});
        }
    });
</script>
</body>
</html>
