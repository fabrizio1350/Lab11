{{-- resources/views/productos/show.blade.php --}}
@extends('layouts.app')
@section('titulo', $producto->nombre)

@section('contenido')

<a href="{{ route('productos.galeria') }}" class="btn btn-ghost btn-sm"
   style="margin-bottom:1.8rem;display:inline-flex">← Volver a la galería</a>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:2.5rem;flex-wrap:wrap"
     class="producto-detail-grid">

    <!-- Imagen -->
    <div style="border-radius:var(--radius-lg);overflow:hidden;
                box-shadow:var(--shadow-lg);aspect-ratio:4/3;
                background:var(--sand-dk)">
        @if($producto->foto && file_exists(public_path('img/productos/' . $producto->foto)))
            <img src="{{ asset('img/productos/' . $producto->foto) }}"
                 alt="{{ $producto->nombre }}"
                 style="width:100%;height:100%;object-fit:cover;
                        {{ $producto->stock === 0 ? 'opacity:.6;filter:grayscale(40%)' : '' }}">
        @else
            <div style="width:100%;height:100%;display:flex;align-items:center;
                        justify-content:center;color:var(--ink-soft);
                        font-size:.9rem;letter-spacing:.05em;text-transform:uppercase">
                Sin imagen
            </div>
        @endif
    </div>

    <!-- Info -->
    <div style="display:flex;flex-direction:column;justify-content:center;gap:1.2rem">

        <!-- Categoría -->
        <div>
            <span class="badge badge-cat">{{ $producto->categoria->descripcion ?? 'Sin categoría' }}</span>
        </div>

        <!-- Nombre -->
        <div>
            <p style="font-size:.8rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;
                      color:var(--ink-soft);margin-bottom:.4rem">{{ $producto->marca }}</p>
            <h1 style="font-family:var(--font-head);font-size:2.2rem;font-weight:900;
                       color:var(--ink);letter-spacing:-.03em;line-height:1.1">
                {{ $producto->nombre }}
            </h1>
        </div>

        <!-- Precio -->
        <div style="display:flex;align-items:baseline;gap:.5rem">
            <span style="font-size:.85rem;color:var(--ink-soft)">Precio</span>
            <span style="font-family:var(--font-head);font-size:2.6rem;font-weight:900;
                         color:var(--terracota);line-height:1">
                S/. {{ number_format($producto->precio, 2) }}
            </span>
        </div>

        <!-- Separador -->
        <div style="height:1px;background:var(--sand-dk)"></div>

        <!-- Detalles -->
        <div style="display:flex;flex-direction:column;gap:.6rem">
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span style="color:var(--ink-soft);font-weight:500">Stock disponible</span>
                <span style="font-weight:600">
                    @if($producto->stock === 0)
                        <span class="badge badge-danger">Sin stock</span>
                    @elseif($producto->stock > 20)
                        <span class="badge badge-ok">{{ $producto->stock }} unidades</span>
                    @elseif($producto->stock > 5)
                        <span class="badge badge-warn">{{ $producto->stock }} unidades</span>
                    @else
                        <span class="badge badge-danger">{{ $producto->stock }} unidades</span>
                    @endif
                </span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span style="color:var(--ink-soft);font-weight:500">Categoría</span>
                <span style="font-weight:600">{{ $producto->categoria->descripcion ?? '—' }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.9rem">
                <span style="color:var(--ink-soft);font-weight:500">Marca</span>
                <span style="font-weight:600">{{ $producto->marca }}</span>
            </div>
        </div>

        <!-- Acción -->
        @if($producto->stock > 0)
            <form action="{{ route('carrito.agregar', $producto->id_producto) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;padding:.8rem">
                    🛒 Agregar al carrito
                </button>
            </form>
        @else
            <button class="btn" disabled
                    style="width:100%;justify-content:center;padding:.8rem;
                           background:var(--sand-dk);color:rgba(28,26,23,.35);cursor:not-allowed;border:none">
                Producto agotado
            </button>
        @endif

    </div>
</div>

@push('styles')
<style>
@media(max-width:700px){
    .producto-detail-grid{
        grid-template-columns:1fr !important;
    }
}
</style>
@endpush

@endsection
