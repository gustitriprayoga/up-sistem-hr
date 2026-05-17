<?php

namespace App\Livewire\Dashboard\MasterData\Fakultas;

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
    
    // Form properties
    public $fakultas_id = null;
    public $kode = '';
    public $nama = '';
    public $aktif = true;

    public $isModalOpen = false;
    public $modalMode = 'create'; // 'create' or 'edit'

    protected function rules()
    {
        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('fakultas', 'kode')->ignore($this->fakultas_id)],
            'nama' => ['required', 'string', 'max:255'],
            'aktif' => ['boolean'],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($mode = 'create')
    {
        $this->resetValidation();
        $this->modalMode = $mode;
        if ($mode === 'create') {
            $this->reset(['fakultas_id', 'kode', 'nama']);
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
        $fakultas = Fakultas::findOrFail($id);
        $this->fakultas_id = $fakultas->id;
        $this->kode = $fakultas->kode;
        $this->nama = $fakultas->nama;
        $this->aktif = (bool) $fakultas->aktif;
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            Fakultas::create($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data fakultas berhasil ditambahkan.']);
        } else {
            $fakultas = Fakultas::findOrFail($this->fakultas_id);
            $fakultas->update($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data fakultas berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function toggleAktif($id)
    {
        $fakultas = Fakultas::findOrFail($id);
        $fakultas->aktif = !$fakultas->aktif;
        $fakultas->save();
        
        $status = $fakultas->aktif ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('alert', ['type' => 'success', 'message' => "Fakultas berhasil {$status}."]);
    }

    public function delete($id)
    {
        $fakultas = Fakultas::findOrFail($id);
        if ($fakultas->prodis()->count() > 0) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Gagal menghapus! Fakultas ini masih memiliki Program Studi.']);
            return;
        }
        
        $fakultas->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data fakultas berhasil dihapus.']);
    }

    public function render()
    {
        $fakultas = Fakultas::where('nama', 'like', '%' . $this->search . '%')
            ->orWhere('kode', 'like', '%' . $this->search . '%')
            ->withCount('prodis')
            ->latest()
            ->paginate(10);

        return view('livewire.dashboard.master-data.fakultas.index', [
            'fakultasList' => $fakultas,
            'stats' => [
                'total' => Fakultas::count(),
                'aktif' => Fakultas::where('aktif', true)->count(),
                'nonaktif' => Fakultas::where('aktif', false)->count(),
            ]
        ]);
    }
}
