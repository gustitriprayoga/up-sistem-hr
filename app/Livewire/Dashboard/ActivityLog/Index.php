<?php

namespace App\Livewire\Dashboard\ActivityLog;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;
use Livewire\Attributes\Layout;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $event_filter = '';
    public $subject_filter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'event_filter' => ['as' => 'event', 'except' => ''],
        'subject_filter' => ['as' => 'subject', 'except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clearLogs()
    {
        // Fitur opsional: Hapus log lama (misal lebih dari 30 hari)
        // Activity::where('created_at', '<', now()->subDays(30))->delete();
        $this->dispatch('alert', ['type' => 'info', 'message' => 'Fitur pembersihan log belum diaktifkan demi keamanan.']);
    }

    public function render()
    {
        $query = Activity::with('causer')
            ->latest();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhere('properties', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->event_filter) {
            $query->where('event', $this->event_filter);
        }

        if ($this->subject_filter) {
            $query->where('subject_type', 'like', '%' . $this->subject_filter . '%');
        }

        $events = Activity::select('event')->distinct()->pluck('event')->filter();
        $subjects = Activity::select('subject_type')->distinct()->pluck('subject_type')->filter();

        return view('livewire.dashboard.activity-log.index', [
            'logs' => $query->paginate(15),
            'events' => $events,
            'subjects' => $subjects
        ]);
    }
}
