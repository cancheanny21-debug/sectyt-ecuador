@extends('layouts.app')

@section('title', 'Ingreso administrativo | SECTYT ECUADOR')

@section('body')
    <main class="sectyt-public d-flex align-items-center py-5">
        <div class="container" style="max-width: 440px;">
            <div class="text-center mb-4">
                <div class="sectyt-brand h3 mb-1">SECTYT ECUADOR</div>
                <p class="mb-0 sectyt-gold">Domina cualquier terreno con SECTYT ECUADOR.</p>
            </div>

            <div class="card sectyt-card shadow">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Ingreso administrativo</h1>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            Revise los datos e intente de nuevo.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                            <label class="form-check-label" for="remember">Recordar sesión</label>
                        </div>

                        <button type="submit" class="btn btn-sectyt w-100">Ingresar</button>
                    </form>
                </div>
            </div>

            <p class="text-center mt-4 mb-0">
                <a class="link-light" href="{{ route('home') }}">Volver al inicio</a>
            </p>
        </div>
    </main>
@endsection
