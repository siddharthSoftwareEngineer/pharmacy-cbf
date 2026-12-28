<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BackupService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {}

    /**
     * Pure-PHP database SQL backup compatible with shared hosting without shell_exec/exec.
     */
    public function createSqlBackup(): string
    {
        $driver = DB::connection()->getDriverName();
        $database = DB::connection()->getDatabaseName();
        $lines = [
            '-- Pharmacy Website & Compliance Management System SQL Backup',
            '-- Generated at: '.now()->toIso8601String(),
            '-- Database Driver: '.$driver,
            'SET FOREIGN_KEY_CHECKS=0;',
            '',
        ];

        $tables = $driver === 'mysql'
            ? array_map(fn (object $row): string => (string) array_values((array) $row)[0], DB::select('SHOW TABLES'))
            : Schema::getTableListing(schema: $database, schemaQualified: false);

        foreach ($tables as $table) {
            $lines[] = "-- Table: {$table}";
            if ($driver === 'mysql') {
                $createRow = DB::select("SHOW CREATE TABLE `{$table}`");
                if (isset($createRow[0]->{'Create Table'})) {
                    $lines[] = "DROP TABLE IF EXISTS `{$table}`;";
                    $lines[] = $createRow[0]->{'Create Table'}.';';
                }
            }

            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $data = (array) $row;
                $cols = implode('`, `', array_keys($data));
                $vals = implode(', ', array_map(function ($val): string {
                    if ($val === null) {
                        return 'NULL';
                    }
                    if (is_bool($val)) {
                        return $val ? '1' : '0';
                    }
                    if (is_int($val) || is_float($val)) {
                        return (string) $val;
                    }

                    return "'".str_replace(['\\', "'", "\r", "\n"], ['\\\\', "\\'", '\\r', '\\n'], (string) $val)."'";
                }, array_values($data)));

                $lines[] = "INSERT INTO `{$table}` (`{$cols}`) VALUES ({$vals});";
            }
            $lines[] = '';
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';

        $filename = 'backup-'.now()->format('Y-m-d_His').'.sql';
        $relativePath = 'backups/'.$filename;
        Storage::disk('local')->put($relativePath, implode("\n", $lines));

        $this->activityLogger->log(
            action: 'database_backup_created',
            module: 'system_settings',
            subjectLabel: $filename,
        );

        return $relativePath;
    }

    /**
     * @return array<int, array{name: string, path: string, size: int, last_modified: int}>
     */
    public function listBackups(): array
    {
        $files = Storage::disk('local')->files('backups');
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'name' => basename($file),
                'path' => $file,
                'size' => Storage::disk('local')->size($file),
                'last_modified' => Storage::disk('local')->lastModified($file),
            ];
        }

        usort($backups, fn (array $a, array $b): int => $b['last_modified'] <=> $a['last_modified']);

        return $backups;
    }
}
