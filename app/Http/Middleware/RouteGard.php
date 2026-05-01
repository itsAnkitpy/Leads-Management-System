<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Menu;
use App\Models\UserMenuMapping;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Constants\AppConstants;

class RouteGard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user_id = Auth::User()->id;
        if ($user_id == AppConstants::ADMIN_ID) {
            return $next($request);
        }

        // Allow routes needed for user menu configuration (clients need to configure menu access for their users)
        // Note: /save/menu/config is in web.php under 'auth' only, so it doesn't go through this middleware
        $allowedPaths = [
            '/api/menus',
        ];
        
        $currentPath = '/' . $request->path();
        
        // Check if current path matches any allowed paths
        foreach ($allowedPaths as $allowedPath) {
            if (Str::startsWith($currentPath, $allowedPath)) {
                return $next($request);
            }
        }

        $allMenus = UserMenuMapping::getMenuPathsForUser($user_id);
        $allMenus[] = '/home';

        if (Str::contains($currentPath, $allMenus)) {
            return $next($request);
        }
        abort(403, 'Unauthorized route access.');
    }
}
