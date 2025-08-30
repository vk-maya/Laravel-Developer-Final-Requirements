<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index()
    {
        $orders = auth('customer')->user()->orders()->latest()->paginate(10);
        return view('auth.customer.orders.index', compact('orders'));
    }

    //Store Function
    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $total = 0;
        $items = [];
        foreach ($request->products as $productData) {
            $product = Product::findOrFail($productData['id']);
            if ($product->stock < $productData['quantity']) {
                return back()->withErrors("Not enough stock for {$product->name}");
            }

            $subtotal = $product->price * $productData['quantity'];
            $total += $subtotal;
            $items[] = [
                'product_id' => $product->id,
                'quantity' => $productData['quantity'],
                'price' => $product->price,
            ];

            // Reduce stock
            $product->decrement('stock', $productData['quantity']);
        }
        
        $customerId = auth('customer')->id();
        // Create the order
        $order = Order::create([
            'customer_id' => $customerId,
            'total'       => $total,
            'status'      => 'pending',
        ]);

        $order->items()->createMany($items);
        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order); //Ploicy Function
        return view('auth.customer.orders.show', compact('order'));
    }
}
