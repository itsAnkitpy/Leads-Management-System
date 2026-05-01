<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use App\Models\Status;
use App\Models\StatusWorkflow;
use App\Services\Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatusController extends Controller
{
    public function index()
    {
        $statuses = Status::all();
        $workflows = StatusWorkflow::with(['parentStatus', 'childStatus'])->get();

        $statusWorkflows = [];
        foreach ($workflows as $workflow) {
            if ($workflow->parentStatus && $workflow->childStatus) {
                $parentName = $workflow->parentStatus->name;
                $childName = $workflow->childStatus->name;

                if (!isset($statusWorkflows[$parentName])) {
                    $statusWorkflows[$parentName] = [];
                }
                $statusWorkflows[$parentName][] = $childName;
            }
        }

        return view('masters.status.index', compact('statuses', 'statusWorkflows'));
    }

    public function dataTable(Request $request)
    {
        try {

            $query = Status::query();

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%");
                });
            }

            $data = $query->skip($request->input('start'))
            ->take($request->input('length'))
            ->get();
            
            $recordsTotal = Status::count();

            $recordsFiltered = $data->count();

            $formattedData = [];
            foreach ($data as $key => $status) {

                // Properly encode JSON for use in data attribute (safer than onclick)
                $statusData = [
                    'id' => $status->id,
                    'name' => $status->name,
                    'color' => $status->color
                ];
                
                // JSON encode and escape for HTML data attribute
                $statusJson = htmlspecialchars(json_encode($statusData), ENT_QUOTES, 'UTF-8');

                $color = null;

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button data-status="' . $statusJson . '" onclick="editStatus(this.getAttribute(\'data-status\'))" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button data-status="' . $statusJson . '" onclick="openWorkflowModal(this.getAttribute(\'data-status\'))" class="text-purple-600 hover:text-purple-800" title="Manage Status Mapping">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z"></path>
                        </svg>
                    </button>
                </div>';

                $colorBox = '<div style="width: 30px; height: 20px; border-radius: 4px; border: 1px solid #ccc; background-color: ' . $status->color . '; margin: auto;"></div>';
                
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'name' => $status->name,
                    'color' => $colorBox,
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
            return redirect()->back()->withErrors(['error' => $qe->errorInfo[2]]);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'color' => 'required'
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
            $dataToCreate = $request->only(['name','color']);

            $status = Status::create($dataToCreate);

            $successMessage = 'Status created successfully';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'data' => $status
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
        try {
            $request->validate([
                'name' => 'required|string',
                'color' => 'required'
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
            $dataToUpdate = $request->only(['name','color']);
            $status = Status::find($id);

            if (!$status) {
                $errorMessage = 'Status not found';
                if ($request->expectsJson() || $request->ajax()) {
                    return Helper::responseOnFailure(['message' => $errorMessage], 404);
                }
                return redirect()->back()->withErrors(['error' => $errorMessage]);
            }

            $status->update($dataToUpdate);

            $successMessage = 'Status updated successfully';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'data' => $status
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

    public function saveWorkflow(Request $request)
    {
        try {
            $request->validate([
                'parent_status_id' => 'required',
                'child_status_ids' => 'array',
                'child_status_ids.*' => 'integer',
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

        $parentId = $request->input('parent_status_id');
        $childIds = $request->input('child_status_ids', []);

        try {
            // First, remove all existing children for this parent
            StatusWorkflow::where('status_id', $parentId)->delete();

            // Then, add the new children
            if (!empty($childIds)) {
                $workflowsToInsert = [];
                foreach ($childIds as $childId) {
                    $workflowsToInsert[] = [
                        'status_id' => $parentId,
                        'access_status_id' => $childId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                StatusWorkflow::insert($workflowsToInsert);
            }

            $successMessage = 'Status Workflow saved successfully!';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage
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

    public function getWorkflows(Request $request)
    {
        try {
            $workflows = StatusWorkflow::with(['parentStatus', 'childStatus'])->get();

            $statusWorkflows = [];
            foreach ($workflows as $workflow) {
                if ($workflow->parentStatus && $workflow->childStatus) {
                    $parentName = $workflow->parentStatus->name;
                    $childName = $workflow->childStatus->name;

                    if (!isset($statusWorkflows[$parentName])) {
                        $statusWorkflows[$parentName] = [];
                    }
                    $statusWorkflows[$parentName][] = $childName;
                }
            }

            return Helper::responseOnSuccess(['message' => 'Workflows fetched successfully', 'data' => $statusWorkflows, 'method' => 'GET']);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }
}