<?php

namespace App\Models;

use App\Enums\Status;
use App\Rules\NormalizeSpaces;
use App\Scopes\LatestFirst;
use App\Traits\HasAppDateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Twilio\Rest\Preview\Marketplace\AvailableAddOnList;

class Banner extends Model implements HasMedia
{
    use HasAppDateTime, HasFactory, InteractsWithMedia, HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'url',
        'type',
        'status',
    ];

    const TYPES = [
        'common' => 'Common page'
    ];

    /**
     *  returns the user app menu links
     */
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'status' => Status::class
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new LatestFirst);
    }

    public function scopeCommonPage($query)
    {
        return $query->where('type', 'common');
    }

    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = NormalizeSpaces::sanitize($value);
    }

    /**
     * returns the file if found
     */
    public function getImageAttribute()
    {
        return $this->getFirstMedia('image/banner') ? $this->getFirstMedia('image/banner')->getFullUrl() : null;
    }
}
