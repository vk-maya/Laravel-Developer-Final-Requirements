<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // List all orders
    public function index()
    {
        $orders = Order::with('customer')->latest()->paginate(10);
        return view('auth.admin.orders.index', compact('orders'));
    }

    // Show order details
    public function show(Order $order)
    {
        return view('auth.admin.orders.show', compact('order'));
    }

    // Update order status
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,shipped,delivered',
        ]);

        $order->update(['status' => $request->status]);
        
        event(new OrderStatusUpdated($order)); //updateStatus


        return back()->with('success', 'Order status updated successfully!');
    }
}
