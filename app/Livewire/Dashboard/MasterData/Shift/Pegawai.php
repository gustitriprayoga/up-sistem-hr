<?php

namespace App\Livewire\Dashboard\MasterData\Shift;

use App\Models\Shift;
use App\Models\PegawaiShift;
use App\Models\UserDetail;
use App\Models\UnitKerja;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

class Pegawai extends Component
{
    use WithPagination;

    public $search = '';
    public $filterUnit = '';
    public $filterShift = '';

    // Form
    public $showModal = false;
    public $editMode = false;
    public $assignmentId = null;

    public $user_detail_id = '';
    public $shift_id = '';
    public $tanggal_mulai;
    public $tanggal_selesai = null;
    public $hari_kerja = [];
    public $aktif = true;
    public $catatan = '';

    public $hariOptions = [
        'senin' => 'Senin',
        'selasa' => 'Selasa',
        'rabu' => 'Rabu',
        'kamis' => 'Kamis',
        'jumat' => 'Jumat',
        'sabtu' => 'Sabtu',
        'minggu' => 'Minggu',
    ];

    public function mount()
    {
        $this->tanggal_mulai = Carbon::today()->toDateString();
    }

    protected function rules()
    {
        return [
            'user_detail_id' => 'required|exists:user_details,id',
            'shift_id' => 'required|exists:shifts,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'hari_kerja' => 'nullable|array',
            'aktif' => 'boolean',
            'catatan' => 'nullable|string',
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
        $this->reset(['assignmentId', 'user_detail_id', 'shift_id', 'tanggal_selesai', 'catatan']);
        $this->tanggal_mulai = Carbon::today()->toDateString();
        $this->hari_kerja = [];
        $this->aktif = true;
        $this->editMode = false;
        $this->resetErrorBag();
    }

    public function edit($id)
    {
        $assignment = PegawaiShift::findOrFail($id);
        $this->assignmentId = $assignment->id;
        $this->user_detail_id = $assignment->user_detail_id;
        $this->shift_id = $assignment->shift_id;
        $this->tanggal_mulai = $assignment->tanggal_mulai?->toDateString();
        $this->tanggal_selesai = $assignment->tanggal_selesai?->toDateString();
        $this->hari_kerja = $assignment->hari_kerja ?? [];
        $this->aktif = $assignment->aktif;
        $this->catatan = $assignment->catatan;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $data = $this->validate();
        $data['hari_kerja'] = empty($this->hari_kerja) ? null : $this->hari_kerja;

        if ($this->editMode) {
            PegawaiShift::find($this->assignmentId)->update($data);
            $msg = 'Penugasan berhasil diperbarui.';
        } else {
            // Nonaktifkan penugasan aktif sebelumnya untuk pegawai ini
            PegawaiShift::where('user_detail_id', $this->user_detail_id)
                ->where('aktif', true)
                ->whereNull('tanggal_selesai')
                ->update(['aktif' => false, 'tanggal_selesai' => Carbon::yesterday()]);
            
            PegawaiShift::create($data);
            $msg = 'Pegawai berhasil ditugaskan ke shift.';
        }

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => $msg,
            'icon' => 'success'
        ]);

        $this->closeModal();
    }

    public function delete($id)
    {
        try {
            PegawaiShift::findOrFail($id)->delete();
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Penugasan dihapus.',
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

    public function toggleAktif($id)
    {
        $a = PegawaiShift::findOrFail($id);
        $a->update(['aktif' => !$a->aktif]);
        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => 'Status penugasan diperbarui.',
            'icon' => 'success'
        ]);
    }

    public function syncDefaultShifts()
    {
        $regulerShift = Shift::where('kode', 'SHIFT-REGULER')->first();
        if (!$regulerShift) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Shift Reguler tidak ditemukan. Silakan jalankan seeder.']);
            return;
        }

        $users = UserDetail::whereHas('user', function($q) {
            $q->role(['dosen', 'pegawai']);
        })->get();

        $count = 0;
        foreach ($users as $user) {
            // Cek apakah sudah punya shift aktif
            $hasShift = PegawaiShift::where('user_detail_id', $user->id)
                ->where('aktif', true)
                ->exists();

            if (!$hasShift) {
                PegawaiShift::create([
                    'user_detail_id' => $user->id,
                    'shift_id' => $regulerShift->id,
                    'tanggal_mulai' => Carbon::today(),
                    'aktif' => true,
                    'catatan' => 'Auto-sync sistem reguler'
                ]);
                $count++;
            }
        }

        $this->dispatch('swal', [
            'title' => 'Sync Selesai!',
            'text' => "$count pegawai berhasil diset ke Shift Reguler.",
            'icon' => 'success'
        ]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $assignments = PegawaiShift::with(['userDetail.user', 'userDetail.unitKerja', 'shift'])
            ->when($this->search, function($q) {
                $q->whereHas('userDetail.user', fn($u) => $u->where('name', 'like', "%{$this->search}%"))
                  ->orWhereHas('userDetail', fn($u) => $u->where('nik', 'like', "%{$this->search}%"));
            })
            ->when($this->filterUnit, fn($q) => $q->whereHas('userDetail', fn($u) => $u->where('unit_kerja_id', $this->filterUnit)))
            ->when($this->filterShift, fn($q) => $q->where('shift_id', $this->filterShift))
            ->orderBy('aktif', 'desc')
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(15);

        return view('livewire.dashboard.master-data.shift.pegawai', [
            'assignments' => $assignments,
            'pegawaiList' => UserDetail::with('user')->whereHas('user')->orderBy('nik')->get(),
            'shiftList' => Shift::where('aktif', true)->orderBy('jam_masuk')->get(),
            'unitList' => UnitKerja::where('aktif', true)->orderBy('nama')->get(),
            'totalAktif' => PegawaiShift::where('aktif', true)->count(),
            'totalPegawai' => PegawaiShift::where('aktif', true)->distinct('user_detail_id')->count('user_detail_id'),
        ]);
    }
}
