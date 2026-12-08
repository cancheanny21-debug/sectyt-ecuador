@extends('layouts.app')

@section('body')
    <div class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg sectyt-nav sticky-top" data-bs-theme="dark">
            <div class="container">
                <a class="navbar-brand sectyt-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <img src="{{ asset('assets/img/sectyt-logo.jpg') }}" alt="SECTYT ECUADOR" width="42" height="42" class="rounded-circle">
                    SECTYT ECUADOR
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="publicNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('shop.catalog') ? 'active' : '' }}" href="{{ route('shop.catalog') }}">Catálogo</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('shop.promotions') ? 'active' : '' }}" href="{{ route('shop.promotions') }}">Promociones</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('shop.about') ? 'active' : '' }}" href="{{ route('shop.about') }}">Nosotros</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('shop.contact') ? 'active' : '' }}" href="{{ route('shop.contact') }}">Contacto</a></li>
                    </ul>
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-warning" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> Carrito ({{ $cartCount }})
                        </a>
                        <a class="btn btn-sectyt" href="{{ route('login') }}">Acceso admin</a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">
            <div class="container pt-3">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
            </div>
            @yield('content')
        </main>

        <footer class="sectyt-footer mt-5">
            <div class="container py-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="sectyt-brand mb-2">SECTYT ECUADOR</div>
                        <p class="mb-0">Domina cualquier terreno con SECTYT ECUADOR.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="fw-semibold mb-2">Recorrido</div>
                        <div><a href="{{ route('shop.catalog') }}">Catálogo</a></div>
                        <div><a href="{{ route('shop.promotions') }}">Combos y promociones</a></div>
                        <div><a href="{{ route('cart.index') }}">Carrito</a></div>
                    </div>
                    <div class="col-md-4">
                        <div class="fw-semibold mb-2">Información comercial</div>
                        <p class="mb-0">Precios en USD, tomados del catálogo por unidad. Ese catálogo no publica teléfono, dirección ni correo.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endsection
