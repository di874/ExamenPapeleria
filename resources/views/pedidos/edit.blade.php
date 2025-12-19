@extends('layout')

@section('content')
    <h1 class="mb-4">Editar Pedido</h1>

    <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
            <label class="form-label">Producto</label>
            <input type="text" name="producto" class="form-control" value="{{ $pedido->producto }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Cliente</label>
            <input type="text" name="cliente" class="form-control" value="{{ $pedido->cliente }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ $pedido->telefono }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="pedido" {{ $pedido->estado == 'pedido' ? 'selected' : '' }}>Pedido</option>
                <option value="llegó" {{ $pedido->estado == 'llegó' ? 'selected' : '' }}>Llegó</option>
                <option value="avisado" {{ $pedido->estado == 'avisado' ? 'selected' : '' }}>Avisado</option>
                <option value="recogido" {{ $pedido->estado == 'recogido' ? 'selected' : '' }}>Recogido</option>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
