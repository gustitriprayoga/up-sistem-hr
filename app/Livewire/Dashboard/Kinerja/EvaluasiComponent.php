<?php

namespace App\Livewire\Dashboard\Kinerja;

use Livewire\Component;
use App\Models\SkpTarget;
use App\Models\KinerjaPegawai;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class EvaluasiComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $tahun;

    // Evaluation Form
    public $showEvalModal = false;
    public $selectedSkpId;
    public $realisasi_kuantitas;
    public $realisasi_kualitas;
    public $umpan_balik;

    public function mount()
    {
        $this->tahun = date('Y');
    }

    public function openEval($id)
    {
        $skp = SkpTarget::findOrFail($id);
        $this->selectedSkpId = $id;
        
        $eval = KinerjaPegawai::where('skp_target_id', $id)->first();
        if ($eval) {
            $this->realisasi_kuantitas = $eval->realisasi_kuantitas;
            $this->realisasi_kualitas = $eval->realisasi_kualitas;
            $this->umpan_balik = $eval->umpan_balik_atasan;
        } else {
            $this->realisasi_kuantitas = $skp->target_kuantitas;
            $this->realisasi_kualitas = 100;
            $this->umpan_balik = '';
        }
        
        $this->showEvalModal = true;
    }

    public function saveEval()
    {
        $this->validate([
            'realisasi_kuantitas' => 'required|numeric',
            'realisasi_kualitas' => 'required|numeric|min:0|max:100',
        ]);

        KinerjaPegawai::updateOrCreate(
            ['skp_target_id' => $this->selectedSkpId],
            [
                'realisasi_kuantitas' => $this->realisasi_kuantitas,
                'realisasi_kualitas' => $this->realisasi_kualitas,
                'umpan_balik_atasan' => $this->umpan_balik,
                'nilai_capaian' => ($this->realisasi_kualitas + (($this->realisasi_kuantitas / SkpTarget::find($this->selectedSkpId)->target_kuantitas) * 100)) / 2
            ]
        );

        $this->dispatch('swal', ['title' => 'Tersimpan!', 'text' => 'Evaluasi kinerja berhasil diperbarui.', 'icon' => 'success']);
        $this->showEvalModal = false;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $targets = SkpTarget::with('kinerja')
            ->where('user_detail_id', Auth::user()->user_detail_id)
            ->where('tahun', $this->tahun)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.dashboard.kinerja.evaluasi-component', [
            'targets' => $targets
        ]);
    }
}
