{{-- resources/views/categorias/index.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Categorías')

@section('contenido')

<div class="page-header">
    <h1 class="page-title">
        Categorías
        <span class="page-title-count">({{ $categorias->count() }} registros)</span>
    </h1>
</div>

@if($categorias->isEmpty())
    <div style="text-align:center;padding:4rem;background:var(--cream);
                border-radius:var(--radius);border:1px dashed rgba(28,26,23,.15)">
        <p style="font-size:2.5rem;margin-bottom:.8rem">🏷</p>
        <p style="color:var(--ink-soft)">No hay categorías registradas aún.</p>
    </div>
@else
    <!-- Grid de categorías en tarjetas -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1.2rem">
        @php
        $emojis = ['📦','🎧','👕','🍵','🔦','💻','🛍','📱','🌿','🎨'];
        @endphp

        @foreach($categorias as $i => $categoria)
        <div style="background:var(--cream);border-radius:var(--radius);
                    padding:1.5rem;border:1px solid rgba(28,26,23,.06);
                    box-shadow:var(--shadow-sm);transition:var(--trans);cursor:default"
             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow)'"
             onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">

            <div style="font-size:2rem;margin-bottom:.9rem">
                {{ $emojis[$i % count($emojis)] }}
            </div>

            <p style="font-size:.72rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;
                      color:var(--ink-soft);margin-bottom:.3rem">Categoría #{{ $categoria->id_categoria }}</p>

            <h3 style="font-family:var(--font-head);font-size:1.2rem;font-weight:700;
                       color:var(--ink);margin-bottom:.8rem">
                {{ $categoria->descripcion }}
            </h3>

            <div style="display:flex;align-items:center;justify-content:space-between">
                @if($categoria->productos_count > 0)
                    <span class="badge badge-ok">{{ $categoria->productos_count }} productos</span>
                @else
                    <span class="badge badge-default">Sin productos</span>
                @endif

                <a href="{{ route('productos.galeria') }}?categoria={{ $categoria->id_categoria }}"
                   class="btn btn-ghost btn-sm" style="font-size:.78rem">
                    Ver →
                </a>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
