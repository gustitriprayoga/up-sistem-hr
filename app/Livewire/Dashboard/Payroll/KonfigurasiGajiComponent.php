<?php

namespace App\Livewire\Dashboard\Payroll;

use App\Models\UserDetail;
use App\Models\KomponenGaji;
use App\Models\KonfigurasiGajiPegawai;
use App\Models\UnitKerja;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class KonfigurasiGajiComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $filterUnit = '';
    public $filterRole = ''; // dosen, tendik
    public $showModal = false;
    
    // Pegawai yang sedang dikonfigurasi
    public $selectedUser;
    public $konfigurasi = []; // List komponen gaji yang aktif untuk user ini

    // Form fields untuk tambah komponen ke pegawai
    public $newKomponenId;
    public $newNilai = 0;

    // Untuk fitur bulk & copy
    public $sourceUserId;
    public $bulkUnitId;
    public $bulkKomponenId;
    public $bulkNilai = 0;

    protected $queryString = ['search', 'filterUnit', 'filterRole'];

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $query = UserDetail::with(['konfigurasiGaji.komponenGaji', 'unitKerja', 'user.roles'])
            ->where('aktif', true)
            ->where('nama_lengkap', 'like', '%' . $this->search . '%')
            ->when($this->filterUnit, function($q) {
                $q->where('unit_kerja_id', $this->filterUnit);
            })
            ->when($this->filterRole, function($q) {
                if ($this->filterRole == 'dosen') {
                    $q->whereHas('user.roles', fn($r) => $r->where('name', 'dosen'));
                } else {
                    $q->whereHas('user.roles', fn($r) => $r->where('name', '!=', 'dosen'));
                }
            });

        $pegawais = $query->paginate(10);

        // Calculate Stats
        $stats = [
            'total' => UserDetail::where('aktif', true)->count(),
            'configured' => UserDetail::where('aktif', true)->has('konfigurasiGaji')->count(),
            'pending' => UserDetail::where('aktif', true)->doesntHave('konfigurasiGaji')->count(),
            'total_budget' => KonfigurasiGajiPegawai::join('komponen_gaji', 'konfigurasi_gaji_pegawai.komponen_gaji_id', '=', 'komponen_gaji.id')
                ->selectRaw("SUM(CASE WHEN komponen_gaji.jenis = 'pendapatan' THEN nilai ELSE -nilai END) as total")
                ->value('total') ?? 0
        ];

        $units = UnitKerja::orderBy('nama')->get();
        $allKomponens = KomponenGaji::where('aktif', true)->orderBy('urutan')->get();
        
        // List pegawai untuk fitur copy (exclude selected)
        $otherPegawais = UserDetail::where('aktif', true)
            ->where('id', '!=', $this->selectedUser->id ?? '')
            ->orderBy('nama_lengkap')
            ->get();

        return view('livewire.dashboard.payroll.konfigurasi-gaji', [
            'pegawais' => $pegawais,
            'units' => $units,
            'allKomponens' => $allKomponens,
            'otherPegawais' => $otherPegawais,
            'stats' => $stats
        ]);
    }

    public function configure($userId)
    {
        $this->selectedUser = UserDetail::with(['konfigurasiGaji.komponenGaji', 'golongan'])->findOrFail($userId);
        $this->loadKonfigurasi();
        $this->showModal = true;
    }

    public function updatedNewKomponenId($value)
    {
        if (!$value) {
            $this->newNilai = 0;
            return;
        }

        $komponen = KomponenGaji::find($value);
        
        // Logika Auto-fill untuk Gaji Pokok (GAPOK)
        if ($komponen && $komponen->kode === 'GAPOK') {
            if ($this->selectedUser && $this->selectedUser->golongan) {
                $this->newNilai = $this->selectedUser->golongan->gaji_pokok_min ?? 0;
            }
        } else {
            $this->newNilai = $komponen->nilai_default ?? 0;
        }
    }

    public function loadKonfigurasi()
    {
        $this->konfigurasi = $this->selectedUser->konfigurasiGaji->toArray();
    }

    public function addKomponen()
    {
        $this->validate([
            'newKomponenId' => 'required|exists:komponen_gaji,id',
            'newNilai' => 'required|numeric|min:0'
        ]);

        // Cek apakah sudah ada
        $exists = KonfigurasiGajiPegawai::where('user_detail_id', $this->selectedUser->id)
            ->where('komponen_gaji_id', $this->newKomponenId)
            ->exists();

        if ($exists) {
            $this->addError('newKomponenId', 'Komponen ini sudah dikonfigurasi untuk pegawai ini.');
            return;
        }

        KonfigurasiGajiPegawai::create([
            'user_detail_id' => $this->selectedUser->id,
            'komponen_gaji_id' => $this->newKomponenId,
            'nilai' => $this->newNilai,
            'berlaku_mulai' => now()->startOfMonth(),
            'aktif' => true
        ]);

        $this->reset(['newKomponenId', 'newNilai']);
        $this->selectedUser->load('konfigurasiGaji.komponenGaji');
        $this->loadKonfigurasi();
        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Komponen gaji ditambahkan.', 'icon' => 'success']);
    }

    public function copyFromUser()
    {
        $this->validate([
            'sourceUserId' => 'required|exists:user_details,id'
        ]);

        $sourceConfigs = KonfigurasiGajiPegawai::where('user_detail_id', $this->sourceUserId)->get();
        
        if ($sourceConfigs->isEmpty()) {
            $this->dispatch('swal', ['title' => 'Gagal!', 'text' => 'Pegawai sumber tidak memiliki konfigurasi gaji.', 'icon' => 'error']);
            return;
        }

        foreach ($sourceConfigs as $config) {
            KonfigurasiGajiPegawai::updateOrCreate(
                [
                    'user_detail_id' => $this->selectedUser->id,
                    'komponen_gaji_id' => $config->komponen_gaji_id
                ],
                [
                    'nilai' => $config->nilai,
                    'berlaku_mulai' => now()->startOfMonth(),
                    'aktif' => true
                ]
            );
        }

        $this->reset('sourceUserId');
        $this->selectedUser->load('konfigurasiGaji.komponenGaji');
        $this->loadKonfigurasi();
        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Konfigurasi gaji berhasil disalin.', 'icon' => 'success']);
    }

    public function resetKonfigurasi()
    {
        KonfigurasiGajiPegawai::where('user_detail_id', $this->selectedUser->id)->delete();
        $this->selectedUser->load('konfigurasiGaji.komponenGaji');
        $this->loadKonfigurasi();
        $this->dispatch('swal', ['title' => 'Direset!', 'text' => 'Seluruh konfigurasi gaji telah dihapus.', 'icon' => 'success']);
    }

    public function bulkAddKomponen()
    {
        $this->validate([
            'bulkKomponenId' => 'required|exists:komponen_gaji,id',
            'bulkNilai' => 'required|numeric|min:0'
        ]);

        $query = UserDetail::where('aktif', true);
        if ($this->bulkUnitId) {
            $query->where('unit_kerja_id', $this->bulkUnitId);
        }

        $pegawais = $query->get();
        $count = 0;

        foreach ($pegawais as $p) {
            KonfigurasiGajiPegawai::updateOrCreate(
                [
                    'user_detail_id' => $p->id,
                    'komponen_gaji_id' => $this->bulkKomponenId
                ],
                [
                    'nilai' => $this->bulkNilai,
                    'berlaku_mulai' => now()->startOfMonth(),
                    'aktif' => true
                ]
            );
            $count++;
        }

        $this->reset(['bulkKomponenId', 'bulkNilai', 'bulkUnitId']);
        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => "Komponen gaji berhasil ditambahkan ke {$count} pegawai.", 'icon' => 'success']);
    }

    public function updateNilai($id, $nilai)
    {
        if (!is_numeric($nilai) || $nilai < 0) return;

        KonfigurasiGajiPegawai::find($id)->update(['nilai' => $nilai]);
        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Nilai diperbarui.', 'icon' => 'success']);
    }

    public function removeKomponen($id)
    {
        KonfigurasiGajiPegawai::find($id)->delete();
        $this->selectedUser->load('konfigurasiGaji.komponenGaji');
        $this->loadKonfigurasi();
        $this->dispatch('swal', ['title' => 'Dihapus!', 'text' => 'Komponen gaji dilepas.', 'icon' => 'success']);
    }
}
