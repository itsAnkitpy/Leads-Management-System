<?php

namespace App\Http\Controllers\lead;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

use App\Models\Lead;
use App\Models\Client;
use App\Models\Flavour;
use App\Models\Status;
use App\Models\StatusWorkflow;
use App\Services\Helper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;      // <-- Import DB facade
use Illuminate\Support\Facades\Storage; // <-- Import Storage facade
use Illuminate\Validation\Rule;
use App\Events\LeadStatusChanged;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function index()
    {
        $statusList = Status::withCount('leads')->get();
        $flavourList = Flavour::all();
        $leadSources = Lead::whereNotNull('lead_source')->distinct()->pluck('lead_source')->toArray();
        return view('lead.index',compact('statusList','flavourList', 'leadSources'));
    }

    public function dataTable(Request $request)
    {
        try {
            $dateRange = $request->input('dateRange');
            $search_status = $request['searchStatus'];
            $search_lead_source = $request['searchLeadSource'];

            // Eager load the 'flavours' relationship to prevent N+1 query issues.
            $query = Lead::with('flavours');

            if(!empty($search_status)){
                $query->where('status',(int)$search_status);
            }

            if(!empty($search_lead_source)){
                $query->where('lead_source', $search_lead_source);
            }

            if (!empty($dateRange)) {
                $dateRange = explode(" - ", $dateRange);
                $startDate = Carbon::createFromFormat('d/m/Y', $dateRange[0])->startOfDay();
                $endDate = Carbon::createFromFormat('d/m/Y', $dateRange[1])->addDay()->startOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            if ($request->has('search') && !empty($request->input('search')['value'])) {
                $searchValue = $request->input('search')['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('name', 'LIKE', "%$searchValue%")
                        ->orWhere('email', 'LIKE', "%$searchValue%")
                        ->orWhere('lead_number', 'LIKE', "%$searchValue%")
                        ->orWhere('contact', 'LIKE', "%$searchValue%");
                });
            }

            // Get the total count before pagination for accurate filtering
            $recordsFiltered = $query->count();
            
            $data = $query->skip($request->input('start'))
                         ->take($request->input('length'))
                         ->get();
            
            $recordsTotal = Lead::count();

            $formattedData = [];
            foreach ($data as $key => $lead) {

                // Prepare an array of the currently selected predefined flavour IDs.
                $selectedFlavourIds = $lead->flavours->pluck('id')->toArray();

                // Build the JSON data object for the 'editLead' javascript function.
                $leadJson = htmlspecialchars(json_encode([
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'contact' => $lead->contact,
                    'designation' => $lead->designation,
                    'company_name' => $lead->company_name,
                    'company_email' => $lead->company_email,
                    'company_address' => $lead->company_address,
                    'status' => $lead->status,
                    'status_reason' => $lead->status_reason,
                    // --- Start of New Fields ---
                    'notes' => $lead->notes,
                    'other_flavours' => $lead->other_flavours,
                    'flavour_ids' => $selectedFlavourIds, // Array of selected flavour IDs
                    'document_name' => $lead->document_name,
                    'document_path' => Helper::getLeadDocumentUrl($lead->document_path), // Use helper to get URL
                    'lead_source' => $lead->lead_source,
                    // --- End of New Fields ---
                ]), ENT_QUOTES, 'UTF-8');

                $statusResponse = Status::where('id',$lead->status)->first();
                $statusOptions = [];
                if(!empty($statusResponse)){
                    $statusOptions = StatusWorkflow::where('status_id',$statusResponse->id)->with('ChildStatus')->get()->pluck('ChildStatus');
                }

                $status = '<div>
                    <select id="leadControllerStatus_' . $lead->id . '" class="rounded-md border-gray-300 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500" name="status" style="background-color:' . ($statusResponse->color ?? '#FFFFFF') . '; min-height:32px; padding:4px 8px;" data-original-status="' . ($statusResponse->id ?? '') . '" onchange="confirmStatusChange(this, ' . $lead->id . ')">';

                if($statusResponse) {
                    $status .= '<option value="' . $statusResponse->id . '" selected >' . $statusResponse->name . '</option>';
                }
                
                foreach ($statusOptions as $statusOption) {
                    $status .= '<option value="' . $statusOption->id . '">' . $statusOption->name . '</option>';
                }

                $status .= '</select>
                </div>';

                $actionColumn = '<div class="flex items-center justify-center space-x-2">
                    <button onclick="editLead(' . "'" . $leadJson . "'" . ')" class="text-blue-600 hover:text-blue-800" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button onclick="viewLead(' . "'" . $leadJson . "'" . ')" class="text-green-600 hover:text-green-800" title="View">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>';
                
                $formattedData[] = [
                    'sr' => $key + 1 + $request->input('start'),
                    'leadNumber' => $lead->lead_number,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'contact' => $lead->contact,
                    'status' => $status,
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
        $request->validate([
            'name' => 'required|string',
            'contact' => 'required',
            'email' => 'required',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
            'flavour_ids' => 'nullable|array',
            'flavour_ids.*' => [
                'integer',
                Rule::exists('client.flavours', 'id')
            ] 
        ]);

        DB::beginTransaction();
        try {
            // Get all standard text-based fields from the request
            $dataToCreate = $request->only(['name','email','contact','designation','company_name','company_email','company_address','status', 'notes', 'other_flavours', 'lead_source']);

            // Use the helper to handle the document upload
            if ($request->hasFile('document')) {
                $document = Helper::saveLeadDocument($request->file('document'));
                $dataToCreate['document_path'] = $document['path'];
                $dataToCreate['document_name'] = $document['name'];
            }

            $dataToCreate['created_by'] = Auth::User()->id;
            $dataToCreate['modified_by'] = Auth::User()->id;
            $dataToCreate['client_id'] = Auth::User()->client_id;

            // Create the lead with the primary data
            $lead = Lead::create($dataToCreate);
            
            // Sync the many-to-many relationship for predefined flavours
            if ($request->has('flavour_ids')) {
                $lead->flavours()->sync($request->input('flavour_ids'));
            }
            
            $lead->update(['lead_number' => 'LEAD'.'-'.$lead->id]);

            DB::commit();
            
            // If AJAX request, return JSON
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Lead created successfully',
                    'lead' => $lead
                ]);
            }
            
            return redirect()->back()->with('success', 'Lead created successfully');
        } catch (QueryException $qe) {
            DB::rollBack();
            // Pass a simple string message instead of an associative array
            return redirect()->back()->withErrors($qe->errorInfo[2]);
        } catch (Exception $e) {
            DB::rollBack();
            // Pass a simple string message
            return redirect()->back()->withErrors($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
            'flavour_ids' => 'nullable|array',
            'flavour_ids.*' => [
                'integer',
                Rule::exists('client.flavours', 'id')
            ]
        ]);

        DB::beginTransaction();
        try {
            $lead = Lead::findOrFail($id);

            $dataToUpdate = $request->only(['name','contact','email','designation','company_name','company_email','company_address','status','status_reason', 'notes', 'other_flavours', 'lead_source']);
            
            if ($request->hasFile('document')) {
                // Delete old file if it exists
                Helper::deleteLeadDocument($lead->document_path);
                
                // Save the new file
                $document = Helper::saveLeadDocument($request->file('document'));
                $dataToUpdate['document_path'] = $document['path'];
                $dataToUpdate['document_name'] = $document['name'];
            }

            $dataToUpdate['modified_by'] = Auth::User()->id;

            $lead->update($dataToUpdate);

            // Sync the flavours. If no IDs are provided, it will detach all existing flavours.
            $lead->flavours()->sync($request->input('flavour_ids', []));

            DB::commit();
            return redirect()->back()->with('success', 'Lead updated successfully');
        } catch (QueryException $qe) {
            DB::rollBack();
            // Pass a simple string message instead of an associative array
            return redirect()->back()->withErrors($qe->errorInfo[2]);
        } catch (Exception $e) {
            DB::rollBack();
            // Pass a simple string message
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|integer|exists:client.statuses,id',
        ]);

        try {
            $lead = Lead::findOrFail($id);
            $client = Client::find($lead->client_id);
            $lead->update(['status' => $request->status]);

            if ($client && $client->code) {
                event(new LeadStatusChanged($lead->id, $client->code));
                Log::info('LeadStatusChanged event dispatched for lead: ' . $lead->id);
            } else {
                Log::error('Client or client code missing for lead: ' . $lead->id);
            }

            return redirect()->back()->with('success', 'Status updated successfully.');
        } catch (Exception $e) {
            Log::error('Error in updateStatus: ' . $e->getMessage());
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
}