<?php

namespace App\Http\Middleware;

use App\Constants\AppConstants;
use App\Models\Client;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Helper;
use Illuminate\Support\Facades\Auth;

class NewDbConnection
{
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::User()->id == AppConstants::ADMIN_ID){
            if(!empty(session('client_code'))){
                Helper::getNewConnectionOfDatabase(session('client_code'));
            } else {
                $client = Client::first();
                session()->put('client_code', $client->code);
                Helper::getNewConnectionOfDatabase($client->code);
            }
        } else {
            if(!empty(session('client_code'))){
                Helper::getNewConnectionOfDatabase(session('client_code'));
            } else {
                $clientCode = Client::where('id',Auth::User()->client_id)->value('code');
                session()->put('client_code', $clientCode);
                Helper::getNewConnectionOfDatabase($clientCode);
            }
        }
        return $next($request);
    }
}
