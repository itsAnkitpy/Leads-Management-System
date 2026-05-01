<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\Role;
use App\Models\User;
use App\Constants\AppConstants;
use App\Models\Menu;
use App\Models\UserMenuMapping;
use App\Models\UserRoleMapping;

class UserController extends Controller
{

    public function index()
    {
        $loginedInUserRoleId = Auth::user()->role_id;

        $clientId = Auth::user()->client_id;
        $clientRoleId = AppConstants::CLIENT_ROLE_ID;
        $roleIds = null;

        $clientUserId = User::where('client_id', $clientId)->where('role_id', $clientRoleId)->value('id');
        if ($clientUserId) {
            $menuIds = UserMenuMapping::getMenuIdsForUser($clientUserId);
            $roleIds = UserRoleMapping::where('client_id', $clientId)->pluck('role_id')->toArray();

            $menus = Menu::whereIn('id', $menuIds)->get()->groupBy('master');
        } else {
            $menus = collect();
            $roleIds = []; // Ensure empty array instead of null
        }

        $roles = ($loginedInUserRoleId == AppConstants::ADMIN_ROLE_ID)
            ? Role::getAdminRoleList()
            : Role::getUserRoleList($roleIds ?? []);

        return view('masters.user.index', compact('roles', 'menus'));
    }

    public function dataTable(Request $request)
    {
        try {
            $query = User::whereNotIn('role_id', [AppConstants::ADMIN_ROLE_ID, AppConstants::CLIENT_ROLE_ID])->where('client_id',Auth::user()->client_id);

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%")
                        ->orWhereHas('Role', function ($q) use ($searchValue) {
                            $q->where('name', 'LIKE', "%$searchValue%");
                        });
                });
            }

            $data = $query->skip($request->input('start'))
                ->take($request->input('length'))
                ->get();

            $recordsTotal = User::count();

            $recordsFiltered = $data->count();

            $formattedData = [];
            foreach ($data as $key => $user) {

                $userJson = htmlspecialchars(json_encode([
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                ]), ENT_QUOTES, 'UTF-8');

                $menuIds = UserMenuMapping::getMenuIdsForUser($user->id);

                $clientCofig = htmlspecialchars(json_encode([
                    'id' => $user->id,
                    'menuIds' => $menuIds,
                ]), ENT_QUOTES, 'UTF-8');

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button onclick="editUser(' . "'" . $userJson . "'" . ')" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button onclick="openUserConfig(' . "'" .  $clientCofig . "'" . ')" class="text-purple-600 hover:text-purple-800" title="User Config">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </button>
                </div>';
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'role' => $user->Role->name,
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
            Log::error('Error fetching user data :- ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'role_id' => 'required',
        ]);

        try {
            $loggedInUserClientId = Auth::user()->client_id;

            $dataToCreate = $request->only(['name', 'email', 'phone', 'role_id']);
            $dataToCreate['client_id'] = $loggedInUserClientId;

            if ($request['password']) {
                $dataToCreate['password'] = Hash::make($request['password']);
            }

            User::create($dataToCreate);

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User created successfully'
                ]);
            }

            return redirect()->route('users.index')->with('success', 'User created successfully');
        } catch (Exception $e) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'role_id' => 'required',
        ]);

        try {
            $dataToUpdate = $request->only(['name', 'email', 'phone', 'role_id']);

            if ($request['password']) {
                $dataToUpdate['password'] = Hash::make($request['password']);
            }

            $user = User::find($id);

            if (!$user) {
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User not found'
                    ], 404);
                }
                return redirect()->back()->withErrors(['error' => 'User not found']);
            }

            // Access control: Only allow updating users from the same client (unless admin)
            $loggedInUser = Auth::user();
            $isAdmin = $loggedInUser->role_id == AppConstants::ADMIN_ROLE_ID;
            
            // Prevent editing admin or client role users
            if (in_array($user->role_id, [AppConstants::ADMIN_ROLE_ID, AppConstants::CLIENT_ROLE_ID])) {
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot edit admin or client users'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Cannot edit admin or client users']);
            }

            // Non-admin users can only edit users from their own client
            if (!$isAdmin && $user->client_id != $loggedInUser->client_id) {
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized: You can only edit users from your own client'
                    ], 403);
                }
                return redirect()->back()->withErrors(['error' => 'Unauthorized: You can only edit users from your own client']);
            }

            $user->update($dataToUpdate);

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User updated successfully'
                ]);
            }

            return redirect()->route('users.index')->with('success', 'User updated successfully');
        } catch (Exception $e) {
            Log::error('Error updating user :- ' . $e->getMessage());
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
