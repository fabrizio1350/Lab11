{{-- resources/views/home.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Panel')

@section('contenido')

@auth
<div style="background:linear-gradient(135deg,var(--ink) 0%,#2E2A25 100%);
            border-radius:var(--radius-lg); padding:2rem 2.5rem;
            margin-bottom:2rem; position:relative; overflow:hidden;">
    <!-- Decoración -->
    <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;
                border-radius:50%;background:rgba(200,90,58,.12);"></div>
    <div style="position:absolute;bottom:-30px;left:30%;width:120px;height:120px;
                border-radius:50%;background:rgba(42,122,95,.1);"></div>
    <div style="position:relative;z-index:1">
        <p style="font-size:.75rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;
                  color:rgba(245,240,232,.45);margin-bottom:.5rem">Sesión activa</p>
        <h2 style="font-family:var(--font-head);font-size:1.8rem;color:var(--sand);
                   font-weight:900;letter-spacing:-.02em">
            Hola, <span style="color:var(--terra)">{{ Auth::user()->name }}</span> 👋
        </h2>
        <p style="color:rgba(245,240,232,.5);font-size:.9rem;margin-top:.4rem">
            Tienes acceso completo al catálogo de productos.
        </p>
    </div>
</div>
@endauth

<!-- Estadísticas -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.2rem;margin-bottom:2rem">

    <div style="background:var(--cream);border-radius:var(--radius);padding:1.5rem;
                border:1px solid rgba(28,26,23,.06);box-shadow:var(--shadow-sm);
                display:flex;align-items:center;gap:1.2rem;transition:var(--trans)"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow)'"
         onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">
        <div style="width:56px;height:56px;border-radius:var(--radius-sm);
                    background:var(--terra-lt);
                    display:flex;align-items:center;justify-content:center;
                    font-size:1.5rem;flex-shrink:0">🏷️</div>
        <div>
            <p style="font-size:.75rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;
                      color:var(--ink-soft);margin-bottom:.2rem">Categorías</p>
            <p style="font-family:var(--font-head);font-size:2.4rem;font-weight:900;
                      color:var(--terra);line-height:1">{{ $totalCategorias }}</p>
        </div>
    </div>

    <div style="background:var(--cream);border-radius:var(--radius);padding:1.5rem;
                border:1px solid rgba(28,26,23,.06);box-shadow:var(--shadow-sm);
                display:flex;align-items:center;gap:1.2rem;transition:var(--trans)"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow)'"
         onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">
        <div style="width:56px;height:56px;border-radius:var(--radius-sm);
                    background:var(--esm-lt);
                    display:flex;align-items:center;justify-content:center;
                    font-size:1.5rem;flex-shrink:0">📦</div>
        <div>
            <p style="font-size:.75rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;
                      color:var(--ink-soft);margin-bottom:.2rem">Productos</p>
            <p style="font-family:var(--font-head);font-size:2.4rem;font-weight:900;
                      color:var(--esmeralda);line-height:1">{{ $totalProductos }}</p>
        </div>
    </div>

</div>

<!-- Acciones rápidas -->
<div class="card">
    <h3 style="font-family:var(--font-head);font-size:1.25rem;font-weight:700;
               margin-bottom:1.2rem;color:var(--ink)">Accesos rápidos</h3>

    <div style="display:flex;gap:.8rem;flex-wrap:wrap">
        <a href="{{ route('productos.galeria') }}" class="btn btn-primary">
            🖼 Ver Galería
        </a>
        <a href="{{ route('productos.index') }}" class="btn btn-ghost">
            📋 Lista de productos
        </a>
        <a href="{{ route('categorias.index') }}" class="btn btn-ghost">
            🏷 Categorías
        </a>
        <a href="{{ route('carrito.index') }}" class="btn btn-ghost">
            🛒 Mi carrito
        </a>
    </div>
</div>

@endsection
