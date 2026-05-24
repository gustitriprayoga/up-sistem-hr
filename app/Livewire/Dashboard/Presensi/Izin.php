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

    // Form Properties
    public $kategori = 'izin';
    public $tanggal_mulai;
    public $tanggal_selesai;
    public $keterangan;
    public $lampiran;

    // Filter & Detail Properties
    public $filterStatus = 'all'; // all, pending, approved, rejected
    public $selectedDetail = null;
    public $showDetailModal = false;
    public $showDocumentViewer = false;

    // Konstanta Sisa Cuti
    const TOTAL_CUTI_TAHUNAN = 12;

    public function mount()
    {
        $this->tanggal_mulai = Carbon::today()->toDateString();
    }

    public function submit()
    {
        $rules = [
            'kategori' => 'required|in:izin,sakit,cuti,dinas_luar,wfh',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|min:10',
            'lampiran' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ];

        // Wajib lampiran untuk kategori tertentu sesuai PLAN-07
        if (in_array($this->kategori, ['sakit', 'dinas_luar'])) {
            $rules['lampiran'] = 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120';
        }

        $this->validate($rules, [
            'lampiran.required' => 'Bukti dukung (Surat Dokter/Surat Tugas) wajib diunggah untuk kategori ini.',
            'lampiran.mimes' => 'Lampiran harus berupa gambar, PDF, atau dokumen Word.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5MB.',
            'keterangan.min' => 'Keterangan minimal 10 karakter.'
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
        $totalDays = $startDate->diffInDays($endDate) + 1;

        // Validasi sisa cuti untuk kategori cuti tahunan
        if ($this->kategori === 'cuti') {
            $sisaCuti = $this->getSisaCutiTahunan();
            if ($totalDays > $sisaCuti) {
                $this->dispatch('swal', [
                    'title' => 'Cuti Tidak Cukup!',
                    'text' => "Anda hanya memiliki sisa cuti {$sisaCuti} hari, tetapi mengajukan {$totalDays} hari.",
                    'icon' => 'warning'
                ]);
                return;
            }
        }

        // Validasi sudah ada pengajuan di tanggal yang sama
        $existing = Presensi::where('user_detail_id', $user->user_detail_id)
            ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
            ->whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh'])
            ->exists();

        if ($existing) {
            $this->dispatch('swal', [
                'title' => 'Tanggal Sudah Diajukan!',
                'text' => 'Anda sudah memiliki pengajuan di rentang tanggal ini.',
                'icon' => 'warning'
            ]);
            return;
        }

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
            'text' => "Permohonan {$this->kategori} ({$totalDays} hari) telah diajukan dan menunggu persetujuan.",
            'icon' => 'success'
        ]);

        $this->reset(['tanggal_selesai', 'keterangan', 'lampiran']);
    }

    public function cancelPengajuan($id)
    {
        try {
            $presensi = Presensi::where('id', $id)
                ->where('user_detail_id', Auth::user()->user_detail_id)
                ->where('diverifikasi', false)
                ->firstOrFail();

            $presensi->delete();

            $this->dispatch('swal', [
                'title' => 'Dibatalkan!',
                'text' => 'Pengajuan Anda telah dibatalkan.',
                'icon' => 'success'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Gagal!',
                'text' => 'Pengajuan tidak ditemukan atau sudah diverifikasi.',
                'icon' => 'error'
            ]);
        }
    }

    public function showDetail($id)
    {
        $this->selectedDetail = Presensi::where('user_detail_id', Auth::user()->user_detail_id)
            ->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedDetail = null;
    }

    public function viewDocument()
    {
        if ($this->selectedDetail && $this->selectedDetail->foto_masuk) {
            $this->showDocumentViewer = true;
        }
    }

    public function closeDocumentViewer()
    {
        $this->showDocumentViewer = false;
    }

    public function getSisaCutiTahunan()
    {
        $user = Auth::user();
        if (!$user->user_detail_id) return 0;

        $cutiDigunakan = Presensi::where('user_detail_id', $user->user_detail_id)
            ->where('status', 'cuti')
            ->where('diverifikasi', true)
            ->whereYear('tanggal', date('Y'))
            ->count();

        return max(0, self::TOTAL_CUTI_TAHUNAN - $cutiDigunakan);
    }

    public function getStatistik()
    {
        $user = Auth::user();
        $year = date('Y');
        
        $defaultStats = [
            'izin' => 0,
            'sakit' => 0,
            'cuti' => 0,
            'wfh' => 0,
        ];

        if (!$user->user_detail_id) return $defaultStats;

        return [
            'izin' => Presensi::where('user_detail_id', $user->user_detail_id)
                ->where('status', 'izin')->whereYear('tanggal', $year)->count(),
            'sakit' => Presensi::where('user_detail_id', $user->user_detail_id)
                ->where('status', 'sakit')->whereYear('tanggal', $year)->count(),
            'cuti' => Presensi::where('user_detail_id', $user->user_detail_id)
                ->where('status', 'cuti')->whereYear('tanggal', $year)->count(),
            'wfh' => Presensi::where('user_detail_id', $user->user_detail_id)
                ->where('status', 'wfh')->whereYear('tanggal', $year)->count(),
        ];
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $user = Auth::user();
        
        $query = Presensi::where('user_detail_id', $user->user_detail_id)
            ->whereIn('status', ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh']);

        // Filter berdasarkan status verifikasi
        if ($this->filterStatus === 'pending') {
            $query->where('diverifikasi', false);
        } elseif ($this->filterStatus === 'approved') {
            $query->where('diverifikasi', true)->where('status', '!=', 'alpa');
        } elseif ($this->filterStatus === 'rejected') {
            // Pengajuan yang ditolak akan ditandai dengan status alpa namun tetap diverifikasi
            $query->where('diverifikasi', true)
                  ->where('keterangan', 'like', 'Ditolak:%');
        }

        $riwayatIzin = $query->orderBy('tanggal', 'desc')->limit(20)->get();

        return view('livewire.dashboard.presensi.izin', [
            'riwayatIzin' => $riwayatIzin,
            'sisaCuti' => $this->getSisaCutiTahunan(),
            'statistik' => $this->getStatistik(),
            'totalCutiTahunan' => self::TOTAL_CUTI_TAHUNAN,
        ]);
    }
}
