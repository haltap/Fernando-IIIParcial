<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('id')->get();

        return response()->json($productos, 200);
    }

    public function show(int $id)
    {
        $producto = Producto::findOrFail($id);

        return response()->json($producto, 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => ['required', 'string', 'max:20', 'unique:productos,codigo'],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'between:-99999999.99,99999999.99'],
            'stock' => ['required', 'integer', 'between:-2147483648,2147483647'],
        ]);

        $producto = new Producto();
        $producto->codigo = $datos['codigo'];
        $producto->nombre = $datos['nombre'];
        $producto->precio = $datos['precio'];
        $producto->stock = $datos['stock'];
        $producto->save();

        return response()->json($producto, 201);
    }
}
