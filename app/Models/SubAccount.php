<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubAccount extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'balance',
        'target_amount',
        'is_locked',
        'split_percentage',
        'target_date',
        'type',
        'projected_completion_date',
        'velocity_score',
        'risk_level',
        'unlock_at',
    ];

    protected $casts = [
        'is_locked' => 'boolean',
        'balance' => 'float',
        'target_amount' => 'float',
        'split_percentage' => 'float',
        'target_date' => 'date',
        'projected_completion_date' => 'date',
        'velocity_score' => 'float',
        'unlock_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
