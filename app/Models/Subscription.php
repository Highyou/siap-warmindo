<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'status',
        'trial_ends_at',
        'started_at',
        'ends_at'
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'started_at' => 'datetime',
        'ends_at' => 'datetime'
    ];

    // Relationship: Subscription belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Subscription belongs to plan
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    // Check if subscription is active
    public function isActive()
    {
        return $this->status === 'active' && $this->ends_at > now();
    }

    // Check if in trial period
    public function isInTrial()
    {
        return $this->status === 'trial' && $this->trial_ends_at > now();
    }
}
