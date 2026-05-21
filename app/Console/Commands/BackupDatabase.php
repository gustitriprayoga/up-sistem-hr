<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZipArchive;

#[Signature('backup:run')]
#[Description('Run scheduled database backup')]
class BackupDatabase extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database backup...');

        try {
            $timestamp = now()->format('Y-m-d_His');
            $backupName = "backup_auto_{$timestamp}.zip";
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
                $zip->close();

                // Remove temporary database file
                File::delete($dbBackupFile);

                $this->info("Backup created successfully: {$backupFile}");
            } else {
                throw new \Exception('Failed to create ZIP archive');
            }
        } catch (\Exception $e) {
            $this->error('Backup failed: ' . $e->getMessage());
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
}
