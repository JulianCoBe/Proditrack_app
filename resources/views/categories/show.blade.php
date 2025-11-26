@extends('layouts.app')

@section('title', 'Detalle de Categoría')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detalle de la Categoría</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="text-primary">{{ $category->name }}</h5>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-primary fs-6">
                            {{ $category->products->count() }} productos
                        </span>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <label class="fw-bold text-muted">Descripción:</label>
                    <p class="ms-3">{{ $category->description ?? 'Sin descripción' }}</p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Información adicional:</label>
                    <ul class="list-unstyled ms-3">
                        <li><small class="text-muted">Creado: {{ $category->created_at->format('d/m/Y H:i') }}</small></li>
                        <li><small class="text-muted">Última actualización: {{ $category->updated_at->format('d/m/Y H:i') }}</small></li>
                    </ul>
                </div>

                <hr>

                <h5 class="mb-3">Productos en esta categoría:</h5>
                
                @if($category->products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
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
                    <p class="text-muted">No hay productos en esta categoría.</p>
                @endif

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                        ✏️ Editar
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        ⬅️ Volver al listado
                    </a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría?')">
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