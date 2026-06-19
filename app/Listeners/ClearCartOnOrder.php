<?php

namespace App\Listeners;

use App\Events\OrderPlaced;

class ClearCartOnOrder
{
    public function handle(OrderPlaced $event): void
    {
        $user = $event->order->user;
        if ($user && $user->cart) {
            $user->cart->items()->delete();
            $user->cart->delete();
        }
    }
}
