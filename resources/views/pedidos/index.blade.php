@extends('layout')

@section('content')
    <h1 class="mb-4">Pedidos Especiales</h1>
    <a href="{{ route('pedidos.create') }}" class="btn btn-success mb-3">Nuevo Pedido</a>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Cliente</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach($pedidos as $p)
                <tr>
                    <td>{{ $p->producto }}</td>
                    <td>{{ $p->cliente }}</td>
                    <td>{{ $p->telefono }}</td>
                    <td>{{ $p->estado }}</td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('pedidos.edit', $p->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('pedidos.destroy', $p->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar pedido?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
