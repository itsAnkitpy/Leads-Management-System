<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Models\Client;
use App\Models\ClientConfig;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::User()) {
            $clients = null;
            if(Auth::User()->id == AppConstants::ADMIN_ID ){
                $clients = Client::all();
            } else {
                $user = Auth::user();
                $client = Client::find($user->client_id);

                if (!$client) {
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'Your session could not be initialized. Please try logging in again.');
                }

                $formType = ClientConfig::where('client_id', $user->client_id)->pluck('form_type')->toArray();
                
                // Store all necessary client data in the session
                session([
                    'client_config' => $formType,
                    'client_id' => $user->client_id,
                    'client_code' => $client->code,
                ]);
            }
            return view('welcome', compact('clients'));
        } else {
            return view('auth.login');
        }
    }
}
