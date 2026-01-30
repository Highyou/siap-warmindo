<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'payment_method',
        'status',
        'notes',
        'completed_at'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'completed_at' => 'datetime'
    ];

    // Relationship: Order belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Order has many order items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Generate unique order number
    public static function generateOrderNumber()
    {
        $date = now()->format('Ymd');
        $lastOrder = self::whereDate('created_at', today())->latest()->first();
        $number = $lastOrder ? intval(substr($lastOrder->order_number, -3)) + 1 : 1;

        return $date . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
