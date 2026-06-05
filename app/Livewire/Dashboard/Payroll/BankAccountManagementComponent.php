<?php

declare(strict_types=1);

namespace App\Livewire\Dashboard\Payroll;

use App\Models\UserDetail;
use App\Models\Bank;
use App\Services\Payroll\BankTransferService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;

class BankAccountManagementComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $filterBank = '';
    public $filterStatus = 'all'; // all, with_account, without_account
    
    // Edit Modal
    public $showEditModal = false;
    public $editingUserId = null;
    public $editBankId = '';
    public $editNoRekening = '';
    public $editNamaRekening = '';
    public $validationError = '';
    
    // Stats
    public $stats = [];

    public function mount()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $total = UserDetail::whereHas('user', function($q) {
            $q->whereIn('role', ['pegawai', 'dosen']);
        })->count();
        
        $withAccount = UserDetail::whereHas('user', function($q) {
            $q->whereIn('role', ['pegawai', 'dosen']);
        })->whereNotNull('no_rekening')->count();
        
        $this->stats = [
            'total' => $total,
            'with_account' => $withAccount,
            'without_account' => $total - $withAccount,
            'percentage' => $total > 0 ? round(($withAccount / $total) * 100, 1) : 0
        ];
    }

    public function openEditModal($userId)
    {
        $user = UserDetail::with('bank')->find($userId);
        
        if (!$user) {
            $this->dispatch('swal', [
                'title' => 'Error!',
                'text' => 'Data pegawai tidak ditemukan.',
                'icon' => 'error'
            ]);
            return;
        }
        
        $this->editingUserId = $userId;
        $this->editBankId = $user->bank_id ?? '';
        $this->editNoRekening = $user->no_rekening ?? '';
        $this->editNamaRekening = $user->nama_rekening ?? $user->nama_lengkap;
        $this->validationError = '';
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset(['editingUserId', 'editBankId', 'editNoRekening', 'editNamaRekening', 'validationError']);
    }

    public function saveAccount()
    {
        // Validation
        if (empty($this->editBankId)) {
            $this->validationError = 'Bank harus dipilih';
            return;
        }
        
        if (empty($this->editNoRekening)) {
            $this->validationError = 'Nomor rekening harus diisi';
            return;
        }
        
        if (empty($this->editNamaRekening)) {
            $this->validationError = 'Nama rekening harus diisi';
            return;
        }
        
        // Validate account number format
        $bank = Bank::find($this->editBankId);
        $bankCode = strtoupper(str_replace(' ', '_', $bank->nama ?? ''));
        
        $service = app(BankTransferService::class);
        if (!$service->validateAccountNumber($bankCode, $this->editNoRekening)) {
            $this->validationError = "Format nomor rekening tidak valid untuk bank {$bank->nama}";
            return;
        }
        
        // Clean phone number format
        $cleanedRekening = preg_replace('/[^0-9]/', '', $this->editNoRekening);
        
        // Update
        try {
            DB::beginTransaction();
            
            $user = UserDetail::find($this->editingUserId);
            $user->update([
                'bank_id' => $this->editBankId,
                'no_rekening' => $cleanedRekening,
                'nama_rekening' => strtoupper($this->editNamaRekening)
            ]);
            
            DB::commit();
            
            $this->dispatch('swal', [
                'title' => 'Berhasil!',
                'text' => 'Data rekening berhasil diupdate.',
                'icon' => 'success'
            ]);
            
            $this->closeEditModal();
            $this->loadStats();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->validationError = 'Gagal menyimpan: ' . $e->getMessage();
        }
    }

    public function deleteAccount($userId)
    {
        try {
            $user = UserDetail::find($userId);
            $user->update([
                'bank_id' => null,
                'no_rekening' => null,
                'nama_rekening' => null
            ]);
            
            $this->dispatch('swal', [
                'title' => 'Dihapus!',
                'text' => 'Data rekening berhasil dihapus.',
                'icon' => 'success'
            ]);
            
            $this->loadStats();
            
        } catch (\Exception $e) {
            $this->dispatch('swal', [
                'title' => 'Error!',
                'text' => 'Gagal menghapus: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $query = UserDetail::with(['bank', 'user', 'unitKerja'])
            ->whereHas('user', function($q) {
                $q->whereIn('role', ['pegawai', 'dosen']);
            })
            ->when($this->search, function($q) {
                $q->where(function($query) {
                    $query->where('nama_lengkap', 'like', '%' . $this->search . '%')
                          ->orWhere('nik', 'like', '%' . $this->search . '%')
                          ->orWhere('no_rekening', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterBank, function($q) {
                $q->where('bank_id', $this->filterBank);
            })
            ->when($this->filterStatus === 'with_account', function($q) {
                $q->whereNotNull('no_rekening');
            })
            ->when($this->filterStatus === 'without_account', function($q) {
                $q->whereNull('no_rekening');
            });
        
        $employees = $query->orderBy('nama_lengkap')->paginate(20);
        $banks = Bank::orderBy('nama')->get();
        
        return view('livewire.dashboard.payroll.bank-account-management', [
            'employees' => $employees,
            'banks' => $banks
        ]);
    }
}
