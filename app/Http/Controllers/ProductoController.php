<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de todos los productos (tabla).
     */
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el detalle de un producto específico.
     */
    public function show($id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('productos.show', compact('producto'));
    }

    /**
     * Galería con filtro por categoría (parámetro GET ?categoria=ID).
     */
    public function galeria(Request $request)
    {
        $categorias      = Categoria::orderBy('descripcion')->get();
        $categoriaActual = $request->query('categoria');

        $query = Producto::with('categoria');

        if ($categoriaActual) {
            $query->where('id_categoria', $categoriaActual);
        }

        $productos = $query->get();

        return view('productos.galeria', compact('productos', 'categorias', 'categoriaActual'));
    }
}
