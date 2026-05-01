<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id',
        'theme_preference',
        'smart_mode_enabled',
        'notification_settings',
    ];

    protected $casts = [
        'smart_mode_enabled' => 'boolean',
        'notification_settings' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
