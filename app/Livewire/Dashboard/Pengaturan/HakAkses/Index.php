<?php

namespace App\Livewire\Dashboard\Pengaturan\HakAkses;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Spatie\Permission\Models\Role;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    
    // Form properties
    public $user_id = null;
    public $name = '';
    public $username = '';
    public $selectedRoles = [];

    public $isModalOpen = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->reset(['user_id', 'name', 'username', 'selectedRoles']);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        
        // Dapatkan role yang dimiliki user
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        
        $this->isModalOpen = true;
    }

    public function save()
    {
        $user = User::findOrFail($this->user_id);
        
        // Pastikan tidak ada user yang kehilangan semua role sama sekali jika itu dilarang, 
        // tapi secara fungsional syncRoles bisa menerima array kosong.
        
        // Mencegah admin menghapus hak akses dirinya sendiri secara tidak sengaja
        if ($user->id === auth()->id() && !in_array('admin', $this->selectedRoles)) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Anda tidak dapat menghapus hak akses admin dari akun Anda sendiri.']);
            return;
        }

        $user->syncRoles($this->selectedRoles);
        
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Hak akses (Role) pengguna berhasil diperbarui.']);
        $this->closeModal();
    }

    public function render()
    {
        $users = User::with('roles')
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('username', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate(12);

        $rolesList = Role::orderBy('name')->get();

        return view('livewire.dashboard.pengaturan.hak-akses.index', [
            'users' => $users,
            'rolesList' => $rolesList,
            'stats' => [
                'total' => User::count(),
                'admin' => User::role('admin')->count(),
            ]
        ]);
    }
}
