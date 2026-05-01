<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Helper;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class RunClientDbMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:newdatabase-migration {database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $dbName = $this->argument('database');
            Helper::get_connection($dbName);
            Artisan::call('migrate:fresh', [
                '--database' => $dbName,
                '--path'     => 'app/newdatabase',
                '--force'    => true,
            ]);
        } catch (Exception $e) {
            Log::error('Error while runing migration' . $e->getMessage());
        }
    }
}
