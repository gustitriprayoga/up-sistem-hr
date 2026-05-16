<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class ArtisanConsole extends Component
{
    public $output = 'System core ready. Awaiting input...';
    public $command = '';

    public function mount()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function runCommand($cmd, $params = [])
    {
        $this->output = "Executing: php artisan $cmd " . json_encode($params) . "...\n";
        
        try {
            Artisan::call($cmd, $params);
            $this->output .= Artisan::output();
            $this->dispatch('alert', ['type' => 'success', 'message' => "Command $cmd executed successfully."]);
        } catch (\Exception $e) {
            $this->output .= "Error: " . $e->getMessage();
            $this->dispatch('alert', ['type' => 'error', 'message' => "Failed to execute $cmd."]);
        }
    }

    public function runCustomCommand()
    {
        if (empty($this->command)) return;
        
        $this->runCommand($this->command);
        $this->command = '';
    }

    public function render()
    {
        return view('livewire.dashboard.artisan-console');
    }
}
