<?php

namespace App\Actions\ClientActions;

use App\Models\Client;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Jobs\CreateNewDbJob;
use Illuminate\Support\Facades\Log;
use Exception;

class CreateClient
{
    public static function validateClientData($data)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email',
            'phone' => 'required|string|max:15',
            'password' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'country' => 'required|string',
            'pin_code' => 'required|string|max:10',
            'gst_number' => 'required|string',
            'tin_number' => 'required|string',
            'pan_number' => 'required|string',
        ];

        return validator($data, $rules);
    }

    public static function createClientt($data)
    {
        $validation = self::validateClientData($data);
        if ($validation->fails()) {
            return ['message' => $validation->errors()->first(), 'status' => 'fail'];
        }

        $client = null;

        try{
            $mainDatabaseName = DB::connection()->getDatabaseName();
            $newDbName = $mainDatabaseName. '_' . uniqid();
    
            $client = Client::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'code' => $newDbName,
                'role_id' => Role::where('name', 'client')->first()->id,
                'password' => Hash::make($data['password']),
                'address' => $data['address'],
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => $data['country'],
                'pin_code' => $data['pin_code'],
                'gst_number' => $data['gst_number'],
                'tin_number' => $data['tin_number'],
                'pan_number' => $data['pan_number'],
            ]);
    
            CreateNewDbJob::dispatch($newDbName);
    
            return ['message' => 'Client created successfully', 'status' => 'pass', 'client' => $client];
        } catch (Exception $e) {
            // Catch any exception that occurs after validation
            Log::error("Error in executeClientCreationWithDatabase: " . $e->getMessage() . "\n" . $e->getTraceAsString());

            $userMessage = 'Failed to create client and its database. An unexpected error occurred. Please check server logs.';
            // Ensure a general 'fail' status for unhandled exceptions after validation
            return ['message' => $userMessage, 'status' => 'fail'];
        }

    }
}
