<?php

namespace App\Livewire\Dashboard\MasterData\Golongan;

use App\Models\Golongan;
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
    public $golongan_id = null;
    public $kode = '';
    public $nama = '';
    public $pangkat = '';
    public $gaji_pokok_min = 0;
    public $gaji_pokok_max = 0;

    public $isModalOpen = false;
    public $modalMode = 'create';

    protected function rules()
    {
        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('golongan', 'kode')->ignore($this->golongan_id)],
            'nama' => ['required', 'string', 'max:255'],
            'pangkat' => ['required', 'string', 'max:100'],
            'gaji_pokok_min' => ['nullable', 'numeric', 'min:0'],
            'gaji_pokok_max' => ['nullable', 'numeric', 'min:0'],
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
            $this->reset(['golongan_id', 'kode', 'nama', 'pangkat']);
            $this->gaji_pokok_min = 0;
            $this->gaji_pokok_max = 0;
        }
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $golongan = Golongan::findOrFail($id);
        $this->golongan_id = $golongan->id;
        $this->kode = $golongan->kode;
        $this->nama = $golongan->nama;
        $this->pangkat = $golongan->pangkat;
        $this->gaji_pokok_min = $golongan->gaji_pokok_min;
        $this->gaji_pokok_max = $golongan->gaji_pokok_max;
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            Golongan::create($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data golongan berhasil ditambahkan.']);
        } else {
            $golongan = Golongan::findOrFail($this->golongan_id);
            $golongan->update($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data golongan berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $golongan = Golongan::findOrFail($id);
        $golongan->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data golongan berhasil dihapus.']);
    }

    public function render()
    {
        $golonganList = Golongan::where('nama', 'like', '%' . $this->search . '%')
            ->orWhere('kode', 'like', '%' . $this->search . '%')
            ->orWhere('pangkat', 'like', '%' . $this->search . '%')
            ->orderBy('kode') // Biasanya golongan diurutkan berdasarkan kode, misal II/a, II/b
            ->paginate(10);

        return view('livewire.dashboard.master-data.golongan.index', [
            'golonganList' => $golonganList,
            'stats' => [
                'total' => Golongan::count(),
            ]
        ]);
    }
}
