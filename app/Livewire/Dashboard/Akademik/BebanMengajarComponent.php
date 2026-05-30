<?php

namespace App\Livewire\Dashboard\Akademik;

use Livewire\Component;
use App\Models\BebanMengajar;
use App\Models\UserDetail;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class BebanMengajarComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $semesterFilter = 'Ganjil 2024/2025';
    
    // Form Properties
    public $showModal = false;
    public $isEdit = false;
    public $selectedId;
    public $user_detail_id;
    public $kode_matkul;
    public $nama_matkul;
    public $sks;
    public $semester;
    public $honor_per_sks = 50000;

    public function mount()
    {
        $this->semester = $this->semesterFilter;
    }

    public function create()
    {
        $this->reset(['user_detail_id', 'kode_matkul', 'nama_matkul', 'sks', 'selectedId']);
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'user_detail_id' => 'required',
            'kode_matkul' => 'required',
            'nama_matkul' => 'required',
            'sks' => 'required|numeric',
            'honor_per_sks' => 'required|numeric',
        ]);

        BebanMengajar::updateOrCreate(
            ['id' => $this->selectedId],
            [
                'user_detail_id' => $this->user_detail_id,
                'kode_matkul' => $this->kode_matkul,
                'nama_matkul' => $this->nama_matkul,
                'sks' => $this->sks,
                'semester' => $this->semester,
                'honor_per_sks' => $this->honor_per_sks,
                'total_honor' => $this->sks * $this->honor_per_sks,
            ]
        );

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => 'Data beban mengajar telah disimpan.',
            'icon' => 'success'
        ]);

        $this->showModal = false;
    }

    public function delete($id)
    {
        BebanMengajar::findOrFail($id)->delete();
        $this->dispatch('swal', ['title' => 'Dihapus!', 'text' => 'Beban mengajar dihapus.', 'icon' => 'success']);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $beban = BebanMengajar::with('userDetail.user')
            ->where('semester', $this->semesterFilter)
            ->when($this->search, function($q) {
                $q->whereHas('userDetail.user', function($qu) {
                    $qu->where('name', 'like', '%' . $this->search . '%');
                })->orWhere('nama_matkul', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $dosens = UserDetail::whereHas('user', function($q) {
                $q->whereHas('roles', function($r) {
                    $r->where('name', 'dosen');
                });
            })->get();

        return view('livewire.dashboard.akademik.beban-mengajar-component', [
            'beban' => $beban,
            'dosens' => $dosens
        ]);
    }
}
