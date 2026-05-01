<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class UserMenuMapping extends Model
{
    protected $table = 'user_menu_mappings';
    protected $connection = 'mysql';
    protected $guarded = [];

    // Cache duration in minutes
    const MENU_PATHS_CACHE_DURATION = 1440; // 24 hours
    const MENU_PATHS_CACHE_KEY_PREFIX = 'user_menu_paths_';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public static function getMenuIdsForUser(int $userId): array
    {
        return static::where('user_id', $userId)
            ->pluck('menu_id')
            ->toArray();
    }

    public static function getMenuPathsForUser(int $userId): array
    {
        $cacheKey = self::MENU_PATHS_CACHE_KEY_PREFIX . $userId;

        return Cache::remember($cacheKey, self::MENU_PATHS_CACHE_DURATION, function () use ($userId) {
            return static::where('user_id', $userId)
                ->join('menus', 'user_menu_mappings.menu_id', '=', 'menus.id')
                ->pluck('menus.path')
                ->toArray();
        });
    }

    // Clear cache when user menu mappings are updated
    public static function clearMenuPathsCache(int $userId): void
    {
        $cacheKey = self::MENU_PATHS_CACHE_KEY_PREFIX . $userId;
        Cache::forget($cacheKey);
    }
}
