<?php

namespace App\Livewire\Dashboard\Presensi\Jadwal;

use Livewire\Component;
use App\Models\UserDetail;
use App\Models\JadwalKerja;
use App\Models\JadwalPegawai;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;

class Pegawai extends Component
{
    use WithPagination;

    public $search = '';
    public $filterUnit = '';
    public $selectedPegawai = [];
    public $selectedJadwal = '';
    public $startDate, $endDate;

    protected $rules = [
        'selectedJadwal' => 'required|exists:jadwal_kerja,id',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after_or_equal:startDate',
        'selectedPegawai' => 'required|array|min:1',
    ];

    public function mount()
    {
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->addMonths(1)->format('Y-m-d');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function assignJadwal()
    {
        $this->validate();

        $start = \Carbon\Carbon::parse($this->startDate);
        $end = \Carbon\Carbon::parse($this->endDate);
        $jadwal = JadwalKerja::find($this->selectedJadwal);

        DB::beginTransaction();
        try {
            foreach ($this->selectedPegawai as $userDetailId) {
                $current = $start->copy();
                while ($current <= $end) {
                    JadwalPegawai::updateOrCreate(
                        [
                            'user_detail_id' => $userDetailId,
                            'tanggal' => $current->format('Y-m-d'),
                        ],
                        [
                            'jadwal_kerja_id' => $jadwal->id,
                            'hari' => strtolower($current->translatedFormat('l')),
                            'libur' => in_array($current->dayOfWeek, [0, 6]), // Default libur Sabtu/Minggu
                        ]
                    );
                    $current->addDay();
                }
            }
            DB::commit();
            $this->selectedPegawai = [];
            $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Jadwal berhasil ditugaskan ke pegawai terpilih.', 'icon' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('swal', ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan: ' . $e->getMessage(), 'icon' => 'error']);
        }
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $pegawaiQuery = UserDetail::with(['user', 'detailPegawai'])
            ->whereHas('user', function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('username', 'like', '%' . $this->search . '%');
            });

        if ($this->filterUnit) {
            $pegawaiQuery->whereHas('detailPegawai', function($q) {
                $q->where('unit_kerja', $this->filterUnit);
            });
        }

        return view('livewire.dashboard.presensi.jadwal.pegawai', [
            'listPegawai' => $pegawaiQuery->paginate(10),
            'jadwals' => JadwalKerja::where('aktif', true)->get(),
            'units' => DB::table('detail_pegawai')->select('unit_kerja')->distinct()->pluck('unit_kerja')->filter(),
        ]);
    }
}
