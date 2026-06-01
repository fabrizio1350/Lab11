<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    /**
     * Helper: obtiene los ítems del carrito del usuario autenticado,
     * calculando subtotal y total.
     */
    private function obtenerCarrito(): array
    {
        $items = Carrito::with('producto')
            ->where('user_id', Auth::id())
            ->get();

        $productos = [];
        $total     = 0;

        foreach ($items as $item) {
            if ($item->producto) {
                $subtotal    = $item->producto->precio * $item->cantidad;
                $total      += $subtotal;
                $productos[] = [
                    'producto' => $item->producto,
                    'cantidad' => $item->cantidad,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return compact('productos', 'total');
    }

    /**
     * Muestra el contenido del carrito.
     */
    public function index()
    {
        $datos     = $this->obtenerCarrito();
        $productos = $datos['productos'];
        $total     = $datos['total'];

        return view('carrito.index', compact('productos', 'total'));
    }

    /**
     * Agrega un producto al carrito (o incrementa su cantidad).
     */
    public function agregar($id)
    {
        $producto = Producto::findOrFail($id);

        if ($producto->stock === 0) {
            return back()->with('error', $producto->nombre . ' está agotado.');
        }

        $item = Carrito::firstOrNew([
            'user_id'    => Auth::id(),
            'id_producto' => $id,
        ]);

        $nuevaCantidad = $item->exists ? $item->cantidad + 1 : 1;

        if ($nuevaCantidad > $producto->stock) {
            return back()->with('error', 'No hay más stock disponible de ' . $producto->nombre);
        }

        $item->cantidad = $nuevaCantidad;
        $item->save();

        return back()->with('success', $producto->nombre . ' agregado al carrito.');
    }

    /**
     * Quita una unidad (o elimina si llega a 0).
     */
    public function quitar($id)
    {
        $item = Carrito::where('user_id', Auth::id())
                       ->where('id_producto', $id)
                       ->first();

        if ($item) {
            if ($item->cantidad > 1) {
                $item->decrement('cantidad');
            } else {
                $item->delete();
            }
        }

        return back()->with('info', 'Producto actualizado en el carrito.');
    }

    /**
     * Vacía completamente el carrito del usuario.
     */
    public function vaciar()
    {
        Carrito::where('user_id', Auth::id())->delete();
        return back()->with('info', 'El carrito ha sido vaciado.');
    }

    /**
     * Muestra la vista de confirmación de pedido.
     */
    public function confirmar()
    {
        $datos     = $this->obtenerCarrito();
        $productos = $datos['productos'];
        $total     = $datos['total'];

        if (empty($productos)) {
            return redirect()->route('carrito.index')
                             ->with('error', 'Tu carrito está vacío.');
        }

        $usuario = Auth::user();
        $fecha   = now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY');

        return view('carrito.confirmacion', compact('productos', 'total', 'usuario', 'fecha'));
    }
}
