<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class Helper
{
    /**
     * Return Response on Success
     * @param  [Integer] status_code
     * @param  [string] method
     * @return [string] message
     */
    public static function responseOnSuccess($data)
    {
        return response()->json([
            'success' => true,
            'status_code' => 200,
            'method' => $data['method'],
            'message' => $data['message'],
            'data' => $data['data'],
        ]);
    }
    public static function responseOnSuccessPagination($data)
    {
        return response()->json([
            'success' => true,
            'status_code' => 200,
            'method' => $data['method'],
            'message' => $data['message'],
            'data' => $data['data'],
            'current_page' => $data['current_page'],
            'total_page' => $data['total_page'],
        ], 200);
    }
    /**
     * Return Response on Validation Failure
     * @param  [Integer] status_code
     * @param  [string] method
     * @return [string] message
     */
    public static function responseOnValidationFailure($data, $statusCode = 400, $method = 'POST')
    {
        return response()->json([
            'success' => false,
            'status_code' => $statusCode,
            'status' => "failure",
            'method' => $method,
            'message' => isset($data['message']) ? $data['message'] : 'Validation failed.',
            'data' => null
        ], $statusCode);
    }
    /**
     * Return Response on Failure
     * @param  [Integer] status_code
     * @param  [string] method
     * @return [string] message
     */
    public static function responseOnFailure($data = null, $statusCode = 400)
    {
        $message = isset($data['message']) ? $data['message'] : 'Something went wrong. Please try again.';

        return response()->json([
            'success' => false,
            'status_code' => $statusCode,
            'method' => 'POST',
            'message' => $message,
            'data' => null
        ], $statusCode);
    }

    public static function get_connection(string $database, bool $cron = false, string $type = 'mysql'): void
    {
        // Get the base connection configuration
        $baseConnection = config("database.connections.{$type}");

        if (!$baseConnection) {
            throw new \InvalidArgumentException("Database connection type '{$type}' is not configured.");
        }

        // Set the target database name
        $baseConnection['database'] = $database;

        // Register the new connection dynamically
        config()->set("database.connections.{$database}", $baseConnection);
    }

    public static function createNewDatabase(string $dbName): void
    {
        // Register dynamic connection
        self::get_connection($dbName);

        // Safely create the new database (avoid SQL injection)
        DB::statement("CREATE DATABASE `" . str_replace('`', '', $dbName) . "`");

        // Run the migrations for the new database inside a transaction
        DB::transaction(function () use ($dbName) {
            Artisan::call('migrate', [
                '--database' => $dbName,
                '--path'     => 'app/newdatabase',
                '--force'    => true,
            ]);
        });
    }

    public static function getNewConnectionOfDatabase($code)
    {
        Log::info('Helper::getNewConnectionOfDatabase called', ['code' => $code]);
        if ($code) {
            Config::set('database.connections.client', [
                'driver' => 'mysql',
                'host' => env('DB_HOST', '127.0.0.1'),
                'port' => env('DB_PORT', '3306'),
                'database' => $code,
                'username' => 'root',
                'password' => '',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
            ]);

            DB::purge('client');
            DB::reconnect('client');
            Log::info('DB connection switched and reconnected', ['database' => $code]);
        }
    }

    /**
     * Saves a lead document to the storage.
     * @param UploadedFile $file The file uploaded by the user from the request.
     * @return array An associative array containing the relative 'path' and original 'name' of the stored file.
     */
    public static function saveLeadDocument(UploadedFile $file): array
    {
        // Get the client code directly from the session. Much faster.
        $clientCode = session('client_code');
        
        // Create a time-based path (e.g., "2024/07") for better organization.
        $timeBasedPath = now()->format('Y/m');
        
        // Combine the paths to create the final storage directory.
        $directory = $clientCode . '/' . $timeBasedPath;

        // The 'public' disk corresponds to the 'storage/app/public' directory.
        $path = $file->store($directory, 'public');

        return [
            'path' => $path,
            'name' => $file->getClientOriginalName(),
        ];
    }

    public static function getLeadDocumentUrl(?string $path): ?string
    {
        // If a path exists, use Laravel's Storage facade to generate a public URL.
        // Otherwise, return null.
        return $path ? Storage::url($path) : null;
    }

    public static function deleteLeadDocument(?string $path): void
    {
        // Check if the path is not null or empty before attempting to delete.
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
