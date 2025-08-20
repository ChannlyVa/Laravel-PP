<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\PermissionGroup;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $fillable = [
        'permission_name',
        'slug',
        'permission_group',
        'description',
    ];
    protected $casts = [
        'permission_group' => PermissionGroup::class,
    ];
}
