<?php

namespace App\Livewire\Dashboard\Pegawai;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\UserDetail;
use App\Services\SainsApiService;
use Livewire\Attributes\Layout;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $role_filter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'role_filter' => ['as' => 'role', 'except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public $showSyncModal = false;
    public $syncPreview = null;
    public $syncProgress = [
        'is_running' => false,
        'current_endpoint' => '',
        'current_page' => 1,
        'total_pages' => 0,
        'total_imported' => 0,
        'percentage' => 0
    ];

    public function startSync()
    {
        $apiService = app(SainsApiService::class);
        $this->syncPreview = $apiService->getSyncPreview();
        $this->showSyncModal = true;
    }

    public function executeSync()
    {
        if ($this->syncProgress['is_running']) return;

        $this->syncProgress['is_running'] = true;
        $this->syncProgress['current_endpoint'] = 'listpegawai';
        $this->syncProgress['current_page'] = 1;
        $this->syncProgress['total_imported'] = 0;
        
        $this->processNextPage();
    }

    public function processNextPage()
    {
        $apiService = app(SainsApiService::class);
        $endpoint = $this->syncProgress['current_endpoint'];
        $page = $this->syncProgress['current_page'];
        $idKey = ($endpoint === 'listpegawai') ? 'nip' : 'nidn';

        $result = $apiService->syncPage($endpoint, $page, $idKey);

        $this->syncProgress['total_imported'] += $result['imported'];
        $this->syncProgress['total_pages'] = $result['total_pages'];
        
        if ($result['total_pages'] > 0) {
            $this->syncProgress['percentage'] = round(($page / $result['total_pages']) * 100);
        }

        if ($result['has_more']) {
            $this->syncProgress['current_page']++;
            // Use browser event to trigger next page to avoid PHP timeout
            $this->dispatch('sync-next-page');
        } else {
            // Check if we need to switch to Dosen after Pegawai
            if ($endpoint === 'listpegawai') {
                $this->syncProgress['current_endpoint'] = 'listdosen';
                $this->syncProgress['current_page'] = 1;
                $this->dispatch('sync-next-page');
            } else {
                $this->syncProgress['is_running'] = false;
                $this->showSyncModal = false;
                $this->dispatch('alert', [
                    'type' => 'success', 
                    'message' => "Sinkronisasi selesai! Total " . $this->syncProgress['total_imported'] . " data diproses."
                ]);
                $this->reset('syncProgress');
            }
        }
    }

    public function render()
    {
        $baseQuery = User::role(['pegawai', 'dosen']);
        
        $stats = [
            'total' => $baseQuery->count(),
            'dosen' => User::role('dosen')->count(),
            'pegawai' => User::role('pegawai')->count(),
        ];

        $query = User::role(['pegawai', 'dosen'])
            ->with(['userDetail.detailPegawai', 'userDetail.detailDosen', 'roles'])
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('username', 'like', '%' . $this->search . '%');
            });

        if ($this->role_filter) {
            $query->role($this->role_filter);
        }

        return view('livewire.dashboard.pegawai.index', [
            'users' => $query->paginate(12),
            'stats' => $stats
        ]);
    }
}
