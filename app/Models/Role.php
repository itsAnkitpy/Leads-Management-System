<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;

class Role extends Model
{
    const ADMIN_ROLE_ID = 1;
    const CLIENT_ROLE_ID = 2;

    use HasFactory;

    protected $table = 'roles';
    protected $connection = 'mysql';
    protected $guarded = [];

    // Cache duration in seconds (24 hours)
    const CACHE_TTL = 86400;

    const CACHE_KEY_ADMIN_ROLES = 'roles:admin_list';
    const CACHE_KEY_USER_ROLES = 'roles:user_list';

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = strtoupper($value);
    }

    public static function getAdminRoleList()
    {
        return Cache::remember(self::CACHE_KEY_ADMIN_ROLES, self::CACHE_TTL, function () {
            return (new static)->where('id', '!=', self::ADMIN_ROLE_ID)->get();
        });
    }

    public static function getUserRoleList($ids)
    {
        // Handle empty or null IDs
        if (empty($ids)) {
            return collect();
        }
        
        // Create a unique cache key based on sorted role IDs to avoid cross-client cache issues
        // Sort a copy to avoid modifying the original array
        $sortedIds = array_values($ids); // Create a new array with re-indexed values
        sort($sortedIds);
        $cacheKey = self::CACHE_KEY_USER_ROLES . ':' . md5(implode(',', $sortedIds));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($ids) {
            return (new static)->whereIn('id', $ids)->get();
        });
    }

    protected static function booted()
    {
        static::saved(function ($role) {
            static::refreshAllRoleCaches();
        });

        static::deleted(function ($role) {
            static::refreshAllRoleCaches();
        });
    }

    public static function refreshAllRoleCaches($roleIds = [])
    {
        // Clear admin role cache
        Cache::forget(self::CACHE_KEY_ADMIN_ROLES);
        
        // Note: We can't easily clear all user role caches as they're keyed by role IDs
        // Individual caches will expire after TTL or can be manually cleared
        // If needed, you could use Cache tags or a pattern-based cache clearing mechanism

        // Warm up the admin role cache
        self::getAdminRoleList();
        
        // Warm up user role cache for specific role IDs if provided
        if (!empty($roleIds)) {
            self::getUserRoleList($roleIds);
        }
    }

    public static function create(array $attributes = [])
    {
        $role = static::query()->create($attributes);
        static::refreshAllRoleCaches();
        return $role;
    }
}
