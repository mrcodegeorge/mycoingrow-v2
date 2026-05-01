<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'account_type',
        'account_id',
        'type',
        'amount',
        'balance_after',
        'description',
        'category',
        'ip_address',
        'user_agent',
        'action_source',
    ];

    protected $casts = [
        'amount' => 'float',
        'balance_after' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
