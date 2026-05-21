<?php

namespace App\Livewire\Dashboard\MasterData\LokasiAbsensi;

use Livewire\Component;
use App\Models\LokasiAbsensi;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Log;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    
    // Form fields
    public $lokasiId;
    public $nama;
    public $alamat;
    public $latitude;
    public $longitude;
    public $radius = 200;
    public $jam_buka;
    public $jam_tutup;
    public $berlaku_semua_unit = true;
    public $selectedUnits = [];
    public $aktif = true;
    public $urutan = 0;

    protected $rules = [
        'nama' => 'required|string|max:255',
        'alamat' => 'nullable|string',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'radius' => 'required|integer|min:10|max:5000',
        'jam_buka' => 'nullable|date_format:H:i',
        'jam_tutup' => 'nullable|date_format:H:i|after:jam_buka',
        'berlaku_semua_unit' => 'boolean',
        'selectedUnits' => 'array',
        'aktif' => 'boolean',
        'urutan' => 'integer|min:0',
    ];

    protected $messages = [
        'nama.required' => 'Nama lokasi wajib diisi.',
        'latitude.required' => 'Koordinat latitude wajib diisi.',
        'latitude.between' => 'Latitude harus antara -90 sampai 90.',
        'longitude.required' => 'Koordinat longitude wajib diisi.',
        'longitude.between' => 'Longitude harus antara -180 sampai 180.',
        'radius.required' => 'Radius wajib diisi.',
        'radius.min' => 'Radius minimal 10 meter.',
        'radius.max' => 'Radius maksimal 5000 meter.',
        'jam_tutup.after' => 'Jam tutup harus setelah jam buka.',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->lokasiId = null;
        $this->nama = '';
        $this->alamat = '';
        $this->latitude = null;
        $this->longitude = null;
        $this->radius = 200;
        $this->jam_buka = null;
        $this->jam_tutup = null;
        $this->berlaku_semua_unit = true;
        $this->selectedUnits = [];
        $this->aktif = true;
        $this->urutan = 0;
        $this->editMode = false;
        $this->resetValidation();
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

    public function edit($id)
    {
        $lokasi = LokasiAbsensi::with('unitKerja')->findOrFail($id);
        $this->lokasiId = $lokasi->id;
        $this->nama = $lokasi->nama;
        $this->alamat = $lokasi->alamat;
        $this->latitude = $lokasi->latitude;
        $this->longitude = $lokasi->longitude;
        $this->radius = $lokasi->radius;
        $this->jam_buka = $lokasi->jam_buka ? $lokasi->jam_buka->format('H:i') : null;
        $this->jam_tutup = $lokasi->jam_tutup ? $lokasi->jam_tutup->format('H:i') : null;
        $this->berlaku_semua_unit = $lokasi->berlaku_semua_unit;
        $this->selectedUnits = $lokasi->unitKerja->pluck('id')->toArray();
        $this->aktif = $lokasi->aktif;
        $this->urutan = $lokasi->urutan;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->editMode && $this->lokasiId) {
                $lokasi = LokasiAbsensi::findOrFail($this->lokasiId);
                $lokasi->update([
                    'nama' => $this->nama,
                    'alamat' => $this->alamat,
                    'latitude' => $this->latitude,
                    'longitude' => $this->longitude,
                    'radius' => $this->radius,
                    'jam_buka' => $this->jam_buka ?: null,
                    'jam_tutup' => $this->jam_tutup ?: null,
                    'berlaku_semua_unit' => $this->berlaku_semua_unit,
                    'aktif' => $this->aktif,
                    'urutan' => $this->urutan,
                ]);

                // Sync relationships
                if (!$this->berlaku_semua_unit) {
                    $lokasi->unitKerja()->sync($this->selectedUnits);
                } else {
                    $lokasi->unitKerja()->detach(); // Clear if it applies to everyone
                }

                Log::info('Lokasi absensi diperbarui', ['lokasi_id' => $lokasi->id, 'nama' => $lokasi->nama]);

                $this->dispatch('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Lokasi absensi berhasil diperbarui.',
                    'icon' => 'success'
                ]);
            } else {
                $lokasi = LokasiAbsensi::create([
                    'nama' => $this->nama,
                    'alamat' => $this->alamat,
                    'latitude' => $this->latitude,
                    'longitude' => $this->longitude,
                    'radius' => $this->radius,
                    'jam_buka' => $this->jam_buka ?: null,
                    'jam_tutup' => $this->jam_tutup ?: null,
                    'berlaku_semua_unit' => $this->berlaku_semua_unit,
                    'aktif' => $this->aktif,
                    'urutan' => $this->urutan,
                ]);

                // Sync relationships
                if (!$this->berlaku_semua_unit) {
                    $lokasi->unitKerja()->sync($this->selectedUnits);
                }

                Log::info('Lokasi absensi dibuat', ['lokasi_id' => $lokasi->id, 'nama' => $lokasi->nama]);

                $this->dispatch('swal', [
                    'title' => 'Berhasil!',
                    'text' => 'Lokasi absensi berhasil ditambahkan.',
                    'icon' => 'success'
                ]);
            }

            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan lokasi absensi', ['error' => $e->getMessage()]);
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Terjadi kesalahan saat menyimpan lokasi.',
                'icon' => 'error'
            ]);
        }
    }

    public function delete($id)
    {
        try {
            $lokasi = LokasiAbsensi::findOrFail($id);
            $nama = $lokasi->nama;
            $lokasi->delete();

            Log::info('Lokasi absensi dihapus', ['lokasi_id' => $id, 'nama' => $nama]);

            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Lokasi absensi berhasil dihapus.',
                'icon' => 'success'
            ]);

            $this->resetPage();
        } catch (\Exception $e) {
            Log::error('Gagal menghapus lokasi absensi', ['error' => $e->getMessage()]);
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Terjadi kesalahan saat menghapus lokasi.',
                'icon' => 'error'
            ]);
        }
    }

    public function toggleAktif($id)
    {
        try {
            $lokasi = LokasiAbsensi::findOrFail($id);
            $lokasi->update(['aktif' => !$lokasi->aktif]);

            Log::info('Status lokasi absensi diubah', [
                'lokasi_id' => $id, 
                'aktif' => $lokasi->aktif
            ]);

            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Status lokasi berhasil diubah.',
                'icon' => 'success',
                'timer' => 1500,
                'showConfirmButton' => false
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal mengubah status lokasi', ['error' => $e->getMessage()]);
        }
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $lokasi = LokasiAbsensi::with('unitKerja')
        ->when($this->search, function ($query) {
            $query->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('alamat', 'like', '%' . $this->search . '%');
        })
        ->orderBy('urutan')
        ->orderBy('nama')
        ->paginate(10);

        $unitKerjaList = \App\Models\UnitKerja::aktif()->orderBy('nama')->get();

        return view('livewire.dashboard.master-data.lokasi-absensi.index', [
            'lokasiList' => $lokasi,
            'unitKerjaList' => $unitKerjaList
        ]);
    }
}
