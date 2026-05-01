<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

use App\Constants\AppConstants;
use App\Models\Role;
use App\Services\Helper;
use App\Models\Menu;
use App\Models\UserRoleMapping;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index()
    {
        return view('masters.role.index');
    }

    public function dataTable(Request $request)
    {
        try {
            $loggedInUser = Auth::user();
            
            // Get role IDs available for this client (if not admin)
            $roleIds = null;
            if ($loggedInUser->role_id != AppConstants::ADMIN_ROLE_ID) {
                $clientId = $loggedInUser->client_id;
                $roleIds = UserRoleMapping::where('client_id', $clientId)->pluck('role_id')->toArray();
            }

            $query = Role::whereNotIn('id', [AppConstants::ADMIN_ROLE_ID, AppConstants::CLIENT_ROLE_ID]);

            // Filter roles by client_id (unless admin)
            if ($roleIds !== null) {
                if (!empty($roleIds)) {
                    $query->whereIn('id', $roleIds);
                } else {
                    // No roles assigned to this client, return empty result
                    $query->whereRaw('1 = 0'); // Force empty result
                }
            }

            // Clone query for total count before adding search filter
            $recordsTotalQuery = clone $query;

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%");
                });
            }

            $recordsTotal = $recordsTotalQuery->count();

            $data = $query->skip($request->input('start'))
                ->take($request->input('length'))
                ->get();

            $recordsFiltered = $data->count();

            $formattedData = [];
            foreach ($data as $key => $role) {

                $roleJson = htmlspecialchars(json_encode([
                    'id' => $role->id,
                    'name' => $role->name,
                ]), ENT_QUOTES, 'UTF-8');

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button onclick="editRole(' . "'" . $roleJson . "'" . ')" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                </div>';
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'name' => $role->name,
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
        } catch (QueryException $qe) {
            return Helper::responseOnFailure(['message' => $qe->errorInfo[2]], 400);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }

    public function create(Request $request)
    {
        try {
        $request->validate([
            'name' => 'required|string|max:255',
            'client_id' => 'required'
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
            if(strtolower($request['name']) == 'admin' || strtolower($request['name']) == 'client' ){
                $errorMessage = 'This role is restricted to create';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 400);
                }
                return redirect()->back()->withErrors(['error' => $errorMessage]);
            }

            $role = Role::create([
                'name' => $request->input('name'),
                'status' => 1
            ]);

            UserRoleMapping::create([
                'client_id' => $request['client_id'],
                'role_id' => $role->id
            ]);

            $successMessage = 'Role created successfully';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'data' => $role
                ], 200);
            }
            return redirect()->back()->with('success', $successMessage);
        } catch (QueryException $qe) {
            $errorMessage = $qe->errorInfo[2] ?? 'Database error occurred';
            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnFailure(['message' => $errorMessage], 400);
            }
            return redirect()->back()->withErrors(['error' => $errorMessage]);
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnFailure(['message' => $errorMessage], 400);
            }
            return redirect()->back()->withErrors(['error' => $errorMessage]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $loggedInUser = Auth::user();
            $role = Role::find($id);

            if (!$role) {
                $errorMessage = 'Role not found';
                if ($request->expectsJson() || $request->ajax()) {
                    return Helper::responseOnFailure(['message' => $errorMessage], 404);
                }
                return redirect()->back()->withErrors(['error' => $errorMessage]);
            }

            // Access control: Non-admin users can only update roles from their own client
            if ($loggedInUser->role_id != AppConstants::ADMIN_ROLE_ID) {
                $clientId = $loggedInUser->client_id;
                $clientRoleIds = UserRoleMapping::where('client_id', $clientId)->pluck('role_id')->toArray();
                
                if (!in_array($role->id, $clientRoleIds)) {
                    $errorMessage = 'Unauthorized: You can only update roles from your own client';
                    if ($request->expectsJson() || $request->ajax()) {
                        return Helper::responseOnFailure(['message' => $errorMessage], 403);
                    }
                    return redirect()->back()->withErrors(['error' => $errorMessage]);
                }
            }

            // Prevent updating admin or client role names
            if (in_array($role->id, [AppConstants::ADMIN_ROLE_ID, AppConstants::CLIENT_ROLE_ID])) {
                $errorMessage = 'Cannot update admin or client role';
                if ($request->expectsJson() || $request->ajax()) {
                    return Helper::responseOnFailure(['message' => $errorMessage], 403);
                }
                return redirect()->back()->withErrors(['error' => $errorMessage]);
            }

            $role->name = $request->input('name');
            $role->save();

            $successMessage = 'Role updated successfully';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'data' => $role
                ]);
            }

            return redirect()->back()->with('success', $successMessage);
        } catch (QueryException $qe) {
            $errorMessage = $qe->errorInfo[2] ?? 'Database error occurred';
            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnFailure(['message' => $errorMessage], 400);
            }
            return redirect()->back()->withErrors(['error' => $errorMessage]);
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnFailure(['message' => $errorMessage], 400);
            }
            return redirect()->back()->withErrors(['error' => $errorMessage]);
        }
    }
}
