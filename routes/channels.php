<?php

use App\Models\Order;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/


Broadcast::channel('orders.{orderId}', function ($user, $orderId) {
    $order = Order::find($orderId);
    return $order && (int)$order->customer_id === (int)$user->id;
});

//Presence channel (customers visible in admin dashboard)
Broadcast::channel('presence.customers', function ($user) {
    return ['id' => $user->id, 'name' => $user->name];
});

// Everyone authenticated as customer can join the presence channel
Broadcast::channel('presence.customers', function ($user) {
    return ['id' => $user->id, 'name' => $user->name];
});
