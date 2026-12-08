@extends('layouts.admin')

@section('title', 'Editar cliente | SECTYT ECUADOR')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Editar cliente</h1>
        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline-dark">Ver ficha</a>
    </div>
    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="card sectyt-card shadow-sm">
        @csrf
        @method('PUT')
        <div class="card-body">@include('admin.customers._form')</div>
        <div class="card-footer bg-white border-0 px-3 pb-3">
            <button type="submit" class="btn btn-sectyt">Guardar cambios</button>
        </div>
    </form>
@endsection
