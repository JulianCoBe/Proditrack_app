@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detalle del Producto</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="text-primary">{{ $product->name }}</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                            Stock: {{ $product->stock }}
                        </span>
                    </div>
                </div>
                
                <hr>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Categoría:</label>
                    <p class="ms-3">
                        @if($product->category)
                            <span class="badge bg-info fs-6">{{ $product->category->name }}</span>
                            <a href="{{ route('categories.show', $product->category) }}" class="btn btn-sm btn-outline-info ms-2">
                                Ver categoría
                            </a>
                        @else
                            <span class="text-muted">Sin categoría asignada</span>
                        @endif
                    </p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Proveedor:</label>
                    <p class="ms-3">
                        @if($product->supplier)
                            <span class="badge bg-success fs-6">{{ $product->supplier->name }}</span>
                            <a href="{{ route('suppliers.show', $product->supplier) }}" class="btn btn-sm btn-outline-success ms-2">
                                Ver proveedor
                            </a>
                        @else
                            <span class="text-muted">Sin proveedor asignado</span>
                        @endif
                    </p>
                </div>
                
                <div class="mb-3">
                    <label class="fw-bold text-muted">Descripción:</label>
                    <p class="ms-3">{{ $product->description ?? 'Sin descripción' }}</p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Precio:</label>
                    <p class="ms-3 fs-4 text-success">
                        <strong>${{ number_format($product->price, 2) }}</strong>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Información adicional:</label>
                    <ul class="list-unstyled ms-3">
                        <li><small class="text-muted">Creado: {{ $product->created_at->format('d/m/Y H:i') }}</small></li>
                        <li><small class="text-muted">Última actualización: {{ $product->updated_at->format('d/m/Y H:i') }}</small></li>
                    </ul>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                        ✏️ Editar
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        ⬅️ Volver al listado
                    </a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            🗑️ Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection