<?php

namespace App\Models;

use App\Scopes\LatestFirst;
use App\Traits\HasAppDateTime;
use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    use HasAppDateTime;
    /**
     *  returns the url for the notification
     */

    protected static function booted()
    {
        static::addGlobalScope(new LatestFirst);
    }
}
