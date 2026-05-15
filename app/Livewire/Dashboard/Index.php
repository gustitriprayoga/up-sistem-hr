<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\UserDetail;
use App\Models\User;
use App\Models\Fakultas;
use App\Models\Prodi;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    public $totalPegawai = 0;
    public $totalFakultas = 0;
    public $totalProdi = 0;
    public $totalUser = 0;

    public function mount()
    {
        $this->totalPegawai = UserDetail::count();
        $this->totalFakultas = Fakultas::count();
        $this->totalProdi = Prodi::count();
        $this->totalUser = User::count();
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}
