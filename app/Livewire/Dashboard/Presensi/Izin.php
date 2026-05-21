<?php

namespace App\Livewire\Dashboard\Presensi;

use Livewire\Component;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class Izin extends Component
{
    use WithFileUploads;

    public $kategori = 'izin';
    public $tanggal_mulai;
    public $tanggal_selesai;
    public $keterangan;
    public $lampiran;

    public function mount()
    {
        $this->tanggal_mulai = Carbon::today()->toDateString();
    }

    public function submit()
    {
        $this->validate([
            'kategori' => 'required|in:izin,sakit,cuti,dinas_luar,wfh',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|min:10',
            'lampiran' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', // Max 5MB, support PDF/Doc
        ], [
            'lampiran.mimes' => 'Lampiran harus berupa gambar, PDF, atau dokumen Word.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5MB.'
        ]);

        $user = Auth::user();
        if (!$user->user_detail_id) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Profil Anda belum lengkap.',
                'icon' => 'error'
            ]);
            return;
        }

        $startDate = Carbon::parse($this->tanggal_mulai);
        $endDate = $this->tanggal_selesai ? Carbon::parse($this->tanggal_selesai) : $startDate;

        $days = [];
        $current = $startDate->copy();
        while ($current->lte($endDate)) {
            $days[] = $current->toDateString();
            $current->addDay();
        }

        $lampiranPath = null;
        if ($this->lampiran) {
            $lampiranPath = $this->lampiran->store('lampiran_izin', 'public');
        }

        foreach ($days as $date) {
            Presensi::updateOrCreate(
                [
                    'user_detail_id' => $user->user_detail_id,
                    'tanggal' => $date
                ],
                [
                    'status' => $this->kategori,
                    'keterangan' => $this->keterangan,
                    'foto_masuk' => $lampiranPath,
                    'diverifikasi' => false,
                    'metode' => 'manual'
                ]
            );
        }

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => 'Permohonan ' . $this->kategori . ' telah diajukan.',
            'icon' => 'success'
        ]);

        $this->reset(['tanggal_selesai', 'keterangan', 'lampiran']);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $user = Auth::user();
        $riwayatIzin = Presensi::where('user_detail_id', $user->user_detail_id)
            ->whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get();

        return view('livewire.dashboard.presensi.izin', [
            'riwayatIzin' => $riwayatIzin
        ]);
    }
}
