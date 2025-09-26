<?php

namespace App\Enums;

enum InvoiceType: string
{
case ORDER = 'order';

    public function label()
    {
        return match ($this) {
            static::ORDER => 'Order',
        };
    }
}
