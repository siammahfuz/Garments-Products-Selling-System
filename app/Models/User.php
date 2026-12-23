<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'is_active', 'avatar'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function isAdmin(): bool { return in_array($this->role, ['admin', 'staff']); }
    public function isSuperAdmin(): bool { return $this->role === 'admin'; }
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class, 'role_user'); }
    public function addresses(): HasMany { return $this->hasMany(Address::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function wishlist(): HasOne { return $this->hasOne(Wishlist::class); }
    public function reviews(): HasMany { return $this->hasMany(ProductReview::class); }
    public function carts(): HasMany { return $this->hasMany(Cart::class); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class); }

    public function hasPermission(string $slug): bool
    {
        if ($this->isSuperAdmin()) return true;
        return $this->roles()->whereHas('permissions', fn ($q) => $q->where('slug', $slug))->exists();
    }
}
