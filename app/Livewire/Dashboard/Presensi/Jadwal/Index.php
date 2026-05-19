<?php

namespace App\Livewire\Dashboard\Presensi\Jadwal;

use Livewire\Component;
use App\Models\JadwalKerja;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithPagination;

    public $nama, $jam_masuk, $jam_keluar, $toleransi_terlambat = 15, $aktif = true;
    public $editingId = null;
    public $isEditing = false;
    public $search = '';

    protected $rules = [
        'nama' => 'required|string|max:100',
        'jam_masuk' => 'required',
        'jam_keluar' => 'required',
        'toleransi_terlambat' => 'required|integer|min:0',
        'aktif' => 'boolean',
    ];

    public function resetFields()
    {
        $this->nama = '';
        $this->jam_masuk = '';
        $this->jam_keluar = '';
        $this->toleransi_terlambat = 15;
        $this->aktif = true;
        $this->editingId = null;
        $this->isEditing = false;
    }

    public function edit($id)
    {
        $jadwal = JadwalKerja::findOrFail($id);
        $this->editingId = $id;
        $this->nama = $jadwal->nama;
        $this->jam_masuk = $jadwal->jam_masuk;
        $this->jam_keluar = $jadwal->jam_keluar;
        $this->toleransi_terlambat = $this->timeToMinutes($jadwal->toleransi_terlambat);
        $this->aktif = $jadwal->aktif;
        $this->isEditing = true;
    }

    private function timeToMinutes($time)
    {
        if (!$time) return 0;
        $parts = explode(':', $time);
        return ($parts[0] * 60) + $parts[1];
    }

    private function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%02d:%02d:00', $hours, $mins);
    }

    public function save()
    {
        $this->validate();

        $jamMasuk = \Carbon\Carbon::parse($this->jam_masuk);
        $jamKeluar = \Carbon\Carbon::parse($this->jam_keluar);
        $totalMenit = $jamKeluar->diffInMinutes($jamMasuk);

        // Jika jam keluar lebih kecil dari jam masuk (lewat tengah malam)
        if ($jamKeluar->lt($jamMasuk)) {
            $totalMenit = (24 * 60) - $jamMasuk->diffInMinutes($jamKeluar);
        }

        $data = [
            'nama' => $this->nama,
            'jam_masuk' => $this->jam_masuk,
            'jam_keluar' => $this->jam_keluar,
            'toleransi_terlambat' => $this->minutesToTime($this->toleransi_terlambat),
            'total_jam_kerja' => $totalMenit,
            'aktif' => $this->aktif,
        ];

        if ($this->isEditing) {
            JadwalKerja::find($this->editingId)->update($data);
            $message = "Jadwal kerja berhasil diperbarui.";
        } else {
            JadwalKerja::create($data);
            $message = "Jadwal kerja baru berhasil ditambahkan.";
        }

        $this->resetFields();
        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => $message, 'icon' => 'success']);
    }

    public function delete($id)
    {
        JadwalKerja::find($id)->delete();
        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Jadwal kerja berhasil dihapus.', 'icon' => 'success']);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.presensi.jadwal.index', [
            'jadwals' => JadwalKerja::where('nama', 'like', '%' . $this->search . '%')
                ->latest()
                ->paginate(10)
        ]);
    }
}
