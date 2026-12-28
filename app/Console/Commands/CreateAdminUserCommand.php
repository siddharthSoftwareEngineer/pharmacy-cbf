<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateAdminUserCommand extends Command
{
    protected $signature = 'pharmacy:create-admin
        {--name= : Full name of the administrator}
        {--email= : Login email address}
        {--password= : Login password (min 8 characters)}
        {--role=Administrator : Role name (Administrator, Pharmacy Owner, Pharmacist, Inventory Manager, Staff)}';

    protected $description = 'Create an administrator or staff user account for the pharmacy panel';

    public function handle(): int
    {
        foreach (PermissionCatalog::allPermissions() as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        foreach (PermissionCatalog::roleMatrix() as $roleName => $perms) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($perms);
        }

        $name = $this->option('name') ?: $this->ask('Administrator Full Name', 'Pharmacy Administrator');
        $email = $this->option('email') ?: $this->ask('Email Address');
        $password = $this->option('password') ?: $this->secret('Password (minimum 8 characters)');
        $roleName = $this->option('role') ?: 'Administrator';

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please provide a valid email address.');

            return self::FAILURE;
        }

        if (strlen((string) $password) < 8) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make((string) $password),
                'designation' => $roleName,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $user->syncRoles([$roleName]);

        $this->info("User [{$user->email}] created/updated with role [{$roleName}].");

        return self::SUCCESS;
    }
}
