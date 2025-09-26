<?php

namespace App\Models;

use App\Enums\InvoiceType;
use App\Enums\SupportFeesType;
use App\Rules\NormalizeSpaces;
use App\Scopes\LatestFirst;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class InvoiceTemplate extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'name',
        'support_fee_type',
        'support_fee_value',
        'type',
        'canvas_data',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'support_fee_type' => SupportFeesType::class,
        'canvas_data' => 'array',
        'type' => InvoiceType::class,
        // 'support_fee_value' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new LatestFirst);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('invoice-preview')->singleFile();
    }

    public function getDisplayValueAttribute()
    {
        return match ($this->support_fee_type) {
            SupportFeesType::FIXED => config('constant.currency_code') . ' ' . $this->support_fee_value,
            SupportFeesType::PERCENTAGE => $this->support_fee_value . '%',
        };
    }

    public function getInvoicePreviewAttribute()
    {
        return $this->getFirstMedia('invoice-preview') ? $this->getFirstMedia('invoice-preview')->getFullUrl() : null;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = NormalizeSpaces::sanitize($value);
    }
}
