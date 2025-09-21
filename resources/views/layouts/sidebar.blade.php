<aside class="w-64 bg-white dark:bg-gray-900 shadow-lg h-screen p-4">
    <nav class="space-y-2">

        {{-- Dashboard --}}
        @can('view_dashboard')
            <a href="{{ route('dashboard') }}" 
               class="block px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">
                📊 Dashboard
            </a>
        @endcan

        {{-- Project --}}
        @can('view_project')
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">📁 Project</p>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('projects.index') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Daftar Project</a></li>
                    @can('create_project')
                        <li><a href="{{ route('projects.create') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Tambah Project</a></li>
                    @endcan
                    @can('export_po')
                        <li><a href="{{ route('projects.export') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Export PO</a></li>
                    @endcan
                </ul>
            </div>
        @endcan

        {{-- Invoice --}}
        @can('view_invoice')
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">💰 Invoice</p>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('invoices.index') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Daftar Invoice</a></li>
                    @can('process_invoice')
                        <li><a href="{{ route('invoices.process') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Process</a></li>
                    @endcan
                    @can('confirm_payment')
                        <li><a href="{{ route('invoices.confirm') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Konfirmasi Pembayaran</a></li>
                    @endcan
                </ul>
            </div>
        @endcan

        {{-- Produksi --}}
        @can('view_produksi')
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">🏭 Produksi</p>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('produksi.index') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Detail</a></li>
                    @can('update_progress')
                        <li><a href="{{ route('produksi.progress') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Progres</a></li>
                    @endcan
                    @can('add_expense')
                        <li><a href="{{ route('produksi.expense') }}" class="block px-3 py-1 hover:bg-gray-100 dark:hover:bg-gray-800">Tambah Expense</a></li>
                    @endcan
                </ul>
            </div>
        @endcan

        {{-- Keuangan --}}
        @canany(['view_buku_besar','view_neraca_saldo','view_laba_rugi','view_neraca','view_arus_kas'])
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">📒 Keuangan</p>
                <ul class="ml-4 space-y-1">
                    @can('view_buku_besar')<li><a href="{{ route('keuangan.buku-besar') }}" class="block px-3 py-1">Buku Besar</a></li>@endcan
                    @can('view_neraca_saldo')<li><a href="{{ route('keuangan.neraca-saldo') }}" class="block px-3 py-1">Neraca Saldo</a></li>@endcan
                    @can('view_laba_rugi')<li><a href="{{ route('keuangan.laba-rugi') }}" class="block px-3 py-1">Laba Rugi</a></li>@endcan
                    @can('view_neraca')<li><a href="{{ route('keuangan.neraca') }}" class="block px-3 py-1">Neraca</a></li>@endcan
                    @can('view_arus_kas')<li><a href="{{ route('keuangan.arus-kas') }}" class="block px-3 py-1">Arus Kas</a></li>@endcan
                    @can('manage_expenses')<li><a href="{{ route('keuangan.expenses') }}" class="block px-3 py-1">Kelola Expenses</a></li>@endcan
                </ul>
            </div>
        @endcanany

        {{-- Client --}}
        @can('view_client')
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">👥 Client</p>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('clients.index') }}" class="block px-3 py-1">Daftar Client</a></li>
                    @can('create_client')
                        <li><a href="{{ route('clients.create') }}" class="block px-3 py-1">Tambah Client</a></li>
                    @endcan
                </ul>
            </div>
        @endcan

        {{-- Produk --}}
        @can('view_product')
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">📦 Produk</p>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('products.index') }}" class="block px-3 py-1">Daftar Produk</a></li>
                    @can('create_product')
                        <li><a href="{{ route('products.create') }}" class="block px-3 py-1">Tambah Produk</a></li>
                    @endcan
                </ul>
            </div>
        @endcan

        {{-- User Management --}}
        @can('view_users')
            <div>
                <p class="px-4 py-2 font-semibold text-gray-700 dark:text-gray-200">👤 User Management</p>
                <ul class="ml-4 space-y-1">
                    <li><a href="{{ route('users.index') }}" class="block px-3 py-1">Daftar User</a></li>
                    @can('create_user')<li><a href="{{ route('users.create') }}" class="block px-3 py-1">Tambah User</a></li>@endcan
                    @can('assign_roles')<li><a href="{{ route('roles.index') }}" class="block px-3 py-1">Atur Role</a></li>@endcan
                </ul>
            </div>
        @endcan

    </nav>
</aside>
