<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class PedidoController extends Controller
{
    /**
     * Mostrar listado de pedidos.
     */
    public function index()
    {
        // Opción: mostrar todos

        // Opción: mostrar solo los que no están recogidos
        $pedidos = Pedido::where('estado', '!=', 'recogido')->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        return view('pedidos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto' => 'required|string|max:255',
            'cliente' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'estado' => 'required|in:pedido,llegó,avisado,recogido',
        ]);

        Pedido::create($request->all());

        return redirect()->route('pedidos.index')->with('success', 'Pedido creado correctamente');
    }

    public function show(string $id)
    {
        $pedido = Pedido::findOrFail($id);
        return view('pedidos.show', compact('pedido'));
    }

    public function edit(string $id)
    {
        $pedido = Pedido::findOrFail($id);
        return view('pedidos.edit', compact('pedido'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'producto' => 'required|string|max:255',
            'cliente' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'estado' => 'required|in:pedido,llegó,avisado,recogido',
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->update($request->all());

        return redirect()->route('pedidos.index')->with('success', 'Pedido actualizado correctamente');
    }

    public function destroy(string $id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->update(['estado' => 'recogido']);
        return redirect()->route('pedidos.index')->with('success', 'Pedido marcado como recogido');
    }
}
