@extends('layouts.admin')

@section('title', 'Nueva categoría | SECTYT ECUADOR')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Registrar categoría</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark">Volver</a>
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="card sectyt-card shadow-sm">
        @csrf
        <div class="card-body">@include('admin.categories._form')</div>
        <div class="card-footer bg-white border-0 px-3 pb-3">
            <button type="submit" class="btn btn-sectyt">Guardar categoría</button>
        </div>
    </form>
@endsection
