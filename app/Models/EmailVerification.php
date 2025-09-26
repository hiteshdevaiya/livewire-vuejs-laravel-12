<?php

namespace App\Models;

use App\Traits\HasAppDateTime;
use Illuminate\Database\Eloquent\Model;


class EmailVerification extends Model {
    use HasAppDateTime;
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['email', 'otp'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
