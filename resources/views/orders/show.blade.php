@extends('layouts.app')

@section('title', 'Detalle del Pedido')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detalle del Pedido #{{ $order->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="text-primary">Información del Pedido</h5>
                        <hr>
                        <p><strong>Cliente:</strong> {{ $order->customer->name }}</p>
                        <p><strong>Email:</strong> <a href="mailto:{{ $order->customer->email }}">{{ $order->customer->email }}</a></p>
                        <p><strong>Teléfono:</strong> {{ $order->customer->phone ?? 'N/A' }}</p>
                        <p><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <h5>Estado del Pedido</h5>
                        <hr>
                        @if($order->status == 'pending')
                            <span class="badge bg-warning fs-4">Pendiente</span>
                        @elseif($order->status == 'completed')
                            <span class="badge bg-success fs-4">Completado</span>
                        @else
                            <span class="badge bg-danger fs-4">Cancelado</span>
                        @endif
                        
                        <div class="mt-3">
                            <h5 class="text-success">Total: ${{ number_format($order->total, 2) }}</h5>
                        </div>
                    </div>
                </div>

                <hr>

                <h5 class="mb-3">Productos del Pedido</h5>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio Unitario</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->products as $product)
                            <tr>
                                <td>
                                    <a href="{{ route('products.show', $product) }}">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td>
                                    @if($product->category)
                                        <span class="badge bg-info">{{ $product->category->name }}</span>
                                    @else
                                        <span class="badge bg-secondary">Sin categoría</span>
                                    @endif
                                </td>
                                <td>${{ number_format($product->pivot->price, 2) }}</td>
                                <td>{{ $product->pivot->quantity }}</td>
                                <td>${{ number_format($product->pivot->price * $product->pivot->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Información adicional:</label>
                    <ul class="list-unstyled ms-3">
                        <li><small class="text-muted">Pedido creado: {{ $order->created_at->format('d/m/Y H:i') }}</small></li>
                        <li><small class="text-muted">Última actualización: {{ $order->updated_at->format('d/m/Y H:i') }}</small></li>
                    </ul>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">
                        ✏️ Editar
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                        ⬅️ Volver al listado
                    </a>
                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este pedido?')">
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