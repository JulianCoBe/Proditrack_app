@extends('layouts.app')

@section('title', 'Detalle del Proveedor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detalle del Proveedor</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="text-primary">{{ $supplier->name }}</h5>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-primary fs-6">
                            {{ $supplier->products->count() }} productos
                        </span>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <label class="fw-bold text-muted">Email:</label>
                    <p class="ms-3">
                        <a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Teléfono:</label>
                    <p class="ms-3">{{ $supplier->phone ?? 'No registrado' }}</p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Dirección:</label>
                    <p class="ms-3">{{ $supplier->address ?? 'No registrada' }}</p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Información adicional:</label>
                    <ul class="list-unstyled ms-3">
                        <li><small class="text-muted">Creado: {{ $supplier->created_at->format('d/m/Y H:i') }}</small></li>
                        <li><small class="text-muted">Última actualización: {{ $supplier->updated_at->format('d/m/Y H:i') }}</small></li>
                    </ul>
                </div>

                <hr>

                <h5 class="mb-3">Productos de este proveedor:</h5>
                
                @if($supplier->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supplier->products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>
                                        @if($product->category)
                                            <span class="badge bg-info">{{ $product->category->name }}</span>
                                        @else
                                            <span class="badge bg-secondary">Sin categoría</span>
                                        @endif
                                    </td>
                                    <td>${{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">Ver</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No hay productos de este proveedor.</p>
                @endif

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning">
                        ✏️ Editar
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        ⬅️ Volver al listado
                    </a>
                    <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este proveedor?')">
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