<?php

/**
 * Admin Module — Permission Configuration
 *
 * Defines additional permissions beyond the auto-discovered CRUD permissions
 * for Admin module models. The 'extra' key is read by
 * AccessControlPermissionService::seedPermissionNames().
 *
 * @see \QuickerFaster\UILibrary\Services\AccessControl\AccessControlPermissionService
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Extra Permissions
    |--------------------------------------------------------------------------
    |
    | Permission names listed here are seeded in addition to the standard
    | view_*, create_*, edit_*, delete_*, print_*, export_*, import_* CRUD
    | permissions auto-discovered from the module's models.
    |
    */
    'extra' => [
        'create_invitation',
        'resend_invitation',
        'revoke_invitation',
        // Platform permissions (for central-domain staff roles)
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
    ],

];