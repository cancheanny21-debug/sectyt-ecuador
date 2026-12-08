@extends('layouts.admin')

@section('title', 'Nuevo cliente | SECTYT ECUADOR')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Registrar cliente</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-dark">Volver</a>
    </div>
    <form method="POST" action="{{ route('admin.customers.store') }}" class="card sectyt-card shadow-sm">
        @csrf
        <div class="card-body">@include('admin.customers._form')</div>
        <div class="card-footer bg-white border-0 px-3 pb-3">
            <button type="submit" class="btn btn-sectyt">Guardar cliente</button>
        </div>
    </form>
@endsection
