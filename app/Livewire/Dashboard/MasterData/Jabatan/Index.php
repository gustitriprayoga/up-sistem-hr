<?php

namespace App\Livewire\Dashboard\MasterData\Jabatan;

use App\Models\Jabatan;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Validation\Rule;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $jenis_filter = '';
    
    // Form properties
    public $jabatan_id = null;
    public $kode = '';
    public $nama = '';
    public $jenis = 'Struktural'; // Akademik, Struktural, Fungsional
    public $level = null;
    public $tunjangan = 0;
    public $deskripsi = '';
    public $aktif = true;

    public $isModalOpen = false;
    public $modalMode = 'create';

    protected function rules()
    {
        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('jabatan', 'kode')->ignore($this->jabatan_id)],
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:50'],
            'level' => ['nullable', 'integer'],
            'tunjangan' => ['nullable', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'aktif' => ['boolean'],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingJenisFilter()
    {
        $this->resetPage();
    }

    public function openModal($mode = 'create')
    {
        $this->resetValidation();
        $this->modalMode = $mode;
        if ($mode === 'create') {
            $this->reset(['jabatan_id', 'kode', 'nama', 'level', 'deskripsi']);
            $this->jenis = 'Struktural';
            $this->tunjangan = 0;
            $this->aktif = true;
        }
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $this->jabatan_id = $jabatan->id;
        $this->kode = $jabatan->kode;
        $this->nama = $jabatan->nama;
        $this->jenis = $jabatan->jenis;
        $this->level = $jabatan->level;
        $this->tunjangan = $jabatan->tunjangan;
        $this->deskripsi = $jabatan->deskripsi;
        $this->aktif = (bool) $jabatan->aktif;
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            Jabatan::create($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data jabatan berhasil ditambahkan.']);
        } else {
            $jabatan = Jabatan::findOrFail($this->jabatan_id);
            $jabatan->update($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data jabatan berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function toggleAktif($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->aktif = !$jabatan->aktif;
        $jabatan->save();
        
        $status = $jabatan->aktif ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('alert', ['type' => 'success', 'message' => "Jabatan berhasil {$status}."]);
    }

    public function delete($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data jabatan berhasil dihapus.']);
    }

    public function render()
    {
        $query = Jabatan::query()
            ->where(function($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('kode', 'like', '%' . $this->search . '%');
            });

        if ($this->jenis_filter) {
            $query->where('jenis', $this->jenis_filter);
        }

        $jabatanList = $query->latest()->paginate(10);
        
        // Asumsi jenis jabatan yang ada dari model atau statis
        $jenisList = Jabatan::select('jenis')->distinct()->pluck('jenis')->filter();
        if ($jenisList->isEmpty()) {
            $jenisList = collect(['Struktural', 'Akademik', 'Fungsional']);
        }

        return view('livewire.dashboard.master-data.jabatan.index', [
            'jabatanList' => $jabatanList,
            'jenisList' => $jenisList,
            'stats' => [
                'total' => Jabatan::count(),
                'aktif' => Jabatan::where('aktif', true)->count(),
            ]
        ]);
    }
}
