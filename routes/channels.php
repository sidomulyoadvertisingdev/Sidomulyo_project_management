<?php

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

Broadcast::channel('customer.{customerId}', function ($user, $customerId) {
    // implement your auth: contoh hanya user yang boleh akses
    return (bool) $user;
});

Broadcast::channel('admin-notifications', function () {
    return true; // Bisa dibatasi hanya untuk admin kalau mau
});

Broadcast::channel('order.{orderNumber}', function ($user, $orderNumber) {
    $order = \App\Models\Order::where('number', $orderNumber)->first();
    return $order && $order->user_id === $user->id;
});
