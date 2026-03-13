<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    // Backup Page
    public function index()
    {
        $backups = Storage::disk('local')->files('backups');
        return view('backup.index', compact('backups'));
    }

    // Database Backup
    public function backup()
    {
        $filename = 'inventory_backup_' . date('Y-m-d_H-i-s') . '.sql';
        
        // Backup command run karein
        $connection = config('database.default');
        $host = config("database.connections.{$connection}.host");
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");

        $backupPath = storage_path('app/backups/' . $filename);
        
        // Windows ke liye command
        $command = "mysqldump --user={$username} --password={$password} --host={$host} {$database} > {$backupPath}";
        exec($command);

        if (file_exists($backupPath)) {
            return redirect()->back()->with('success', 'Database backup created successfully!');
        }

        return redirect()->back()->with('error', 'Backup failed!');
    }

    // Restore Database
    public function restore($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($backupPath)) {
            return redirect()->back()->with('error', 'Backup file not found!');
        }

        $connection = config('database.default');
        $host = config("database.connections.{$connection}.host");
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");

        // Restore command
        $restoreCommand = "mysql --user={$username} --password={$password} --host={$host} {$database} < {$backupPath}";
        exec($restoreCommand);

        return redirect()->back()->with('success', 'Database restored successfully!');
    }

    // Download Backup
    public function download($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($backupPath)) {
            abort(404, 'Backup file not found!');
        }

        return response()->download($backupPath);
    }

    // Delete Backup
    public function delete($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (file_exists($backupPath)) {
            unlink($backupPath);
            return redirect()->back()->with('success', 'Backup deleted successfully!');
        }

        return redirect()->back()->with('error', 'Backup file not found!');
    }
}