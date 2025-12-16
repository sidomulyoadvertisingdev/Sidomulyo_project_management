<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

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
        <div x-data="{ openMenu: null }"
            class="fixed top-0 left-0 h-screen z-50 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col items-center py-4 w-16">

            <!-- Versi Aplikasi -->
            <div class="text-[10px] text-gray-500 dark:text-gray-400 font-semibold mt-2 mb-6 tracking-wide select-none">
                V.1.0
            </div>

            <!-- Navigation -->
            <nav class="flex-1 flex flex-col space-y-4 items-center">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">dashboard</span>
                </a>

                {{-- PRODUKSI (submenu floating) --}}
                <div class="relative" @mouseenter="openMenu = 'produksi'" @mouseleave="openMenu = null">
                    <button
                        class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-200">
                        <span class="material-icons">build</span>
                    </button>
                    <div x-show="openMenu === 'produksi'" x-transition
                        class="absolute left-16 top-0 bg-white dark:bg-gray-800 shadow-lg rounded-md border border-gray-200 dark:border-gray-700 w-56 py-2 z-[100]">

                        {{-- ✅ Daftar Project --}}
                        <a href="{{ route('projects.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">folder</span> Daftar Project
                        </a>

                        {{-- ✅ Daftar Produksi --}}
                        <a href="{{ route('production.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">factory</span>
                            Daftar Produksi
                        </a>

                        {{-- ✅ Daftar Progress Produksi (global list sesuai route progress.index) --}}
                        <a href="{{ route('progress.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">insights</span>
                            Daftar Progress Produksi
                        </a>

                        {{-- ✅ Invoice --}}
                        <a href="{{ route('invoices.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">receipt</span> Invoice
                        </a>

                        {{-- ✅ Surat Jalan --}}
                        <a href="{{ route('delivery_notes.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">local_shipping</span> Surat Jalan
                        </a>

                        {{-- ✅ Produk --}}
                        <a href="{{ route('products.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">inventory_2</span> Produk
                        </a>

                        {{-- ✅ Marketing --}}
                        <a href="{{ route('marketing_shares.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">trending_up</span> Marketing
                        </a>
                    </div>
                </div>

                {{-- KEUANGAN --}}
                <a href="{{ route('keuangan.index') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->routeIs('keuangan.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">account_balance</span>
                </a>

                {{-- CLIENT --}}
                <a href="{{ route('clients.index') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->routeIs('clients.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">people</span>
                </a>

                {{-- ABSENSI --}}
                <a href="{{ route('admin.absensi.index') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
          {{ request()->routeIs('admin.absensi.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">schedule</span>
                </a>


                {{-- CRM --}}
                <a href="{{ route('crm.dashboard') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->routeIs('crm.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">support_agent</span>
                </a>

                {{-- MARKETPLACE --}}
                <a href="{{ route('admin.marketplace.index') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->routeIs('admin.marketplace.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">shopping_bag</span>
                </a>

                {{-- MARKETING RULES & SHARES --}}
                <div class="relative" @mouseenter="openMenu = 'marketing'" @mouseleave="openMenu = null">
                    <button
                        class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-200">
                        <span class="material-icons">trending_up</span>
                    </button>
                    <div x-show="openMenu === 'marketing'" x-transition
                        class="absolute left-16 top-0 bg-white dark:bg-gray-800 shadow-lg rounded-md border border-gray-200 dark:border-gray-700 w-48 py-2 z-[100]">
                        <a href="{{ route('marketing_rules.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">rule</span> Rules
                        </a>
                        <a href="{{ route('marketing_shares.index') }}"
                            class="flex items-center px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-200">
                            <span class="material-icons mr-2 text-gray-500">share</span> Shares
                        </a>
                    </div>
                </div>

                {{-- USER MANAGEMENT --}}
                <a href="{{ route('admin.users.index') }}"
                    class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->routeIs('admin.users.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">group</span>
                </a>

                {{-- CHAT --}}
                <a href="{{ url('/chatify') }}"
                    class="relative p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 
                      {{ request()->is('chatify*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-600 dark:text-gray-200' }}">
                    <span class="material-icons">chat</span>
                    @php
                        use Illuminate\Support\Facades\DB;
                        $unreadCount = DB::table('ch_messages')->where('to_id', Auth::id())->where('seen', 0)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span
                            class="absolute right-2 top-2 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5">{{ $unreadCount }}</span>
                    @endif
                </a>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-200">
                        <span class="material-icons">logout</span>
                    </button>
                </form>
            </nav>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col ml-16 relative z-10">
            <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-40">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                    <div class="flex items-center">
                        <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="h-8 w-auto">
                    </div>

                    <div class="flex items-center gap-4">
                        <!-- Dark Mode -->
                        <button @click="document.documentElement.classList.toggle('dark')"
                            class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">
                            <span class="material-icons dark:hidden">light_mode</span>
                            <span class="material-icons hidden dark:block">dark_mode</span>
                        </button>

                        <!-- Notifications -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open">
                                <span class="material-icons text-2xl">notifications</span>
                                @if(isset($activities) && $activities->count() > 0)
                                    <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1 rounded-full">
                                        {{ $activities->where('is_read', false)->count() }}
                                    </span>
                                @endif
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 border rounded-lg shadow-lg z-50">
                                <div class="p-3 border-b font-semibold">Aktivitas</div>
                                <ul class="max-h-64 overflow-y-auto divide-y text-sm">
                                    @forelse($activities ?? [] as $activity)
                                        <li><a href="{{ $activity->url }}"
                                                class="block p-3 hover:bg-gray-50 dark:hover:bg-gray-700">
                                                <span
                                                    class="block text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                                                <span>{{ $activity->title }}</span>
                                            </a></li>
                                    @empty
                                        <li class="p-3 text-center text-gray-500">📭 Tidak ada aktivitas</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <!-- Profile -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2">
                                <span class="material-icons text-2xl">account_circle</span>
                                <span class="hidden sm:inline">{{ Auth::user()->name ?? 'User' }}</span>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border rounded-lg shadow-lg z-50">
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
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
                if (audio) audio.play().catch(() => { });
            }
        });
    </script>

</body>

</html>