<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'order_id',
        'amount',
        'status',
        'payment_type',
        'transaction_id',
        'midtrans_response',
        'paid_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'midtrans_response' => 'array',
        'paid_at' => 'datetime'
    ];

    // Relationship: Payment belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Payment belongs to plan
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
