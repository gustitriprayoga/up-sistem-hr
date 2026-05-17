<?php

namespace App\Livewire\Dashboard\Pengaturan\Permission;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rule;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    
    // Form properties
    public $permission_id = null;
    public $name = '';
    public $guard_name = 'web';

    public $isModalOpen = false;
    public $modalMode = 'create';

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($this->permission_id)],
            'guard_name' => ['required', 'string', 'max:255'],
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
            $this->reset(['permission_id', 'name']);
            $this->guard_name = 'web';
        }
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        $this->permission_id = $permission->id;
        $this->name = $permission->name;
        $this->guard_name = $permission->guard_name;
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            Permission::create($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Hak akses berhasil ditambahkan.']);
        } else {
            $permission = Permission::findOrFail($this->permission_id);
            $permission->update($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Hak akses berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Hak akses berhasil dihapus.']);
    }

    public function render()
    {
        $permissions = Permission::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.dashboard.pengaturan.permission.index', [
            'permissions' => $permissions,
            'stats' => [
                'total' => Permission::count(),
            ]
        ]);
    }
}
