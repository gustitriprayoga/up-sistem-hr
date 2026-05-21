<?php

namespace App\Livewire\Dashboard\MasterData\Shift;

use App\Models\Shift;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    
    // Form properties
    public $showModal = false;
    public $editMode = false;
    public $shiftId = null;

    public $nama = '';
    public $kode = '';
    public $jam_masuk = '08:00';
    public $jam_keluar = '17:00';
    public $toleransi_terlambat = 15;
    public $lintas_hari = false;
    public $warna = '#6366f1';
    public $deskripsi = '';
    public $aktif = true;

    protected function rules()
    {
        return [
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:50|unique:shifts,kode' . ($this->shiftId ? ',' . $this->shiftId : ''),
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'toleransi_terlambat' => 'required|integer|min:0|max:120',
            'lintas_hari' => 'boolean',
            'warna' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'aktif' => 'boolean',
        ];
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['shiftId', 'nama', 'kode', 'deskripsi']);
        $this->jam_masuk = '08:00';
        $this->jam_keluar = '17:00';
        $this->toleransi_terlambat = 15;
        $this->lintas_hari = false;
        $this->warna = '#6366f1';
        $this->aktif = true;
        $this->editMode = false;
        $this->resetErrorBag();
    }

    public function edit($id)
    {
        $shift = Shift::findOrFail($id);
        $this->shiftId = $shift->id;
        $this->nama = $shift->nama;
        $this->kode = $shift->kode;
        $this->jam_masuk = substr($shift->jam_masuk, 0, 5);
        $this->jam_keluar = substr($shift->jam_keluar, 0, 5);
        $this->toleransi_terlambat = $shift->toleransi_terlambat;
        $this->lintas_hari = $shift->lintas_hari;
        $this->warna = $shift->warna;
        $this->deskripsi = $shift->deskripsi;
        $this->aktif = $shift->aktif;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->editMode) {
            Shift::find($this->shiftId)->update($data);
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Shift berhasil diperbarui.',
                'icon' => 'success'
            ]);
        } else {
            Shift::create($data);
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Shift baru berhasil ditambahkan.',
                'icon' => 'success'
            ]);
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        try {
            $shift = Shift::findOrFail($id);
            
            // Cek apakah ada penugasan aktif
            if ($shift->pegawaiShifts()->where('aktif', true)->exists()) {
                $this->dispatch('swal', [
                    'title' => 'Tidak Bisa Dihapus!',
                    'text' => 'Shift ini masih digunakan oleh pegawai. Nonaktifkan dulu penugasan terkait.',
                    'icon' => 'warning'
                ]);
                return;
            }
            
            $shift->delete();
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Shift telah dihapus.',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    public function toggleStatus($id)
    {
        $shift = Shift::findOrFail($id);
        $shift->update(['aktif' => !$shift->aktif]);
        
        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => 'Status shift diperbarui.',
            'icon' => 'success'
        ]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $shifts = Shift::query()
            ->when($this->search, fn($q) => $q->where('nama', 'like', "%{$this->search}%")
                ->orWhere('kode', 'like', "%{$this->search}%"))
            ->withCount(['pegawaiShifts' => fn($q) => $q->where('aktif', true)])
            ->orderBy('jam_masuk')
            ->paginate(10);

        return view('livewire.dashboard.master-data.shift.index', [
            'shifts' => $shifts,
            'totalAktif' => Shift::where('aktif', true)->count(),
            'totalPenugasan' => \App\Models\PegawaiShift::where('aktif', true)->count(),
        ]);
    }
}
