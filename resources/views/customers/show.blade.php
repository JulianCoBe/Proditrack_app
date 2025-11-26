@extends('layouts.app')

@section('title', 'Detalle del Cliente')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Detalle del Cliente</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="text-primary">{{ $customer->name }}</h5>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-primary fs-6">
                            {{ $customer->orders->count() }} pedidos
                        </span>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <label class="fw-bold text-muted">Email:</label>
                    <p class="ms-3">
                        <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                    </p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Teléfono:</label>
                    <p class="ms-3">{{ $customer->phone ?? 'No registrado' }}</p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Dirección:</label>
                    <p class="ms-3">{{ $customer->address ?? 'No registrada' }}</p>
                </div>

                <div class="mb-3">
                    <label class="fw-bold text-muted">Información adicional:</label>
                    <ul class="list-unstyled ms-3">
                        <li><small class="text-muted">Creado: {{ $customer->created_at->format('d/m/Y H:i') }}</small></li>
                        <li><small class="text-muted">Última actualización: {{ $customer->updated_at->format('d/m/Y H:i') }}</small></li>
                    </ul>
                </div>

                <hr>

                <h5 class="mb-3">Pedidos de este cliente:</h5>
                
                @if($customer->orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">Ver</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Este cliente no tiene pedidos aún.</p>
                @endif

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                        ✏️ Editar
                    </a>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        ⬅️ Volver al listado
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este cliente?')">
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