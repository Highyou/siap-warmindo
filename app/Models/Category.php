<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'order'
    ];

    // Relationship: Category belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Category has many menus
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
