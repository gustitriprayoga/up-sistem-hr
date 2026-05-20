<?php

namespace App\Livewire\Dashboard\MasterData\StatusKepegawaian;

use App\Models\StatusKepegawaian;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Validation\Rule;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    // Search & Filter
    public string $search = '';

    // Modal State
    public bool $isModalOpen = false;
    public string $modalMode = 'create'; // 'create' or 'edit'

    // Form Fields
    public ?string $status_id = null;
    public string $kode = '';
    public string $nama = '';
    public string $deskripsi = '';

    protected function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('status_kepegawaian', 'kode')->ignore($this->status_id)],
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function messages(): array
    {
        return [
            'kode.required' => 'Kode status wajib diisi.',
            'kode.unique' => 'Kode status sudah digunakan.',
            'nama.required' => 'Nama status wajib diisi.',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openModal(string $mode = 'create'): void
    {
        $this->resetValidation();
        $this->modalMode = $mode;
        if ($mode === 'create') {
            $this->reset(['status_id', 'kode', 'nama', 'deskripsi']);
        }
        $this->isModalOpen = true;
    }

    public function closeModal(): void
    {
        $this->isModalOpen = false;
    }

    public function edit(string $id): void
    {
        $status = StatusKepegawaian::findOrFail($id);
        $this->status_id = $status->id;
        $this->kode = $status->kode;
        $this->nama = $status->nama;
        $this->deskripsi = $status->deskripsi ?? '';
        
        $this->openModal('edit');
    }

    public function save(): void
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            StatusKepegawaian::create([
                'kode' => strtoupper($validatedData['kode']),
                'nama' => $validatedData['nama'],
                'deskripsi' => $validatedData['deskripsi'],
            ]);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Status kepegawaian berhasil ditambahkan.']);
        } else {
            $status = StatusKepegawaian::findOrFail($this->status_id);
            $status->update([
                'kode' => strtoupper($validatedData['kode']),
                'nama' => $validatedData['nama'],
                'deskripsi' => $validatedData['deskripsi'],
            ]);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Status kepegawaian berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function delete(string $id): void
    {
        $status = StatusKepegawaian::findOrFail($id);
        $status->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Status kepegawaian berhasil dihapus.']);
    }

    public function render()
    {
        $statusList = StatusKepegawaian::query()
            ->when($this->search, fn($q) => $q->where('nama', 'like', "%{$this->search}%")
                ->orWhere('kode', 'like', "%{$this->search}%"))
            ->orderBy('kode')
            ->paginate(10);

        return view('livewire.dashboard.master-data.status-kepegawaian.index', [
            'statusList' => $statusList,
            'stats' => [
                'total' => StatusKepegawaian::count(),
            ]
        ]);
    }
}
