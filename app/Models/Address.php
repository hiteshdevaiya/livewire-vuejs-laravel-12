<?php

namespace App\Models;

use App\Scopes\LatestFirst;
use App\Traits\HasAppDateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes, HasAppDateTime;

    protected $fillable = [
        'addressable_type',
        'addressable_id',
        'order_id',
        'type',
        'address_name',
        'postal_code',
        'address',
        'state',
        'city',
        'country',
        'latitude',
        'longitude',
        'is_default',
    ];

    const TYPES = [
        'home' => 'Home',
        'office' => 'Office',
        'other' => 'Other'
    ];

    protected static function booted()
    {
        static::addGlobalScope(new LatestFirst);
    }

    public function addressable()
    {
        return $this->morphTo();
    }

    public function scopeUserAddress($query)
    {
        return $query->whereNull('order_id');
    }

    public function getFullAddressAttribute(): string
    {
        $parts = [
            $this->address,
            $this->city,
            $this->state,
            $this->country,
            $this->postal_code,
        ];

        return implode(', ', array_filter($parts));
    }
}
