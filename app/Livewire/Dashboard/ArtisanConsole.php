<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

#[Layout('layouts.blank')]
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
        // Prevent timeout and memory issues for heavy commands
        set_time_limit(300); 
        ini_set('memory_limit', '512M');

        Log::info("ArtisanConsole: Manual execution started for command: $cmd");
        $this->output = "--- SYSTEM_CORE: Initiating $cmd ---\n";
        
        try {
            $exitCode = Artisan::call($cmd, $params);
            $output = Artisan::output();
            
            // Limit output to prevent Livewire payload size issues
            if (strlen($output) > 50000) {
                $output = substr($output, 0, 50000) . "\n... [Output truncated due to size]";
            }

            $this->output .= $output;
            $this->output .= "\n--- PROCESS_FINISHED: EXIT_CODE($exitCode) ---\n";
            
            if (str_contains($cmd, 'fresh')) {
                $this->output .= "\n[CRITICAL] DATABASE_WIPED: Your current session has been terminated.\n";
                $this->output .= "[ACTION] Please refresh the page and login again.\n";
            }

            $this->dispatch('alert', ['type' => 'success', 'message' => "Execution of $cmd completed."]);
            Log::info("ArtisanConsole: Command $cmd finished with exit code $exitCode");
        } catch (\Exception $e) {
            $this->output .= "\n[FATAL_ERROR]: " . $e->getMessage();
            Log::error("ArtisanConsole Error: " . $e->getMessage());
            $this->dispatch('alert', ['type' => 'error', 'message' => "Execution failed. Check console output."]);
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
