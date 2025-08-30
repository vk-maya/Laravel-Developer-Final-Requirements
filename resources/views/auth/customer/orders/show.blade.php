@extends('auth.customer.layouts.customer')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">Order Details</h2>

        <!-- Order Information -->
        <div class="card mb-4">
            <div class="card-header">
                Order #{{ $order->id }}
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> <span id="order-status-badge"
                        class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                <p>
                <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                <p><strong>Placed At:</strong> {{ $order->created_at->format('d M Y, H:i A') }}</p>
            </div>
        </div>

        <!-- Order Items -->
        <h4 class="mb-3">Items</h4>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary mt-3">
        Back to Orders
    </a> --}}
    </div>
@endsection
@push('scripts')
    <script>
        const orderId = @json($order->id);

        window.Echo.private(`orders.${orderId}`)
            .listen('.OrderStatusUpdated', (e) => {
                // Update DOM
                const badge = document.getElementById('order-status-badge');
                if (badge) {
                    badge.textContent = e.status.charAt(0).toUpperCase() + e.status.slice(1);
                    badge.className = 'badge ' + (e.status === 'pending' ? 'bg-warning' :
                        e.status === 'shipped' ? 'bg-info' : 'bg-success');
                }
                // Optional toast
                if (window.bootstrap) {
                    // your toast code
                } else {
                    alert(`Order #${e.order_id} is now ${e.status}`);
                }
            });
    </script>
@endpush
