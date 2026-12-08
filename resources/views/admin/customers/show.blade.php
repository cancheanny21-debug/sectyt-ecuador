@extends('layouts.admin')

@section('title', $customer->fullName().' | SECTYT ECUADOR')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">{{ $customer->fullName() }}</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sectyt">Editar</a>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-dark">Volver</a>
        </div>
    </div>
    <div class="card sectyt-card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Identificación</dt>
                <dd class="col-sm-8">{{ $customer->identification ?: 'No indicada' }}</dd>
                <dt class="col-sm-4">Correo electrónico</dt>
                <dd class="col-sm-8">{{ $customer->email }}</dd>
                <dt class="col-sm-4">Teléfono</dt>
                <dd class="col-sm-8">{{ $customer->phone ?: 'No indicado' }}</dd>
                <dt class="col-sm-4">Dirección</dt>
                <dd class="col-sm-8">{{ $customer->address ?: 'No indicada' }}</dd>
                <dt class="col-sm-4">Ventas asociadas</dt>
                <dd class="col-sm-8">{{ $customer->sales_count }}</dd>
            </dl>
        </div>
    </div>
@endsection
