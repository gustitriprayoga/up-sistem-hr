<?php

namespace App\Livewire\Dashboard\Kinerja;

use Livewire\Component;
use App\Models\SkpTarget;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class SkpComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $tahun;
    public $semester = 1;

    // Form Properties
    public $showModal = false;
    public $isEdit = false;
    public $selectedId;
    public $judul_target;
    public $deskripsi;
    public $target_kuantitas;
    public $satuan_kuantitas = 'Laporan';
    public $target_kualitas = 100;

    public function mount()
    {
        $this->tahun = date('Y');
    }

    public function create()
    {
        $this->reset(['judul_target', 'deskripsi', 'target_kuantitas', 'selectedId']);
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'judul_target' => 'required|min:5',
            'target_kuantitas' => 'required|numeric|min:1',
            'satuan_kuantitas' => 'required',
            'tahun' => 'required|numeric',
        ]);

        SkpTarget::updateOrCreate(
            ['id' => $this->selectedId],
            [
                'user_detail_id' => Auth::user()->user_detail_id,
                'judul_target' => $this->judul_target,
                'deskripsi' => $this->deskripsi,
                'tahun' => $this->tahun,
                'semester' => $this->semester,
                'target_kuantitas' => $this->target_kuantitas,
                'satuan_kuantitas' => $this->satuan_kuantitas,
                'target_kualitas' => $this->target_kualitas,
                'status' => 'draft'
            ]
        );

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => $this->isEdit ? 'Target SKP diperbarui.' : 'Target SKP berhasil ditambahkan.',
            'icon' => 'success'
        ]);

        $this->showModal = false;
    }

    public function edit($id)
    {
        $skp = SkpTarget::findOrFail($id);
        $this->selectedId = $id;
        $this->judul_target = $skp->judul_target;
        $this->deskripsi = $skp->deskripsi;
        $this->target_kuantitas = $skp->target_kuantitas;
        $this->satuan_kuantitas = $skp->satuan_kuantitas;
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function delete($id)
    {
        SkpTarget::findOrFail($id)->delete();
        $this->dispatch('swal', ['title' => 'Dihapus!', 'text' => 'Target SKP telah dihapus.', 'icon' => 'success']);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $targets = SkpTarget::where('user_detail_id', Auth::user()->user_detail_id)
            ->where('tahun', $this->tahun)
            ->where('semester', $this->semester)
            ->when($this->search, function($q) {
                $q->where('judul_target', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.dashboard.kinerja.skp-component', [
            'targets' => $targets
        ]);
    }
}
