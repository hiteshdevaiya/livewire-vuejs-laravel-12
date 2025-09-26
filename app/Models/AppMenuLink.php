<?php

namespace App\Models;

use App\Traits\HasAppDateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Twilio\Rest\Preview\Marketplace\AvailableAddOnList;

class AppMenuLink extends Model implements HasMedia
{
    use HasAppDateTime, HasFactory, InteractsWithMedia, HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'key',
        'for',
        'type',
        'title',
        'value',
    ];

    public $translatable = ['title', 'value'];

    const ABOUT_US = 'about_us';
    const TERMS_CONDITIONS = 'terms_and_conditions';
    const PRIVACY_POLICY = 'privacy_policy';

    const AVAILABLE_TYPE = [
        'ckeditor' => 'Editor',
        'normal' => 'Normal',
        'file' => 'File'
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
        ];
    }

    public function scopeUser($query)
    {
        return $query->where('for', 'user');
    }

    /**
     * get the generated link for the
     */
    public function getGeneratedLinkAttribute()
    {
        return $this->type == 'file' ? $this->file : route('menu.webview', $this->id);
    }
}
