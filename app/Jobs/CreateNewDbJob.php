<?php

namespace App\Jobs;

use App\Models\Client;
use App\Services\Helper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use Exception;

class CreateNewDbJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $clientCode;

    public $tries = 1;

    public $failOnTimeout = true;

    public function __construct($clientCode)
    {
        $this->clientCode = $clientCode;
    }

    public function handle()
    {
        try {
            Log::info("Starting database creation for client code: {$this->clientCode}");
            Helper::createNewDatabase($this->clientCode);
            Log::info("Successfully created database for client code: {$this->clientCode}");
        } catch (\Exception $e) {
            Log::error("Database creation failed for client code: {$this->clientCode}. Error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        Log::error("CreateNewDbJob failed for client code {$this->clientCode}. Error: {$exception->getMessage()}. Deleting client record.");
        try {
            // Find the client by code to delete it
            $clientToDelete = Client::where('code', $this->clientCode)->first();
            if ($clientToDelete) {
                $clientToDelete->delete();
                Log::info("client with code {$this->clientCode} (ID: {$clientToDelete->id}) deleted successfully after job failure.");
            } else {
                 Log::warning("client with code {$this->clientCode} not found for deletion after job failure. It might have been deleted already.");
            }

        } catch (Exception $deleteEx) {
            Log::error("CRITICAL: Failed to delete client with code {$this->clientCode} during job failure cleanup. Manual cleanup required. Delete Error: " . $deleteEx->getMessage());
        }
    }
}