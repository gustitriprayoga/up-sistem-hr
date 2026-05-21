<?php

namespace App\Livewire\Dashboard\Pengaturan;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use ZipArchive;

#[Layout('layouts.dashboard')]
class Backup extends Component
{
    public string $scheduleFrequency = 'daily';
    public string $scheduleTime = '01:00';

    public function mount()
    {
        $this->scheduleFrequency = cache()->get('backup_schedule_frequency', 'daily');
        $this->scheduleTime = cache()->get('backup_schedule_time', '01:00');
    }

    public function saveSchedule()
    {
        $this->validate([
            'scheduleFrequency' => 'required|in:hourly,daily,weekly,monthly',
            'scheduleTime' => 'required|date_format:H:i',
        ]);

        cache()->forever('backup_schedule_frequency', $this->scheduleFrequency);
        cache()->forever('backup_schedule_time', $this->scheduleTime);

        $this->dispatch('alert', ['type' => 'success', 'message' => 'Jadwal backup otomatis berhasil diperbarui!']);
    }

    public function render()
    {
        $backups = $this->getBackupFiles();
        
        return view('livewire.dashboard.pengaturan.backup', [
            'backups' => $backups,
            'totalSize' => $this->getTotalBackupSize($backups),
        ]);
    }

    protected function getBackupFiles(): array
    {
        $backupPath = storage_path('app/backups');
        
        if (!File::exists($backupPath)) {
            File::makeDirectory($backupPath, 0755, true);
            return [];
        }

        $files = File::files($backupPath);
        $backups = [];

        foreach ($files as $file) {
            if ($file->getExtension() === 'zip') {
                $backups[] = [
                    'name' => $file->getFilename(),
                    'path' => $file->getPathname(),
                    'size' => $file->getSize(),
                    'date' => $file->getMTime(),
                ];
            }
        }

        // Sort by date descending
        usort($backups, fn($a, $b) => $b['date'] <=> $a['date']);

        return $backups;
    }

    protected function getTotalBackupSize(array $backups): int
    {
        return array_sum(array_column($backups, 'size'));
    }

    public function createBackup(): void
    {
        try {
            $timestamp = now()->format('Y-m-d_His');
            $backupName = "backup_{$timestamp}.zip";
            $backupPath = storage_path('app/backups');
            $backupFile = $backupPath . '/' . $backupName;

            // Create backups directory if not exists
            if (!File::exists($backupPath)) {
                File::makeDirectory($backupPath, 0755, true);
            }

            // Create database backup
            $dbBackupFile = $backupPath . "/database_{$timestamp}.sql";
            $this->backupDatabase($dbBackupFile);

            // Create ZIP archive
            $zip = new ZipArchive();
            if ($zip->open($backupFile, ZipArchive::CREATE) === TRUE) {
                // Add database backup
                $zip->addFile($dbBackupFile, 'database.sql');

                // Add storage files (optional - can be large)
                // $this->addDirectoryToZip($zip, storage_path('app/public'), 'storage');

                $zip->close();

                // Remove temporary database file
                File::delete($dbBackupFile);

                $this->dispatch('alert', ['type' => 'success', 'message' => 'Backup berhasil dibuat!']);
            } else {
                throw new \Exception('Gagal membuat file ZIP');
            }
        } catch (\Exception $e) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Gagal membuat backup: ' . $e->getMessage()]);
        }
    }

    protected function backupDatabase(string $outputFile): void
    {
        $host = config('database.connections.mysql.host');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $command = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > %s',
            escapeshellarg($host),
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($database),
            escapeshellarg($outputFile)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('Database backup failed');
        }
    }

    public function downloadBackup(string $filename)
    {
        $filePath = storage_path('app/backups/' . $filename);

        if (!File::exists($filePath)) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'File backup tidak ditemukan.']);
            return;
        }

        return response()->download($filePath);
    }

    public function deleteBackup(string $filename): void
    {
        try {
            $filePath = storage_path('app/backups/' . $filename);

            if (File::exists($filePath)) {
                File::delete($filePath);
                $this->dispatch('alert', ['type' => 'success', 'message' => 'Backup berhasil dihapus.']);
            } else {
                $this->dispatch('alert', ['type' => 'error', 'message' => 'File backup tidak ditemukan.']);
            }
        } catch (\Exception $e) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Gagal menghapus backup: ' . $e->getMessage()]);
        }
    }

    protected function addDirectoryToZip(ZipArchive $zip, string $directory, string $zipPath = ''): void
    {
        $files = File::allFiles($directory);

        foreach ($files as $file) {
            $relativePath = $zipPath . '/' . $file->getRelativePathname();
            $zip->addFile($file->getPathname(), $relativePath);
        }
    }
}
