@extends('layout')

@section('content')
    <h1 class="mb-4">Detalle del Pedido</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $pedido->producto }}</h5>
            <p><strong>Cliente:</strong> {{ $pedido->cliente }}</p>
            <p><strong>Teléfono:</strong> {{ $pedido->telefono }}</p>
            <p><strong>Estado:</strong> {{ $pedido->estado }}</p>
            <p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('pedidos.index') }}" class="btn btn-secondary mt-3">Volver al listado</a>
    <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-warning mt-3">Editar</a>
