<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // Make sure this exists in your DB if using single-role logic
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // One user belongs to one role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Get permissions through role
    public function permissions()
    {
        return $this->role ? $this->role->permissions() : collect();
    }

    // Helper method to check permission by slug
    public function hasPermission(string $slug): bool
    {
        return $this->permissions()->where('slug', $slug)->exists();
    }

    // Helper method to check if user has a role
    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->role_name === $roleName;
    }

    // Articles authored by the user
    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
