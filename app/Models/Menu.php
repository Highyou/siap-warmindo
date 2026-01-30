<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'price',
        'description',
        'image',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    // Relationship: Menu belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Menu belongs to category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship: Menu has many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
