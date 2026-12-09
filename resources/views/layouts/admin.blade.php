@extends('layouts.app')

@section('body')
    <div class="sectyt-admin d-lg-flex">
        <aside class="offcanvas-lg offcanvas-start sectyt-sidebar" tabindex="-1" id="adminMenu" aria-labelledby="adminMenuLabel">
            <div class="offcanvas-header d-lg-none">
                <span id="adminMenuLabel" class="sectyt-brand">SECTYT ECUADOR</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminMenu" aria-label="Cerrar menú"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column px-3 py-4">
            <a href="{{ route('admin.dashboard') }}" class="sectyt-sidebar-brand d-none d-lg-flex align-items-center gap-2 mb-4 text-decoration-none">
                <img src="{{ asset('assets/img/sectyt-logo.jpg') }}" alt="" width="42" height="42">
                <span>SECTYT ECUADOR</span>
            </a>
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Panel
                </a>
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    <i class="bi bi-box-seam"></i> Productos
                </a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags"></i> Categorías
                </a>
                <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                    <i class="bi bi-people"></i> Clientes
                </a>
                <a class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}">
                    <i class="bi bi-boxes"></i> Inventario
                </a>
                <a class="nav-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}" href="{{ route('admin.sales.index') }}">
                    <i class="bi bi-receipt"></i> Ventas
                </a>
            </nav>
            </div>
        </aside>

        <div class="flex-grow-1">
            <header class="sectyt-topbar d-flex justify-content-between align-items-center gap-3 px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-controls="adminMenu">
                        <i class="bi bi-list"></i> Menú
                    </button>
                    <div>
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="small text-secondary">{{ auth()->user()->email }} · {{ auth()->user()->role }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión
                    </button>
                </form>
            </header>

            <main class="p-4">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
@endsection
