<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Actions\ClientActions\CreateClient;
use App\Models\Role;
use App\Models\Client;
use App\Models\ClientConfig;
use App\Models\FormConfig;
use App\Models\User;
use App\Models\UserMenuMapping;
use App\Services\Helper;
use App\Models\Menu;


class ClientController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $menus = Menu::all()->groupBy('master');
        $formConfig = FormConfig::all()->groupBy(function ($item) { return optional($item->Menu)->name; })->toArray();
        return view('masters.client.index', compact('roles', 'menus', 'formConfig'));
    }

    public function datatable(Request $request)
    {
        try {
            $query = Client::with('Role');

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%")
                        ->orWhere('email', 'LIKE', "%$searchValue%")
                        ->orWhere('phone', 'LIKE', "%$searchValue%")
                        ->orWhereHas('Role', function ($q) use ($searchValue) {
                            $q->where('name', 'LIKE', "%$searchValue%");
                        });
                });
            }

            $data = $query->skip($request->input('start'))
                ->take($request->input('length'))
                ->orderBy('id', 'desc')
                ->get();

            $recordsTotal = Client::count();

            $recordsFiltered = $data->count();

            $formattedData = [];
            foreach ($data as $key => $client) {
                $clientJson = htmlspecialchars(json_encode([
                    'id' => $key + 1 + $request->input('start'),
                    'name' => $client->name,
                    'email' => $client->email,
                    'phone' => $client->phone,
                    'role' => $client->role_id,
                    'address' => $client->address,
                    'city' => $client->city,
                    'state' => $client->state,
                    'country' => $client->country,
                    'pin_code' => $client->pin_code,
                    'gst_number' => $client->gst_number,
                    'tin_number' => $client->tin_number,
                    'pan_number' => $client->pan_number,
                ]), ENT_QUOTES, 'UTF-8');

                $userId = User::where('client_id', $client->id)->value('id');
                $menuIds = UserMenuMapping::getMenuIdsForUser($userId);

                $clientCofig = htmlspecialchars(json_encode([
                    'id' => $userId,
                    'menuIds' => $menuIds,
                ]), ENT_QUOTES, 'UTF-8');


                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button onclick="editClient(' . "'" . $clientJson . "'" . ')" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button onclick="openClientConfig(' . "'" .  $clientCofig . "'" . ')" class="text-purple-600 hover:text-purple-800" title="Client Access">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </button>
                    <button onclick="clientConfig(' . "'" . $client->id . "'" . ')" class="text-gray-600 hover:text-gray-800" title="Client Config">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </button>
                </div>';
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'name' => $client->name,
                    'email' => $client->email,
                    'phone' => $client->phone,
                    'role' => $client->Role->name,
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
            $result = CreateClient::createClientt($request->all());

            if ($result['status'] === 'fail') {
                return redirect()->back()->withErrors(['error' => $result['message']]);
            }

            $newClient = $result['client'];

            // Creating user for the new client
            User::create([
                'name' =>  $newClient->name,
                'email' =>  $newClient->email,
                'phone' => $newClient->phone,
                'role_id' => Role::where('name', 'client')->first()->id,
                'password' => Hash::make($request->input('password')),
                'client_id' => $newClient->id,
                'status' => 1,
            ]);

            return redirect()->back()->with('success', 'Client created successfully');
        } catch (QueryException $qe) {
            return redirect()->back()->withErrors(['error' => $qe->errorInfo[2]]);
        } catch (Exception $e) {
            dd($e);
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'country' => 'required|string',
            'pin_code' => 'required|string|max:10',
            'gst_number' => 'required|string',
            'tin_number' => 'required|string',
            'pan_number' => 'required|string'
        ]);

        try {
            $client = Client::find($id);

            if (empty($client)) {
                return redirect()->back()->withErrors(['error' => 'Client not found']);
            }

            $updateData = $request->only(['name', 'email', 'phone', 'role_id', 'address', 'city', 'state', 'country', 'pin_code', 'gst_number', 'tin_number', 'pan_number']);

            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->input('password'));

                $user = User::where('client_id', $client->id)->first();
                if ($user) {
                    $user->update(['password' => $updateData['password']]);
                } else {
                    return redirect()->back()->withErrors(['error' => 'User not found for this client']);
                }
            }

            $client->update($updateData);

            return redirect()->back()->with('success', 'User updated successfully');
        } catch (QueryException $qe) {
            return redirect()->back()->withErrors(['error' => $qe->errorInfo[2]]);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function chooseClient(Request $request)
    {
        $request->validate([
            'client_code' => 'required'
        ]);

        try {
            Helper::getNewConnectionOfDatabase($request['client_code']);

            session()->put('client_code', $request['client_code']);

            return Helper::responseOnSuccess(['message'=>"Client code found", 'data' => $request['client_code'], 'method' => 'GET']);
        } catch (QueryException $qe) {
            return redirect()->back()->withErrors(['error' => $qe->errorInfo[2]]);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function getClientList(Request $request)
    {
        try{
            $clients = Client::all();
            return Helper::responseOnSuccess([ 'message' => 'Clients found', 'data' => $clients, 'method' => 'GET']);
        } catch (QueryException $qe) {
            return Helper::responseOnFailure([ 'error'=>$qe->errorInfo[2] ], 400);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['error'=> 'Failed to fetch configuration. ' . $e->getMessage()], 500);
        }
    }

    public function updateClientConfig(Request $request, $id)
    {
        try{
            if(empty($request->input('dataToInsert'))){
                return Helper::responseOnFailure(['message' => 'dataToInsert is required'], 401);
            }

            $dataToInsert = $request['dataToInsert'];

            ClientConfig::where('client_id',$id)->delete();

            $dataToUpdate = [];
            foreach ($dataToInsert as $configData) {
                foreach($configData['form_type'] as $data){
                    $dataToUpdate[] = [
                        'client_id' => $id,
                        'menu_id' => $configData['menu_id'],
                        'form_type' => $data,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            ClientConfig::insert($dataToUpdate);

            return Helper::responseOnSuccess(['message' => "Config saved successfully", 'data' => null, 'method' => 'POST']);
        } catch (QueryException $qe) {
            return Helper::responseOnFailure(['message' => $qe->errorInfo[2]], 400);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }
    public function getClientConfig(Request $request)
    {
        try{
            $clientConfig = ClientConfig::where('client_id', $request['client_id'])->get();
            return Helper::responseOnSuccess(['message' => 'Client config found', 'data' => $clientConfig, 'method' => 'GET']);
        }catch (QueryException $qe) {
            return Helper::responseOnFailure(['message' => $qe->errorInfo[2]], 400);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }

    public function getFormConfig(Request $request, $id)
    {
        try {
            $clientConfig = ClientConfig::where('client_id', $id)->get();
            $menuIds = $clientConfig->pluck('menu_id')->unique()->toArray();
            return Helper::responseOnSuccess(['message' => 'Form config found', 'menu_ids' => $menuIds, 'data' => $clientConfig, 'method' => 'GET']);
        } catch (QueryException $qe) {
            return Helper::responseOnFailure(['message' => $qe->errorInfo[2]], 400);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }

    public function saveFormConfig(Request $request)
    {
        try {
            $request->validate([
                'client_id' => 'required|integer',
                'dataToInsert' => 'required|array',
                'dataToInsert.*.menu_id' => 'required|integer',
                'dataToInsert.*.form_type' => 'required|array',
            ]);

            $clientId = $request->input('client_id');
            $dataToInsert = $request->input('dataToInsert', []);

            // Delete existing config
            ClientConfig::where('client_id', $clientId)->delete();

            // Insert new config - for each menu_id and form_type combination
            $dataToUpdate = [];
            foreach ($dataToInsert as $configData) {
                foreach ($configData['form_type'] as $formType) {
                    $dataToUpdate[] = [
                        'client_id' => $clientId,
                        'menu_id' => $configData['menu_id'],
                        'form_type' => $formType,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($dataToUpdate)) {
                ClientConfig::insert($dataToUpdate);
            }

            return Helper::responseOnSuccess(['message' => 'Form configuration saved successfully', 'data' => null, 'method' => 'POST']);
        } catch (QueryException $qe) {
            return Helper::responseOnFailure(['message' => $qe->errorInfo[2]], 400);
        } catch (Exception $e) {
            return Helper::responseOnFailure(['message' => $e->getMessage()], 400);
        }
    }
}
