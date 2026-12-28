<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorageService
{
    public function publicDisk(): string
    {
        return (string) config('filesystems.public_media_disk', env('MEDIA_PUBLIC_DISK', 'public_uploads'));
    }

    public function storePublic(UploadedFile $file, string $directory): string
    {
        $this->ensurePublicUploadsSecurity();

        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin';
        $filename = Str::uuid()->toString().'.'.strtolower($extension);

        return (string) $file->storeAs(trim($directory, '/'), $filename, $this->publicDisk());
    }

    public function storePrivate(UploadedFile $file, string $directory): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin';
        $filename = Str::uuid()->toString().'.'.strtolower($extension);

        return (string) $file->storeAs(trim($directory, '/'), $filename, 'local');
    }

    public function storePublicContent(string $path, string $contents): string
    {
        $this->ensurePublicUploadsSecurity();
        Storage::disk($this->publicDisk())->put($path, $contents);

        return $path;
    }

    public function deletePublic(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        Storage::disk($this->publicDisk())->delete($path);
    }

    public function deletePrivate(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        Storage::disk('local')->delete($path);
    }

    public function publicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        $disk = $this->publicDisk();

        if ($disk === 'public_uploads') {
            return asset('uploads/'.ltrim($path, '/'));
        }

        if (file_exists(public_path('storage'))) {
            return asset('storage/'.ltrim($path, '/'));
        }

        return route('media.serve', ['path' => ltrim($path, '/')]);
    }

    protected function ensurePublicUploadsSecurity(): void
    {
        if ($this->publicDisk() !== 'public_uploads') {
            return;
        }

        $uploadsRoot = public_path('uploads');
        if (! is_dir($uploadsRoot)) {
            mkdir($uploadsRoot, 0755, true);
        }

        $htaccessPath = $uploadsRoot.'/.htaccess';
        if (! file_exists($htaccessPath)) {
            file_put_contents($htaccessPath, "<FilesMatch \"\\.(php|phtml|php3|php4|php5|phar|cgi|pl|py|sh)$\">\n    Require all denied\n</FilesMatch>\nOptions -Indexes\n");
        }
    }
}
