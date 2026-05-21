<?php

namespace App\Livewire\Dashboard\MasterData;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\SainsApiService;

class Sync extends Component
{
    public $logs = [];
    
    // State untuk Progress Bar
    public $isSyncing = false;
    public $syncType = null;
    public $currentPage = 1;
    public $totalPages = 1;
    public $progressPercent = 0;
    public $syncStats = ['imported' => 0, 'failed' => 0];

    public function triggerSync($type)
    {
        // Reset state
        $this->isSyncing = true;
        $this->syncType = $type;
        $this->currentPage = 1;
        $this->totalPages = 1;
        $this->progressPercent = 0;
        $this->syncStats = ['imported' => 0, 'failed' => 0];
        
        // Fakultas, Prodi, Jabatan datanya sedikit jadi bisa langsung
        if (in_array($type, ['fakultas', 'prodi', 'jabatan'])) {
            $this->processFastSync($type);
        } else {
            // Pegawai & Dosen datanya banyak, kita proses per halaman via trigger event
            $this->dispatch('process-next-page');
        }
    }

    public function processFastSync($type)
    {
        set_time_limit(0); // Mencegah timeout
        $api = app(SainsApiService::class);
        
        $imported = 0;
        $msg = '';
        
        if ($type === 'fakultas') {
            $res = $api->syncAllFakultas();
            $imported = $res['imported'] ?? 0;
            $msg = $imported > 0 ? "Berhasil menarik $imported data Fakultas." : "Tidak ada data Fakultas baru.";
        } elseif ($type === 'prodi') {
            $res = $api->syncAllProdi();
            $imported = $res['imported'] ?? 0;
            $msg = $imported > 0 ? "Berhasil menarik $imported data Program Studi." : "Tidak ada data Program Studi baru.";
        } elseif ($type === 'jabatan') {
            $res = $api->syncAllJabatan();
            $msg = $res['message'] ?? "Sinkronisasi Jabatan selesai.";
        }

        $this->addLog($type, $msg);
        $this->finishSync($msg, 'success');
    }

    #[On('process-next-page')]
    public function processNextPage()
    {
        if (!$this->isSyncing) return;
        
        set_time_limit(0); // Mencegah timeout pada halaman ini
        
        $api = app(SainsApiService::class);
        $endpoint = $this->syncType === 'pegawai' ? 'listpegawai' : 'listdosen';
        $idKey = $this->syncType === 'pegawai' ? 'nip' : 'nidn';
        
        // Proses hanya 1 halaman (biasanya 20 data)
        $res = $api->syncPage($endpoint, $this->currentPage, $idKey);
        
        // Update statistik
        $this->syncStats['imported'] += $res['imported'] ?? 0;
        $this->syncStats['failed'] += $res['failed'] ?? 0;
        $this->totalPages = ($res['total_pages'] > 0) ? $res['total_pages'] : 1;
        
        // Hitung persentase progress
        $this->progressPercent = min(100, round(($this->currentPage / $this->totalPages) * 100));
        
        // Jika masih ada halaman berikutnya, trigger event lagi ke diri sendiri
        if (!empty($res['has_more']) && $this->currentPage < $this->totalPages) {
            $this->currentPage++;
            $this->dispatch('process-next-page');
        } else {
            // Jika sudah halaman terakhir, akhiri proses
            $this->progressPercent = 100;
            $msg = "Selesai memproses " . ucfirst($this->syncType) . ". Berhasil: {$this->syncStats['imported']}, Gagal: {$this->syncStats['failed']}.";
            $this->addLog($this->syncType, $msg);
            $this->finishSync($msg, 'success');
        }
    }

    protected function addLog($type, $msg)
    {
        $time = now()->format('H:i:s');
        // Masukkan log baru ke urutan paling atas
        array_unshift($this->logs, "[$time] " . strtoupper($type) . " - " . $msg);
    }

    protected function finishSync($msg = '', $icon = 'success')
    {
        $this->isSyncing = false;
        $this->syncType = null;
        
        if ($msg) {
            $this->dispatch('alert', [
                'type' => $icon,
                'message' => $msg
            ]);
        }
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.master-data.sync');
    }
}
