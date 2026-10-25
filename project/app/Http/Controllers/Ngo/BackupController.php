<?php

namespace App\Http\Controllers\Ngo;

use App\Models\Ngo\DatabaseBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends NgoBaseController
{
    public function index()
    {
        $backups = DatabaseBackup::latest()->paginate(20);
        return view('ngo.backup.index', compact('backups'));
    }

    public function create(Request $request)
    {
        $config = config('database.connections.' . config('database.default'));
        $dbName = $config['database'];
        $host = $config['host'];
        $port = $config['port'] ?? 3306;
        $user = $config['username'];
        $pass = $config['password'];

        $filename = 'backup_' . $dbName . '_' . date('Ymd_His') . '.sql';
        $backupDir = storage_path('app/backups');
        if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);
        $filePath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        try {
            $command = "mysqldump --host={$host} --port={$port} --user={$user} --password=\"{$pass}\" {$dbName} > \"{$filePath}\" 2>&1";
            exec($command, $output, $returnCode);

            $fileSize = file_exists($filePath) ? filesize($filePath) : 0;
            $status = ($returnCode === 0 && $fileSize > 100) ? 'success' : 'failed';

            $backup = DatabaseBackup::create([
                'filename' => $filename,
                'file_path' => $filePath,
                'file_size' => $fileSize,
                'type' => 'manual',
                'status' => $status,
                'error_message' => $status === 'failed' ? implode("\n", $output) : null,
                'created_by' => auth('admin')->id(),
            ]);

            if ($status === 'success') {
                $this->audit('backup', 'Database', "Manual backup: {$filename}");
                return $this->success("Backup created: {$filename}. Size: " . number_format($fileSize / 1024, 1) . ' KB');
            }

            return $this->error('Backup failed. ' . implode(' ', $output));
        } catch (\Throwable $e) {
            DatabaseBackup::create([
                'filename' => $filename,
                'file_path' => $filePath,
                'file_size' => 0,
                'type' => 'manual',
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'created_by' => auth('admin')->id(),
            ]);
            return $this->error('Backup error: ' . $e->getMessage());
        }
    }

    public function download(DatabaseBackup $backup)
    {
        if (!file_exists($backup->file_path)) {
            return $this->error('Backup file not found.');
        }
        return response()->download($backup->file_path, $backup->filename);
    }

    public function destroy(DatabaseBackup $backup)
    {
        if (file_exists($backup->file_path)) {
            @unlink($backup->file_path);
        }
        $backup->delete();
        return $this->success('Backup deleted.', redirect()->route('ngo.backup.index'));
    }
}
