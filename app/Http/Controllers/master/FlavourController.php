<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\Flavour;
use Exception;
use Illuminate\Http\Request;


class FlavourController extends Controller
{
    public function index()
    {
        return view('masters.flavour.index');
    }

    public function dataTable(Request $request)
    {
        try {
            $query = Flavour::query();

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%")
                          ->orWhere('code', 'LIKE', "%$searchValue%");
                });
            }

            $totalRecords = $query->count();

            $data = $query->skip($request->input('start'))
                         ->take($request->input('length'))
                         ->get();

            $formattedData = [];
            foreach ($data as $key => $flavour) {
                $flavourData = [
                    'id' => $flavour->id,
                    'name' => $flavour->name,
                    'code' => $flavour->code,
                    'description' => $flavour->description
                ];

                $flavourJson = htmlspecialchars(json_encode($flavourData), ENT_QUOTES, 'UTF-8');

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button onclick="editFlavour(' . "'" . $flavourJson . "'" . ')" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                </div>';
                
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'name' => $flavour->name,
                    'code' => $flavour->code,
                    'action' => $actionColumn,
                ];
            }

            $response = [
                'draw' => $request->input('draw'),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $formattedData,
            ];

            return response()->json($response);

        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'code' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            Flavour::create($request->only(['name', 'code', 'description']));
            
            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Flavour created successfully',
                    'data' => null
                ]);
            }
            
            return redirect()->back()->with('success', 'Flavour created successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        } catch (Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'code' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            $flavour = Flavour::findOrFail($id);
            $flavour->update($request->only(['name', 'code', 'description']));
            
            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Flavour updated successfully',
                    'data' => null
                ]);
            }
            
            return redirect()->back()->with('success', 'Flavour updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($e->errors());
        } catch (Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}