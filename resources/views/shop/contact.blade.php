@extends('layouts.shop')

@section('title', 'Contacto | SECTYT ECUADOR')

@section('content')
    <div class="container py-4">
        <h1 class="h3">Contacto</h1>
        <div class="card sectyt-card shadow-sm col-lg-8">
            <div class="card-body">
                <p>El catálogo por unidad no publica teléfono, dirección ni correo de contacto. Esta página no inventa esos datos.</p>
                <p class="mb-0">La administración de demostración está en el <a href="{{ route('login') }}">acceso administrativo</a>.</p>
            </div>
        </div>
    </div>
@endsection
