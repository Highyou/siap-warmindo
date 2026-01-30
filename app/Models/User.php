<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Subscription;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'bio',
        'warmindo_name',
        'warmindo_location',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    // Relationship: User has many subscriptions
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    // Get active subscription
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest();
    }

    // Relationship: User has many categories
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    // Relationship: User has many menus
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    // Relationship: User has many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Relationship: User has many payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Check if user has active subscription
    public function hasActiveSubscription()
    {
        return $this->activeSubscription()->exists();
    }

    // Check if user is in trial
    public function isInTrial()
    {
        return $this->subscriptions()
            ->where('status', 'trial')
            ->where('trial_ends_at', '>', now())
            ->exists();
    }
}
