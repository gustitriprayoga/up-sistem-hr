<?php

namespace App\Livewire\Dashboard\Rekrutmen;

use Livewire\Component;
use App\Models\LowonganKerja;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class LowonganComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'buka';
    
    // Form Properties
    public $showModal = false;
    public $isEdit = false;
    public $selectedId;
    public $judul_posisi;
    public $deskripsi_pekerjaan;
    public $kualifikasi;
    public $tipe = 'dosen';
    public $tanggal_tutup;

    public function create()
    {
        $this->reset(['judul_posisi', 'deskripsi_pekerjaan', 'kualifikasi', 'tanggal_tutup', 'selectedId']);
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'judul_posisi' => 'required|min:5',
            'deskripsi_pekerjaan' => 'required',
            'kualifikasi' => 'required',
            'tanggal_tutup' => 'required|date',
        ]);

        LowonganKerja::updateOrCreate(
            ['id' => $this->selectedId],
            [
                'judul_posisi' => $this->judul_posisi,
                'deskripsi_pekerjaan' => $this->deskripsi_pekerjaan,
                'kualifikasi' => $this->kualifikasi,
                'tipe' => $this->tipe,
                'tanggal_tutup' => $this->tanggal_tutup,
                'status' => 'buka'
            ]
        );

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => $this->isEdit ? 'Lowongan diperbarui.' : 'Lowongan baru telah dibuka.',
            'icon' => 'success'
        ]);

        $this->showModal = false;
    }

    public function edit($id)
    {
        $data = LowonganKerja::findOrFail($id);
        $this->selectedId = $id;
        $this->judul_posisi = $data->judul_posisi;
        $this->deskripsi_pekerjaan = $data->deskripsi_pekerjaan;
        $this->kualifikasi = $data->kualifikasi;
        $this->tipe = $data->tipe;
        $this->tanggal_tutup = $data->tanggal_tutup;
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function toggleStatus($id)
    {
        $data = LowonganKerja::findOrFail($id);
        $data->status = $data->status == 'buka' ? 'tutup' : 'buka';
        $data->save();
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $lowongans = LowonganKerja::where('status', $this->statusFilter)
            ->when($this->search, function($q) {
                $q->where('judul_posisi', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.dashboard.rekrutmen.lowongan-component', [
            'lowongans' => $lowongans
        ]);
    }
}
