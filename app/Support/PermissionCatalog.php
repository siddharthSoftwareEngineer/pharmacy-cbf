<?php

namespace App\Support;

class PermissionCatalog
{
    /**
     * @return array<string, array<int, string>>
     */
    public static function modules(): array
    {
        return [
            'dashboard' => ['view'],
            'pharmacy_profile' => ['view', 'edit', 'manage_settings'],
            'drug_licences' => ['view', 'create', 'edit', 'delete', 'publish'],
            'pharmacists' => ['view', 'create', 'edit', 'delete', 'publish'],
            'categories' => ['view', 'create', 'edit', 'delete'],
            'manufacturers' => ['view', 'create', 'edit', 'delete'],
            'medicines' => ['view', 'create', 'edit', 'delete', 'import', 'export', 'publish'],
            'inventory' => ['view', 'edit', 'import', 'export'],
            'prices' => ['view', 'edit', 'import', 'export', 'publish'],
            'regulatory' => ['view', 'edit', 'manage_settings'],
            'website_cms' => ['view', 'create', 'edit', 'delete', 'publish', 'manage_settings'],
            'qr_codes' => ['view', 'create', 'export'],
            'enquiries' => ['view', 'edit', 'delete', 'export'],
            'reports' => ['view', 'export'],
            'users' => ['view', 'create', 'edit', 'delete', 'manage_settings'],
            'notifications' => ['view', 'edit'],
            'activity_logs' => ['view'],
            'system_settings' => ['view', 'manage_settings'],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function allPermissions(): array
    {
        $list = [];
        foreach (self::modules() as $module => $actions) {
            foreach ($actions as $action) {
                $list[] = "{$module}.{$action}";
            }
        }

        return $list;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function roleMatrix(): array
    {
        $all = self::allPermissions();

        return [
            'Administrator' => $all,
            'Pharmacy Owner' => array_values(array_filter($all, fn (string $p): bool => ! str_starts_with($p, 'users.') && ! str_starts_with($p, 'system_settings.manage'))),
            'Pharmacist' => [
                'dashboard.view',
                'pharmacy_profile.view',
                'drug_licences.view',
                'pharmacists.view', 'pharmacists.edit',
                'categories.view',
                'manufacturers.view',
                'medicines.view', 'medicines.create', 'medicines.edit', 'medicines.publish',
                'inventory.view', 'inventory.edit',
                'prices.view',
                'regulatory.view', 'regulatory.edit',
                'qr_codes.view',
                'enquiries.view', 'enquiries.edit',
                'reports.view',
                'notifications.view', 'notifications.edit',
            ],
            'Inventory Manager' => [
                'dashboard.view',
                'categories.view', 'categories.create', 'categories.edit',
                'manufacturers.view', 'manufacturers.create', 'manufacturers.edit',
                'medicines.view', 'medicines.create', 'medicines.edit', 'medicines.import', 'medicines.export',
                'inventory.view', 'inventory.edit', 'inventory.import', 'inventory.export',
                'prices.view', 'prices.edit', 'prices.import', 'prices.export',
                'reports.view', 'reports.export',
                'notifications.view', 'notifications.edit',
            ],
            'Staff' => [
                'dashboard.view',
                'medicines.view',
                'inventory.view',
                'enquiries.view', 'enquiries.edit',
                'notifications.view',
            ],
        ];
    }
}
