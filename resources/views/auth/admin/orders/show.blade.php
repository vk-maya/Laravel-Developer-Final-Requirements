@extends('auth.admin.layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Order Details (#{{ $order->id }})</h2>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Customer:</strong> {{ $order->customer->name }}</p>
            <p><strong>Email:</strong> {{ $order->customer->email }}</p>
            <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
            <p><strong>Status:</strong> 
                <span class="badge 
                    @if($order->status == 'pending') bg-warning 
                    @elseif($order->status == 'shipped') bg-info 
                    @else bg-success @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
            <p><strong>Placed At:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    <h4>Order Items</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No items found for this order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">← Back to Orders</a>
</div>
@endsection
