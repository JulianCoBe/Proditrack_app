@extends('layouts.app')

@section('title', 'Editar Pedido')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Editar Pedido #{{ $order->id }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.update', $order) }}" method="POST" id="orderForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                                <select class="form-select @error('customer_id') is-invalid @enderror" 
                                        id="customer_id" 
                                        name="customer_id" 
                                        required>
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" 
                                            {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Estado <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-3">Productos del Pedido</h5>

                    <div id="products-container">
                        @foreach($order->products as $index => $product)
                        <div class="row mb-3 product-row">
                            <div class="col-md-6">
                                <label class="form-label">Producto <span class="text-danger">*</span></label>
                                <select class="form-select" name="products[]" required>
                                    <option value="">Seleccione un producto</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}" 
                                            data-price="{{ $p->price }}"
                                            {{ $product->id == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }} - ${{ number_format($p->price, 2) }} (Stock: {{ $p->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="quantities[]" 
                                       min="1" value="{{ $product->pivot->quantity }}" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-product">
                                    ❌ Eliminar
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-success btn-sm mb-3" id="add-product">
                        ➕ Agregar Producto
                    </button>

                    @error('products')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            💾 Actualizar Pedido
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                            ❌ Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('products-container');
    const addButton = document.getElementById('add-product');
    
    const productTemplate = `
        <div class="row mb-3 product-row">
            <div class="col-md-6">
                <label class="form-label">Producto <span class="text-danger">*</span></label>
                <select class="form-select" name="products[]" required>
                    <option value="">Seleccione un producto</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                            {{ $product->name }} - ${{ number_format($product->price, 2) }} (Stock: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="quantities[]" min="1" value="1" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-product">
                    ❌ Eliminar
                </button>
            </div>
        </div>
    `;
    
    addButton.addEventListener('click', function() {
        container.insertAdjacentHTML('beforeend', productTemplate);
        updateRemoveButtons();
    });

    container.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-product')) {
            e.target.closest('.product-row').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const rows = container.querySelectorAll('.product-row');
        rows.forEach((row, index) => {
            const btn = row.querySelector('.remove-product');
            btn.disabled = rows.length === 1;
        });
    }
    
    updateRemoveButtons();
});
</script>
@endsection