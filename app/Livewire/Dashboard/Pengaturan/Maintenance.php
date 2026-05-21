<?php

namespace App\Livewire\Dashboard\Pengaturan;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

#[Layout('layouts.dashboard')]
class Maintenance extends Component
{
    public bool $maintenanceMode = false;
    public string $maintenanceMessage = 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.';
    public array $whitelistedIps = [];
    public string $newIp = '';

    protected $rules = [
        'maintenanceMessage' => 'required|string|max:500',
        'newIp' => 'nullable|ip',
    ];

    public function mount(): void
    {
        $this->maintenanceMode = Cache::get('maintenance_mode', false);
        $this->maintenanceMessage = Cache::get('maintenance_message', 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.');
        $this->whitelistedIps = Cache::get('maintenance_whitelist_ips', []);
    }

    public function toggleMaintenanceMode(): void
    {
        $this->maintenanceMode = !$this->maintenanceMode;
        Cache::put('maintenance_mode', $this->maintenanceMode);
        
        // Update .env file
        $this->updateEnvFile('APP_MAINTENANCE', $this->maintenanceMode ? 'true' : 'false');
        
        if ($this->maintenanceMode) {
            $this->dispatch('alert', ['type' => 'warning', 'message' => 'Mode pemeliharaan diaktifkan. Pengguna non-admin tidak dapat mengakses sistem.']);
        } else {
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Mode pemeliharaan dinonaktifkan. Sistem kembali normal.']);
        }
    }

    public function updateMessage(): void
    {
        $this->validateOnly('maintenanceMessage');
        Cache::put('maintenance_message', $this->maintenanceMessage);
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Pesan pemeliharaan berhasil diperbarui.']);
    }

    public function addIp(): void
    {
        $this->validateOnly('newIp');
        
        if (empty($this->newIp)) {
            return;
        }

        if (in_array($this->newIp, $this->whitelistedIps)) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'IP sudah ada dalam daftar whitelist.']);
            return;
        }

        $this->whitelistedIps[] = $this->newIp;
        Cache::put('maintenance_whitelist_ips', $this->whitelistedIps);
        $this->newIp = '';
        
        $this->dispatch('alert', ['type' => 'success', 'message' => 'IP berhasil ditambahkan ke whitelist.']);
    }

    public function removeIp(string $ip): void
    {
        $this->whitelistedIps = array_filter($this->whitelistedIps, fn($item) => $item !== $ip);
        Cache::put('maintenance_whitelist_ips', $this->whitelistedIps);
        
        $this->dispatch('alert', ['type' => 'success', 'message' => 'IP berhasil dihapus dari whitelist.']);
    }

    public function getCurrentIp(): void
    {
        $this->newIp = request()->ip();
    }

    protected function updateEnvFile(string $key, string $value): void
    {
        $envPath = base_path('.env');
        
        if (File::exists($envPath)) {
            $content = File::get($envPath);
            
            if (strpos($content, $key . '=') !== false) {
                $content = preg_replace('/^' . $key . '=.*/m', $key . '=' . $value, $content);
            } else {
                $content .= "\n" . $key . '=' . $value;
            }
            
            File::put($envPath, $content);
        }
    }

    public function render()
    {
        return view('livewire.dashboard.pengaturan.maintenance');
    }
}
