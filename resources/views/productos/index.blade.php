{{-- resources/views/productos/index.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')

<div class="page-header">
    <div>
        <h1 class="page-title">
            Productos
            <span class="page-title-count">({{ $productos->count() }} registros)</span>
        </h1>
    </div>
    <a href="{{ route('productos.galeria') }}" class="btn btn-primary btn-sm">🖼 Ver galería</a>
</div>

@if($productos->isEmpty())
    <div style="text-align:center;padding:4rem;background:var(--cream);
                border-radius:var(--radius);border:1px dashed rgba(28,26,23,.15)">
        <p style="font-size:2.5rem;margin-bottom:.8rem">📦</p>
        <p style="color:var(--ink-soft)">No hay productos registrados aún.</p>
    </div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Marca</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                <tr>
                    <td style="color:var(--ink-soft);font-size:.8rem">{{ $producto->id_producto }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem">
                            @if($producto->foto && file_exists(public_path('img/productos/' . $producto->foto)))
                                <img src="{{ asset('img/productos/' . $producto->foto) }}"
                                     style="width:40px;height:40px;object-fit:cover;border-radius:6px;flex-shrink:0">
                            @else
                                <div style="width:40px;height:40px;background:var(--sand-dk);border-radius:6px;flex-shrink:0"></div>
                            @endif
                            <strong>{{ $producto->nombre }}</strong>
                        </div>
                    </td>
                    <td style="color:var(--ink-soft)">{{ $producto->marca }}</td>
                    <td>
                        <span style="font-family:var(--font-head);font-weight:700;color:var(--terracota)">
                            S/. {{ number_format($producto->precio, 2) }}
                        </span>
                    </td>
                    <td>
                        @if($producto->stock === 0)
                            <span class="badge badge-danger">Agotado</span>
                        @elseif($producto->stock > 20)
                            <span class="badge badge-ok">{{ $producto->stock }}</span>
                        @elseif($producto->stock > 5)
                            <span class="badge badge-warn">{{ $producto->stock }} ⚠</span>
                        @else
                            <span class="badge badge-danger">{{ $producto->stock }} ⚠</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-cat">
                            {{ $producto->categoria->descripcion ?? 'Sin categoría' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('productos.show', $producto->id_producto) }}"
                           class="btn btn-ghost btn-sm">Ver →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
