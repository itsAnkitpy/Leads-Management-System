<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\FormConfig;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

use App\Models\Menu;
use App\Services\Helper;

class FormConfigController extends Controller
{
    public function index()
    {
        $menuIds = FormConfig::distinct()->pluck('menu_id');
        $menus = Menu::whereNotIn('id',$menuIds)->get();
        $allMenus = Menu::all();
        return view('masters.form-config.index',compact('menus','allMenus'));
    }

    public function dataTable(Request $request)
    {
        try{
            $menuIds = FormConfig::groupBy('menu_id')->pluck('menu_id');

            $query = Menu::whereIn('id', $menuIds);

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%");
                });
            }

            $data = $query->skip($request->input('start'))
                ->take($request->input('length'))
                ->orderBy('id', 'desc')
                ->get();

            $recordsTotal = FormConfig::groupBy('menu_id')->count();

            $recordsFiltered = $data->count();

            $formattedData = [];
            foreach ($data as $key => $menu) {
                $formType = FormConfig::where('menu_id', $menu->id)->pluck('form_type');
                
                $configData = [
                    'id' => $key + 1 + $request->input('start'),
                    'menu_id' => $menu->id,
                    'form_type' => $formType,
                ];
                $configJson = htmlspecialchars(json_encode($configData), ENT_QUOTES, 'UTF-8');

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button data-config="' . $configJson . '" onclick="editFormConfig(this.getAttribute(\'data-config\'))" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                </div>';
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'menu' => $menu->name,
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
                'menu_id' => 'required',
                'form_types' => 'array',
                'form_types.*' => 'string',
            ]);

            if (!empty($request['form_types'])) {
                $dataToUpdate = [];
                foreach ($request['form_types'] as $type) {
                    $dataToUpdate[] = [
                        'menu_id' => $request['menu_id'],
                        'form_type' => $type,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                FormConfig::insert($dataToUpdate);
            }

            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnSuccess([
                    'message' => 'Form config saved successfully',
                    'data' => null,
                    'method' => 'POST'
                ]);
            }

            return redirect()->back()->with('success', 'Form config saved successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'status_code' => 422,
                    'method' => 'POST',
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                    'data' => null
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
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
                'menu_id' => 'required',
                'form_types' => 'array',
                'form_types.*' => 'string',
            ]);

            FormConfig::where('menu_id', $request['menu_id'])->delete();

            if (!empty($request['form_types'])) {
                $dataToUpdate = [];
                foreach ($request['form_types'] as $type) {
                    $dataToUpdate[] = [
                        'menu_id' => $request['menu_id'],
                        'form_type' => $type,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                FormConfig::insert($dataToUpdate);
            }

            if ($request->expectsJson() || $request->ajax()) {
                return Helper::responseOnSuccess([
                    'message' => 'Form config updated successfully',
                    'data' => null,
                    'method' => 'PUT'
                ]);
            }

            return redirect()->back()->with('success', 'Form config updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'status_code' => 422,
                    'method' => 'PUT',
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                    'data' => null
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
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

    public function getFormConfigsForClient(Request $request)
    {
        try {
            // Get all form configs with their menu information
            $formConfigs = FormConfig::with('Menu')->get();
            
            // Group by menu and include menu details
            $grouped = [];
            foreach ($formConfigs as $config) {
                if ($config->Menu) {
                    $menuName = $config->Menu->name;
                    $menuId = $config->Menu->id;
                    $menuPath = $config->Menu->path;
                    $menuMaster = $config->Menu->master;
                    
                    if (!isset($grouped[$menuName])) {
                        $grouped[$menuName] = [
                            'menu_id' => $menuId,
                            'menu_name' => $menuName,
                            'menu_path' => $menuPath,
                            'menu_master' => $menuMaster,
                            'form_types' => []
                        ];
                    }
                    
                    $grouped[$menuName]['form_types'][] = $config->form_type;
                }
            }
            
            // Convert to array format
            $result = array_values($grouped);
            
            return Helper::responseOnSuccess([
                'message' => 'Form configs fetched successfully',
                'data' => $result,
                'method' => 'GET'
            ]);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }
}
