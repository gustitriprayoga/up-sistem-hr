<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\UserDetail;
use App\Models\User;
use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    public $totalPegawai = 0;
    public $totalFakultas = 0;
    public $totalProdi = 0;
    public $totalUser = 0;
    public $isProfileIncomplete = false;

    public function mount()
    {
        $user = Auth::user();
        $this->totalPegawai = UserDetail::count();
        $this->totalFakultas = Fakultas::count();
        $this->totalProdi = Prodi::count();
        $this->totalUser = User::count();

        // Cek Kelengkapan Profil (Hingga Finansial)
        if (!$user->user_detail_id) {
            $this->isProfileIncomplete = true;
        } else {
            $detail = $user->userDetail;
            $mandatoryFields = [
                'nama_lengkap', 'nik', 'tempat_lahir', 'tanggal_lahir', 
                'jenis_kelamin', 'agama_id', 'no_hp', 'alamat_ktp',
                'bank_id', 'no_rekening'
            ];

            foreach ($mandatoryFields as $field) {
                if (empty($detail->$field)) {
                    $this->isProfileIncomplete = true;
                    break;
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}
