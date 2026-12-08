@extends('layouts.admin')

@section('title', 'Editar categoría | SECTYT ECUADOR')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Editar categoría</h1>
        <a href="{{ route('admin.categories.show', $category) }}" class="btn btn-outline-dark">Ver</a>
    </div>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card sectyt-card shadow-sm">
        @csrf
        @method('PUT')
        <div class="card-body">@include('admin.categories._form')</div>
        <div class="card-footer bg-white border-0 px-3 pb-3">
            <button type="submit" class="btn btn-sectyt">Guardar cambios</button>
        </div>
    </form>
@endsection
