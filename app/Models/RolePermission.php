<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permissions';

    protected $fillable = [
        'role',
        'permission_id',
    ];

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }

    /** Returns array of permission_ids active for a role */
    public static function getFor($role): array
    {
        return self::where('role', $role)->pluck('permission_id')->toArray();
    }

    /** Check if a specific permission name is active for a role */
    public static function roleHas(string $role, string $permName): bool
    {
        $perm = Permission::where('name', $permName)->first();
        if (!$perm) return true; // if not configured, allow by default
        return self::where('role', $role)->where('permission_id', $perm->id)->exists();
    }
}