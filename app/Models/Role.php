<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = ['role_name'];

    // One Role → many RolePermission (pivot entries)
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class);
    }

    // Many-to-Many: Roles ↔ Permissions (via role_permissions pivot)
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
            ->withPivot('description');
    }
}
