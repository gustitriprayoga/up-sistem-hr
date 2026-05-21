<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SainsApiService;
use Illuminate\Support\Facades\Log;

class SyncMasterData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:master-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedules automatic daily synchronization of Master Data (Pegawai and Dosen) from Sains API.';

    /**
     * Execute the console command.
     */
    public function handle(SainsApiService $apiService)
    {
        $this->info('Starting Master Data Synchronization...');
        Log::info('Scheduled SyncMasterData started.');

        // Sinkronisasi Pegawai
        $this->info('Syncing Pegawai...');
        $pegawaiResult = $apiService->syncAllPegawai();
        $this->info("Pegawai Sync: Imported {$pegawaiResult['total_imported']}, Failed {$pegawaiResult['total_failed']}");

        // Sinkronisasi Dosen
        $this->info('Syncing Dosen...');
        $dosenResult = $apiService->syncAllDosen();
        $this->info("Dosen Sync: Imported {$dosenResult['total_imported']}, Failed {$dosenResult['total_failed']}");

        $this->info('Master Data Synchronization Completed.');
        Log::info('Scheduled SyncMasterData completed.', [
            'pegawai' => $pegawaiResult,
            'dosen' => $dosenResult
        ]);
    }
}
