<?php

namespace QuickerFaster\UILibrary\Core\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create default permissions
        $permissions = [
            'view dashboard',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage settings',
            'manage modules',
            'view_workflows_overview',
            'view_workflow_definition',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Platform-level permissions (for central-domain staff roles)
        $platformPermissions = [
            'manage_signup_requests',
            'manage_demo_requests',
            'manage_plans',
            'manage_subscriptions',
            'manage_invoices',
            'manage_client_accounts',
            'manage_devices',
            'manage_platform_settings',
            'manage_database_pool',
            'view_platform_analytics',
            'initiate_refunds',
            'approve_refunds',
            'view_signup_requests',
            'view_demo_requests',
            'view_subscriptions',
            'view_client_accounts',
        ];

        foreach ($platformPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ── Core roles ──
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(['view dashboard', 'manage users', 'manage settings', 'view_workflows_overview', 'view_workflow_definition']);

        $companyAdmin = Role::firstOrCreate(['name' => 'company_admin', 'guard_name' => 'web']);
        $companyAdmin->givePermissionTo(['view dashboard', 'manage users', 'manage settings', 'view_workflows_overview', 'view_workflow_definition']);

        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user->givePermissionTo(['view dashboard']);

        $member = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
        $member->givePermissionTo(['view dashboard']);

        // ── Platform staff roles (central-domain only) ──
        $platformAdmin = Role::firstOrCreate(['name' => 'platform_admin', 'guard_name' => 'web']);
        $platformAdmin->givePermissionTo([
            'manage_signup_requests',
            'manage_demo_requests',
            'manage_plans',
            'manage_subscriptions',
            'manage_invoices',
            'manage_client_accounts',
            'manage_devices',
            'view_platform_analytics',
            'initiate_refunds',
        ]);

        $billingAdmin = Role::firstOrCreate(['name' => 'billing_admin', 'guard_name' => 'web']);
        $billingAdmin->givePermissionTo([
            'manage_subscriptions',
            'manage_invoices',
            'initiate_refunds',
            'view_platform_analytics',
        ]);

        $supportAgent = Role::firstOrCreate(['name' => 'support_agent', 'guard_name' => 'web']);
        $supportAgent->givePermissionTo([
            'view_signup_requests',
            'view_demo_requests',
            'view_subscriptions',
            'view_client_accounts',
            'view_platform_analytics',
        ]);
    }
}
