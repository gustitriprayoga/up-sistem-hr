<?php

namespace App\Livewire\Dashboard\MasterData;

use Livewire\Component;
use App\Services\SainsApiService;
use Livewire\Attributes\Layout;

class Sync extends Component
{
    public $loading = false;
    public $results = [];

    public function syncFakultas(SainsApiService $api)
    {
        $this->loading = true;
        $res = $api->syncAllFakultas();
        if ($res['imported'] > 0) {
            $this->results['fakultas'] = "Berhasil menarik " . $res['imported'] . " data Fakultas.";
            $icon = 'success';
        } else {
            $this->results['fakultas'] = "Tidak ada data Fakultas baru yang ditemukan atau API sedang sibuk.";
            $icon = 'info';
        }
        $this->loading = false;
        
        $this->dispatch('swal', [
            'title' => $res['imported'] > 0 ? 'Berhasil!' : 'Info',
            'text' => $this->results['fakultas'],
            'icon' => $icon
        ]);
    }

    public function syncProdi(SainsApiService $api)
    {
        $this->loading = true;
        $res = $api->syncAllProdi();
        if ($res['imported'] > 0) {
            $this->results['prodi'] = "Berhasil menarik " . $res['imported'] . " data Program Studi.";
            $icon = 'success';
        } else {
            $this->results['prodi'] = "Tidak ada data Program Studi baru atau pastikan Fakultas sudah ditarik terlebih dahulu.";
            $icon = 'info';
        }
        $this->loading = false;

        $this->dispatch('swal', [
            'title' => $res['imported'] > 0 ? 'Berhasil!' : 'Info',
            'text' => $this->results['prodi'],
            'icon' => $icon
        ]);
    }

    public function syncJabatan(SainsApiService $api)
    {
        $this->loading = true;
        $res = $api->syncAllJabatan();
        $this->results['jabatan'] = $res['message'] ?? "Sinkronisasi Jabatan selesai.";
        $this->loading = false;

        $this->dispatch('swal', [
            'title' => 'Informasi',
            'text' => $this->results['jabatan'],
            'icon' => 'info'
        ]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.master-data.sync');
    }
}
