<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\ActivityLogger;
use App\Services\BackupService;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SystemSettingsController extends Controller
{
    public function general(): View
    {
        $settings = SystemSetting::query()->orderBy('group')->orderBy('id')->get();

        return view('admin.settings.general', compact('settings'));
    }

    public function updateGeneral(Request $request, ActivityLogger $logger): RedirectResponse
    {
        foreach (['notify_email_enabled', 'enquiry_email_notifications'] as $boolKey) {
            SystemSetting::updateOrCreate(
                ['key' => $boolKey],
                ['value' => $request->boolean($boolKey) ? '1' : '0', 'group' => 'notifications', 'label' => $boolKey]
            );
        }

        if ($request->filled('notify_email_recipient')) {
            $request->validate(['notify_email_recipient' => ['email', 'max:255']]);
            SystemSetting::updateOrCreate(
                ['key' => 'notify_email_recipient'],
                ['value' => $request->input('notify_email_recipient'), 'group' => 'notifications', 'label' => 'Alert Recipient Email']
            );
        }

        SystemSetting::clearCache();
        $logger->log('system_settings_updated', 'system_settings', null, 'General & Notification Settings');

        return back()->with('success', 'General and notification settings updated.');
    }

    public function email(): View
    {
        $mailConfig = [
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
        ];

        return view('admin.settings.email', compact('mailConfig'));
    }

    public function backups(BackupService $backupService): View
    {
        $backups = $backupService->listBackups();

        return view('admin.settings.backups', compact('backups'));
    }

    public function createBackup(BackupService $backupService): RedirectResponse
    {
        $path = $backupService->createSqlBackup();

        return back()->with('success', 'Database backup created: '.basename($path));
    }

    public function downloadBackup(string $filename): StreamedResponse
    {
        $safeName = basename($filename);
        $path = 'backups/'.$safeName;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, $safeName);
    }

    public function deleteBackup(string $filename): RedirectResponse
    {
        $safeName = basename($filename);
        Storage::disk('local')->delete('backups/'.$safeName);

        return back()->with('success', 'Backup deleted.');
    }

    public function profile(): View
    {
        return view('admin.settings.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request, MediaStorageService $media, ActivityLogger $logger): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'designation' => ['nullable', 'string', 'max:120'],
            'avatar' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'designation' => $data['designation'] ?? $user->designation,
        ];

        if ($request->hasFile('avatar')) {
            $media->deletePublic($user->avatar_path);
            $payload['avatar_path'] = $media->storePublic($request->file('avatar'), 'avatars');
        }

        if (filled($data['password'] ?? null)) {
            if (! Hash::check((string) ($data['current_password'] ?? ''), $user->password)) {
                return back()->withErrors(['current_password' => 'Current password does not match.']);
            }
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        $logger->log('profile_updated', 'users', $user, $user->email);

        return back()->with('success', 'Your profile settings have been updated.');
    }
}
