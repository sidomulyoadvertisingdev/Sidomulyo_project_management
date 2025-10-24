<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Marketplace</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-link.active { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.marketplace.index') }}">Admin Marketplace</a>
            <div class="d-flex flex-wrap align-items-center">

                <a href="{{ route('admin.marketplace.product-marketplace.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.product-marketplace.*') ? 'active' : '' }}">
                    Produk Marketplace
                </a>

                <a href="{{ route('admin.marketplace.product-reseller.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.product-reseller.*') ? 'active' : '' }}">
                    Produk Reseller
                </a>

                <a href="{{ route('admin.marketplace.category.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.category.*') ? 'active' : '' }}">
                    Kategori
                </a>

                <a href="{{ route('admin.marketplace.slider.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.slider.*') ? 'active' : '' }}">
                    Slider
                </a>

                <a href="{{ route('admin.marketplace.template.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.template.*') ? 'active' : '' }}">
                    Template
                </a>

                <a href="{{ route('admin.marketplace.reseller.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.reseller.*') ? 'active' : '' }}">
                    Reseller
                </a>

                {{-- 🧭 Tambahkan menu UI Settings --}}
                <a href="{{ route('admin.marketplace.ui-settings.index') }}" 
                   class="nav-link text-white d-inline {{ request()->routeIs('admin.marketplace.ui-settings.*') ? 'active' : '' }}">
                    UI Settings
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
