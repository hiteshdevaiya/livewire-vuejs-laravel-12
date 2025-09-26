<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Status;
use App\Notifications\LoggedOut;
use App\Rules\NormalizeSpaces;
use App\Scopes\LatestFirst;
use App\Traits\HasAppDateTime;
use App\Traits\HasCustomId;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Vite;
use Laravel\Scout\Searchable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements HasMedia, JWTSubject, HasLocalePreference, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasAppDateTime, HasFactory, InteractsWithMedia, Notifiable, SoftDeletes, HasCustomId, Searchable;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'custom_id',
        'name',
        'email',
        'email_verified_at',
        'password',
        'country_code',
        'phone',
        'phone_verified_at',
        'status',
        'email_notification',
        'text_notification',
        'timezone',
        'locale',
        'device_type',
        'device_token',
        'auth_token',
        'reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => Status::class
        ];
    }

    protected $appends = ['profile_picture'];
    public const CUSTOM_ID_PREFIX = 'USR';

    protected static function booted()
    {
        static::addGlobalScope(new LatestFirst);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function preferredLocale()
    {
        return $this->locale;
    }

    public function generateToken()
    {
        $token = auth('user')->tokenById($this->id);
        $this->makeJwtInvalidToken();
        $this->update(['auth_token' => $token]);
        return $token;
    }

    public function makeJwtInvalidToken()
    {
        if (!empty($this->last_session)) {
            try {
                JWTAuth::setToken(trim($this->last_session))->invalidate();
            } catch (JWTException $e) {
            }
        }
    }

    public function logOutCurrentDevice($device_token)
    {
        if ($device_token != null && $device_token != $this->device_token) {
            Notification::route('fcm', $device_token)->notify(new LoggedOut($device_token, "new_device"));
        }
    }

    public function inactiveNotification()
    {
        $this->notify(new LoggedOut($this->device_token, "inactive"));
    }

    public function deleteNotification()
    {
        $this->notify(new LoggedOut($this->device_token, "delete"));
    }

    public function routeNotificationForFcm()
    {
        return trim($this->device_token) ?: null;
    }

    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('user/profile-picture')->singleFile();
    }

    public function getProfilePictureAttribute()
    {
        return $this->getFirstMedia('user/profile-picture') ? $this->getFirstMedia('user/profile-picture')->getFullUrl() : $this->avatar;
    }

    public function getAvatarAttribute()
    {
        return $this->name ? 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=282828&background=FFCD05&size=512&format=png' : Vite::asset('resources/images/user.png');
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable')->userAddress();
    }

    public function scopeActive($query)
    {
        return $query->where('status', Status::ACTIVE->value);
    }

    public function getFullPhoneAttribute()
    {
        // return '+' . $this->country_code . ' ' . $this->phone;
        return $this->phone;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = NormalizeSpaces::sanitize($value);
    }
}
