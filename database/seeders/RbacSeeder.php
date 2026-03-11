<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'security.manage',
            'users.manage',
            'roles.manage',
            'permissions.manage',
            'settings.manage',
            'reference.manage',
            'session.manage',
            'decision.manage',
            'planning.manage',
            'assignment.manage',
            'operational.manage',
            'validation.manage',
            'validation.approve',
            'document.manage',
            'document.read',
            'notification.read',
            'notification.manage',
            'audit.read',
            'audit.export',
            'dashboard.view.executive',
            'dashboard.view.operational',
            'report.generate',
            'report.export',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roles = [
            'super-admin' => $permissions,
            'admin-technique' => [
                'security.manage',
                'users.manage',
                'roles.manage',
                'permissions.manage',
                'settings.manage',
                'reference.manage',
                'audit.read',
                'audit.export',
                'notification.manage',
            ],
            'administrateur-metier' => [
                'users.manage',
                'reference.manage',
                'session.manage',
                'decision.manage',
                'planning.manage',
                'assignment.manage',
                'operational.manage',
                'validation.manage',
                'document.manage',
                'document.read',
                'notification.read',
                'notification.manage',
                'dashboard.view.operational',
                'report.generate',
                'report.export',
            ],
            'vice-presidence' => [
                'dashboard.view.executive',
                'report.generate',
                'report.export',
                'validation.approve',
                'document.read',
                'notification.read',
            ],
            'secretaire-general' => [
                'dashboard.view.executive',
                'report.generate',
                'report.export',
                'validation.approve',
                'document.read',
                'notification.read',
                'audit.read',
            ],
            'presidence' => [
                'dashboard.view.executive',
                'report.generate',
                'report.export',
                'audit.read',
                'validation.approve',
                'document.read',
                'notification.read',
                'notification.manage',
            ],
            'commissaire' => [
                'decision.manage',
                'planning.manage',
                'assignment.manage',
                'operational.manage',
                'validation.approve',
                'document.read',
                'notification.read',
                'notification.manage',
                'dashboard.view.operational',
                'report.generate',
                'report.export',
            ],
            'responsable-operationnel' => [
                'planning.manage',
                'assignment.manage',
                'operational.manage',
                'document.manage',
                'notification.read',
                'dashboard.view.operational',
                'report.generate',
                'report.export',
            ],
            'point-focal' => [
                'operational.manage',
                'document.manage',
                'notification.read',
                'dashboard.view.operational',
            ],
            'validateur' => [
                'validation.approve',
                'validation.manage',
                'document.read',
                'notification.read',
                'dashboard.view.operational',
            ],
            'observateur' => [
                'document.read',
                'notification.read',
                'dashboard.view.operational',
            ],
            'lecteur-audit' => [
                'audit.read',
                'audit.export',
                'document.read',
                'notification.read',
            ],
        ];

        foreach ($roles as $role => $rolePermissions) {
            $model = Role::query()->firstOrCreate(['name' => $role, 'guard_name' => 'web']);
            $model->syncPermissions($rolePermissions);
        }
    }
}
