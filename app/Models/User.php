<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','mobile','office_number','password','role'];

    protected $hidden   = ['password','remember_token'];

    protected $casts    = ['password' => 'hashed'];

    public function username(): string { return 'mobile'; }

    // Relations
    public function orders() { return $this->hasMany(Order::class); }
    public function suggestions() { return $this->hasMany(Suggestion::class); }
    public function firstViewedOrders() { return $this->hasMany(Order::class, 'first_viewed_by'); }
    public function firstViewedSuggestions() { return $this->hasMany(Suggestion::class, 'first_viewed_by'); }

    // Helpers
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isUser(): bool { return $this->role === 'user'; }
}
