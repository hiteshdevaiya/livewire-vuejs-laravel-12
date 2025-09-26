<?php

namespace App\Listeners;

use App\Events\ProductEventLogged;
use App\Models\ProductLog;

class LogProductEvent
{
    public function handle(ProductEventLogged $event): void
    {
        $exists = ProductLog::where('product_id', $event->productId)
            ->where('event', $event->event)
            ->exists();

        if (!$exists) {
            ProductLog::create([
                'product_id' => $event->productId,
                'user_id' => $event->userId,
                'event' => $event->event,
                'description' => $event->description,
                'metadata' => $event->metadata,
            ]);
        }
    }
}
