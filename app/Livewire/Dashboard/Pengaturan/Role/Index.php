<?php

namespace App\Livewire\Dashboard\Pengaturan\Role;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rule;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    
    // Form properties
    public $role_id = null;
    public $name = '';
    public $guard_name = 'web';
    public $selectedPermissions = [];

    public $isModalOpen = false;
    public $modalMode = 'create';

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($this->role_id)],
            'guard_name' => ['required', 'string', 'max:255'],
            'selectedPermissions' => ['array'],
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
            $this->reset(['role_id', 'name', 'selectedPermissions']);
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
        $role = Role::findOrFail($id);
        $this->role_id = $role->id;
        $this->name = $role->name;
        $this->guard_name = $role->guard_name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        if ($this->modalMode === 'create') {
            $role = Role::create([
                'name' => $this->name,
                'guard_name' => $this->guard_name,
            ]);
            $role->syncPermissions($this->selectedPermissions);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Role berhasil ditambahkan beserta hak aksesnya.']);
        } else {
            $role = Role::findOrFail($this->role_id);
            $role->update([
                'name' => $this->name,
                'guard_name' => $this->guard_name,
            ]);
            $role->syncPermissions($this->selectedPermissions);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Role dan hak akses berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Role berhasil dihapus.']);
    }

    public function render()
    {
        $roles = Role::with('permissions')
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate(10);
            
        $permissions = Permission::orderBy('name')->get();

        return view('livewire.dashboard.pengaturan.role.index', [
            'roles' => $roles,
            'permissionsList' => $permissions,
            'stats' => [
                'total' => Role::count(),
            ]
        ]);
    }
}
