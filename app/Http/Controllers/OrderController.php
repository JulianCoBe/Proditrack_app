<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('customer')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:pending,completed,cancelled',
            'products' => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1'
        ]);

        // Crear el pedido
        $order = Order::create([
            'customer_id' => $validated['customer_id'],
            'status' => $validated['status'],
            'total' => 0
        ]);

        $total = 0;

        // Agregar productos al pedido
        foreach ($validated['products'] as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $validated['quantities'][$index];
            $price = $product->price;
            $subtotal = $price * $quantity;
            $total += $subtotal;

            $order->products()->attach($productId, [
                'quantity' => $quantity,
                'price' => $price
            ]);
        }

        // Actualizar el total
        $order->update(['total' => $total]);
        
        return redirect()->route('orders.index')
            ->with('success', 'Pedido creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['customer', 'products']);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        $order->load('products');
        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:pending,completed,cancelled',
            'products' => 'required|array|min:1',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1'
        ]);

        // Actualizar datos básicos
        $order->update([
            'customer_id' => $validated['customer_id'],
            'status' => $validated['status']
        ]);

        // Eliminar productos anteriores
        $order->products()->detach();

        $total = 0;

        // Agregar nuevos productos
        foreach ($validated['products'] as $index => $productId) {
            $product = Product::find($productId);
            $quantity = $validated['quantities'][$index];
            $price = $product->price;
            $subtotal = $price * $quantity;
            $total += $subtotal;

            $order->products()->attach($productId, [
                'quantity' => $quantity,
                'price' => $price
            ]);
        }

        // Actualizar el total
        $order->update(['total' => $total]);
        
        return redirect()->route('orders.index')
            ->with('success', 'Pedido actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        
        return redirect()->route('orders.index')
            ->with('success', 'Pedido eliminado exitosamente');
    }
}