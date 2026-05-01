<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use App\Models\UserMenuMapping;
use App\Models\Menu;
use App\Models\User;
use App\Services\Helper;
use App\Constants\AppConstants;

class MenuController extends Controller
{

    public function getUserMenu(Request $request)
    {
        try {
            $user = Auth::User();
            $menus = null;
            if ($user->role_id == 1) {
                $menus = Menu::all()->groupBy('master');
            } else {
                $userMenus = UserMenuMapping::getMenuIdsForUser($user->id);
                $menus = Menu::whereIn('id', $userMenus)->get()->groupBy('master');
            }
            return Helper::responseOnSuccess(['message' => 'Menus fetched successfully', 'data' => $menus, 'method' => 'GET']);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }

    public function saveMenuConfig(Request $request)
    {
        $request->validate([
            'userId' => 'required',
        ]);

        try {
            $loggedInUser = Auth::user();
            $targetUserId = $request['userId'];
            
            // Find the target user
            $targetUser = User::find($targetUserId);
            
            if (!$targetUser) {
                $errorMessage = 'User not found';
                if ($request->wantsJson() || $request->ajax()) {
                    return Helper::responseOnFailure(['message' => $errorMessage], 404);
                }
                return redirect()->back()->withErrors(['error' => $errorMessage]);
            }
            
            // Access control: Verify user belongs to same client (unless admin)
            if ($loggedInUser->role_id != AppConstants::ADMIN_ROLE_ID) {
                // Non-admin users can only configure menu access for users from their own client
                if ($targetUser->client_id != $loggedInUser->client_id) {
                    $errorMessage = 'Unauthorized: You can only configure menu access for users from your own client';
                    if ($request->wantsJson() || $request->ajax()) {
                        return Helper::responseOnFailure(['message' => $errorMessage], 403);
                    }
                    return redirect()->back()->withErrors(['error' => $errorMessage]);
                }
                
                // Prevent configuring menu access for admin or client role users
                if (in_array($targetUser->role_id, [AppConstants::ADMIN_ROLE_ID, AppConstants::CLIENT_ROLE_ID])) {
                    $errorMessage = 'Cannot configure menu access for admin or client users';
                    if ($request->wantsJson() || $request->ajax()) {
                        return Helper::responseOnFailure(['message' => $errorMessage], 403);
                    }
                    return redirect()->back()->withErrors(['error' => $errorMessage]);
                }
                
                // Verify that all menu IDs being assigned are available to the client
                $clientId = $loggedInUser->client_id;
                $clientUserId = User::where('client_id', $clientId)
                    ->where('role_id', AppConstants::CLIENT_ROLE_ID)
                    ->value('id');
                
                if ($clientUserId) {
                    $clientMenuIds = UserMenuMapping::getMenuIdsForUser($clientUserId);
                    $menuIds = $request->input('menuIds', []);
                    
                    // Check if all menu IDs are in the client's available menus
                    $invalidMenuIds = array_diff($menuIds, $clientMenuIds);
                    if (!empty($invalidMenuIds)) {
                        $errorMessage = 'Some selected menus are not available for your client';
                        if ($request->wantsJson() || $request->ajax()) {
                            return Helper::responseOnFailure(['message' => $errorMessage], 403);
                        }
                        return redirect()->back()->withErrors(['error' => $errorMessage]);
                    }
                }
            }
            
            $menuIds = $request->input('menuIds', []);

            UserMenuMapping::where('user_id', $targetUserId)->delete();

            foreach ($menuIds as $menuId) {
                UserMenuMapping::create([
                    'user_id' => $targetUserId,
                    'menu_id' => $menuId,
                ]);
            }

            UserMenuMapping::clearMenuPathsCache($targetUserId);
            
            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax()) {
                return Helper::responseOnSuccess([
                    'message' => 'Menu configuration saved successfully',
                    'data' => null,
                    'method' => 'POST'
                ]);
            }
            
            return redirect()->back()->with('success', 'Config saved successfully');
        } catch (Exception $e) {
            Log::error('Error saving menu configuration: ' . $e->getMessage());
            
            // Return JSON error for AJAX requests
            if ($request->wantsJson() || $request->ajax()) {
                return Helper::responseOnFailure([
                    'message' => $e->getMessage()
                ], 400);
            }
            
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function index()
    {
        return view('masters.menu.index');
    }

    public function dataTable(Request $request)
    {
        try {
            $query = Menu::query();

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%")
                        ->orWhere('master', 'LIKE', "%$searchValue%")
                        ->orWhere('path', 'LIKE', "%$searchValue%");
                });
            }

            $data = $query->skip($request->input('start'))
                ->take($request->input('length'))
                ->get();

            $recordsTotal = Menu::count();

            $recordsFiltered = $data->count();

            $formattedData = [];
            foreach ($data as $key => $menu) {

                // Properly encode JSON for use in data attribute (safer than onclick)
                $menuData = [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'master' => $menu->master,
                    'path' => $menu->path,
                    'icon' => $menu->icon,
                ];
                
                // JSON encode and escape for HTML data attribute (use ENT_QUOTES to escape both single and double quotes)
                $menuJson = htmlspecialchars(json_encode($menuData), ENT_QUOTES, 'UTF-8');

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button data-menu="' . $menuJson . '" onclick="editMenu(this.getAttribute(\'data-menu\'))" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                </div>';
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'name' => $menu->name,
                    'master' => $menu->master,
                    'path' => $menu->path,
                    'action' => $actionColumn,
                ];
            }
            $response = [
                'draw' => $request->input('draw'),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $formattedData,
            ];
            return response()->json($response);
        } catch (Exception $e) {
            Log::error('Error fetching menu data :- ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'master' => 'required|string',
                'path' => 'required|string',
                'icon' => 'required'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        try {
            $dataToCreate = $request->only(['name', 'master', 'path','icon']);

            $menu = Menu::create($dataToCreate);

            $successMessage = 'Menu saved successfully';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'data' => $menu
                ], 200);
            }
            return redirect()->back()->with('success', $successMessage);
        } catch (Exception $e) {
            Log::error('Error creating menu :- ' . $e->getMessage());
            $errorMessage = $e->getMessage();
            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnFailure(['message' => $errorMessage], 400);
            }
            return redirect()->back()->withErrors(['error' => $errorMessage]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'master' => 'required|string',
                'path' => 'required|string',
                'icon' => 'required'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        }

        try {
            $dataToUpdate = $request->only(['name', 'master', 'path','icon']);

            $menu = Menu::find($id);

            if (!$menu) {
                $errorMessage = 'Menu not found';
                if ($request->expectsJson() || $request->ajax()) {
                    return Helper::responseOnFailure(['message' => $errorMessage], 404);
                }
                return redirect()->back()->withErrors(['error' => $errorMessage]);
            }

            $menu->update($dataToUpdate);

            $successMessage = 'Menu updated successfully';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'data' => $menu
                ], 200);
            }
            return redirect()->back()->with('success', $successMessage);
        } catch (Exception $e) {
            Log::error('Error updating menu :- ' . $e->getMessage());
            $errorMessage = $e->getMessage();
            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnFailure(['message' => $errorMessage], 400);
            }
            return redirect()->back()->withErrors(['error' => $errorMessage]);
        }
    }

    public function getMenus(Request $request)
    {
        try {
            $loggedInUser = Auth::user();
            $menus = null;
            
            // Admin can see all menus
            if ($loggedInUser->role_id == AppConstants::ADMIN_ROLE_ID) {
                $menus = Menu::all();
            } else {
                // For clients, only show menus that are available to their client user
                $clientId = $loggedInUser->client_id;
                $clientUserId = User::where('client_id', $clientId)
                    ->where('role_id', AppConstants::CLIENT_ROLE_ID)
                    ->value('id');
                
                if ($clientUserId) {
                    $clientMenuIds = UserMenuMapping::getMenuIdsForUser($clientUserId);
                    $menus = Menu::whereIn('id', $clientMenuIds)->get();
                } else {
                    $menus = collect(); // No client user found, return empty collection
                }
            }
            
            return Helper::responseOnSuccess(['message' => 'Menus fetched successfully', 'data' => $menus, 'method' => 'GET']);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }
}
