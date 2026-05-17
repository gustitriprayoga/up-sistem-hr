<?php

namespace App\Livewire\Dashboard\MasterData\Prodi;

use App\Models\Prodi;
use App\Models\Fakultas;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Validation\Rule;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $fakultas_filter = '';
    
    // Form properties
    public $prodi_id = null;
    public $fakultas_id = '';
    public $kode = '';
    public $nama = '';
    public $jenjang = 'S1';
    public $aktif = true;

    public $isModalOpen = false;
    public $modalMode = 'create'; // 'create' or 'edit'

    protected function rules()
    {
        return [
            'fakultas_id' => ['required', 'exists:fakultas,id'],
            'kode' => ['required', 'string', 'max:50', Rule::unique('prodi', 'kode')->ignore($this->prodi_id)],
            'nama' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', 'max:20'],
            'aktif' => ['boolean'],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFakultasFilter()
    {
        $this->resetPage();
    }

    public function openModal($mode = 'create')
    {
        $this->resetValidation();
        $this->modalMode = $mode;
        if ($mode === 'create') {
            $this->reset(['prodi_id', 'fakultas_id', 'kode', 'nama']);
            $this->jenjang = 'S1';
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
        $prodi = Prodi::findOrFail($id);
        $this->prodi_id = $prodi->id;
        $this->fakultas_id = $prodi->fakultas_id;
        $this->kode = $prodi->kode;
        $this->nama = $prodi->nama;
        $this->jenjang = $prodi->jenjang;
        $this->aktif = (bool) $prodi->aktif;
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            Prodi::create($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data Program Studi berhasil ditambahkan.']);
        } else {
            $prodi = Prodi::findOrFail($this->prodi_id);
            $prodi->update($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data Program Studi berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function toggleAktif($id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->aktif = !$prodi->aktif;
        $prodi->save();
        
        $status = $prodi->aktif ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('alert', ['type' => 'success', 'message' => "Program Studi berhasil {$status}."]);
    }

    public function delete($id)
    {
        $prodi = Prodi::findOrFail($id);
        // Implementasi pengecekan relasi dengan dosen/mahasiswa bisa ditambahkan di sini nantinya
        $prodi->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data Program Studi berhasil dihapus.']);
    }

    public function render()
    {
        $query = Prodi::with('fakultas')
            ->where(function($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('kode', 'like', '%' . $this->search . '%');
            });

        if ($this->fakultas_filter) {
            $query->where('fakultas_id', $this->fakultas_filter);
        }

        $prodi = $query->latest()->paginate(10);
        $fakultasList = Fakultas::orderBy('nama')->get();

        return view('livewire.dashboard.master-data.prodi.index', [
            'prodiList' => $prodi,
            'fakultasList' => $fakultasList,
            'stats' => [
                'total' => Prodi::count(),
                'aktif' => Prodi::where('aktif', true)->count(),
                'nonaktif' => Prodi::where('aktif', false)->count(),
            ]
        ]);
    }
}
