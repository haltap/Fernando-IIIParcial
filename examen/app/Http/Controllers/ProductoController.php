<?php

namespace App\Http\Controllers;

use App\Models\Producto;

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
}
