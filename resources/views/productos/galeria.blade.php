{{-- resources/views/productos/galeria.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Galería')

@section('contenido')

<!-- Encabezado -->
<div class="page-header">
    <div>
        <h1 class="page-title">
            Galería
            <span class="page-title-count" id="conteo-label">({{ $productos->count() }} productos)</span>
        </h1>
        <p style="color:var(--ink-soft);font-size:.9rem;margin-top:.3rem">Explora el catálogo completo</p>
    </div>
    <a href="{{ route('productos.index') }}" class="btn btn-ghost btn-sm">Vista tabla →</a>
</div>

<!-- Barra de filtros -->
<div style="background:var(--cream);border-radius:var(--radius);padding:1rem 1.4rem;
            box-shadow:var(--shadow-sm);border:1px solid rgba(28,26,23,.06);
            display:flex;gap:.8rem;flex-wrap:wrap;align-items:center;margin-bottom:1.5rem">

    <!-- Búsqueda -->
    <div style="flex:1;min-width:200px;position:relative">
        <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);
                     font-size:1rem;color:var(--ink-soft);pointer-events:none">🔍</span>
        <input
            type="text" id="busqueda"
            placeholder="Buscar por nombre…"
            oninput="filtrarProductos()"
            style="width:100%;padding:.6rem .9rem .6rem 2.4rem;
                   border:1.5px solid rgba(28,26,23,.12);border-radius:99px;
                   font-family:var(--font-body);font-size:.9rem;
                   background:var(--sand);color:var(--ink);transition:var(--trans)"
            onfocus="this.style.borderColor='var(--terracota)';this.style.background='#fff'"
            onblur="this.style.borderColor='rgba(28,26,23,.12)';this.style.background='var(--sand)'"
        >
    </div>

    <!-- Filtro categoría -->
    <form method="GET" action="{{ route('productos.galeria') }}"
          style="display:flex;gap:.5rem;align-items:center">
        <select
            name="categoria"
            onchange="this.form.submit()"
            style="padding:.6rem 1rem;border:1.5px solid rgba(28,26,23,.12);border-radius:99px;
                   font-family:var(--font-body);font-size:.88rem;
                   background:var(--sand);color:var(--ink);cursor:pointer;transition:var(--trans)"
            onfocus="this.style.borderColor='var(--terracota)'"
            onblur="this.style.borderColor='rgba(28,26,23,.12)'"
        >
            <option value="">Todas las categorías</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->id_categoria }}"
                    {{ $categoriaActual == $cat->id_categoria ? 'selected' : '' }}>
                    {{ $cat->descripcion }}
                </option>
            @endforeach
        </select>

        @if($categoriaActual)
            <a href="{{ route('productos.galeria') }}" class="btn btn-ghost btn-sm"
               style="border-radius:99px">✕</a>
        @endif
    </form>
</div>

<!-- Sin resultados (JS) -->
<div id="sin-resultados" style="display:none;text-align:center;padding:4rem;
     background:var(--cream);border-radius:var(--radius);border:1px dashed rgba(28,26,23,.15)">
    <p style="font-size:2.5rem;margin-bottom:.8rem">🔍</p>
    <p style="color:var(--ink-soft);font-size:1rem">No se encontraron productos con ese nombre.</p>
</div>

@if($productos->isEmpty())
    <div style="text-align:center;padding:4rem;background:var(--cream);
                border-radius:var(--radius);border:1px dashed rgba(28,26,23,.15)">
        <p style="font-size:2.5rem;margin-bottom:.8rem">📦</p>
        <p style="color:var(--ink-soft)">No hay productos en esta categoría.</p>
    </div>
@else
    <div class="galeria-grid" id="galeria-grid">
        @foreach($productos as $producto)
        <div class="producto-card" data-nombre="{{ strtolower($producto->nombre) }}">

            <!-- Imagen -->
            <div class="producto-card-img-wrap">
                @if($producto->foto && file_exists(public_path('img/productos/' . $producto->foto)))
                    <img src="{{ asset('img/productos/' . $producto->foto) }}"
                         alt="{{ $producto->nombre }}"
                         style="{{ $producto->stock === 0 ? 'opacity:.5;filter:grayscale(50%)' : '' }}">
                @else
                    <div class="no-foto">sin imagen</div>
                @endif

                @if($producto->stock === 0)
                    <span class="badge-agotado">Agotado</span>
                @endif
            </div>

            <div class="producto-card-body">
                <p class="marca">{{ $producto->marca }}</p>
                <h3>{{ $producto->nombre }}</h3>

                @if($producto->stock === 0)
                    <span class="badge badge-danger" style="margin-top:.4rem;align-self:flex-start">Sin stock</span>
                @elseif($producto->stock > 20)
                    <span class="badge badge-ok" style="margin-top:.4rem;align-self:flex-start">Stock: {{ $producto->stock }}</span>
                @elseif($producto->stock > 5)
                    <span class="badge badge-warn" style="margin-top:.4rem;align-self:flex-start">Stock: {{ $producto->stock }}</span>
                @else
                    <span class="badge badge-danger" style="margin-top:.4rem;align-self:flex-start">Poco stock: {{ $producto->stock }}</span>
                @endif

                <p class="precio">S/. {{ number_format($producto->precio, 2) }}</p>
            </div>

            <div class="producto-card-footer">
                <span class="badge badge-cat">{{ $producto->categoria->descripcion ?? 'Sin cat.' }}</span>
                <div style="display:flex;gap:.4rem">
                    <a href="{{ route('productos.show', $producto->id_producto) }}"
                       class="btn btn-ghost btn-sm">Ver</a>

                    @if($producto->stock > 0)
                        <form action="{{ route('carrito.agregar', $producto->id_producto) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">+ Carrito</button>
                        </form>
                    @else
                        <button class="btn btn-sm" disabled
                                style="border-radius:99px;background:var(--sand-dk);color:rgba(28,26,23,.3);cursor:not-allowed;border:none">
                            Agotado
                        </button>
                    @endif
                </div>
            </div>

        </div>
        @endforeach
    </div>
@endif

@endsection

@push('scripts')
<script>
function filtrarProductos() {
    const term    = document.getElementById('busqueda').value.toLowerCase().trim();
    const cards   = document.querySelectorAll('#galeria-grid .producto-card');
    const sinRes  = document.getElementById('sin-resultados');
    const conteo  = document.getElementById('conteo-label');
    let vis = 0;

    cards.forEach(c => {
        const match = (c.dataset.nombre || '').includes(term);
        c.style.display = match ? '' : 'none';
        if (match) vis++;
    });

    conteo.textContent = '(' + vis + ' producto' + (vis !== 1 ? 's' : '') + ')';
    sinRes.style.display = vis === 0 ? 'block' : 'none';
}
</script>
@endpush
