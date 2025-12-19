@extends('layout')

@section('content')
    <h1 class="mb-4">Nuevo Pedido</h1>

    <form action="{{ route('pedidos.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-6">
            <label class="form-label">Producto</label>
            <input type="text" name="producto" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Cliente</label>
            <input type="text" name="cliente" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="pedido">Pedido</option>
                <option value="llegó">Llegó</option>
                <option value="avisado">Avisado</option>
                <option value="recogido">Recogido</option>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
