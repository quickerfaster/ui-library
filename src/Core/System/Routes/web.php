<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;

// ═══════════════════════════════════════════════════════════════════
// Platform Routes (/system/*)
//
// Gated by permission, not role. super_admin retains access via the
// Gate::before bypass in AppServiceProvider. Platform staff roles
// (platform_admin, billing_admin, support_agent) have explicit
// permissions assigned by the library RoleSeeder.
// ═══════════════════════════════════════════════════════════════════

// ── Analytics & Dashboard (view_platform_analytics) ──────────────
Route::middleware(['web', 'auth', 'can:view_platform_analytics'])->group(function () {
    Route::get('/system/dashboard', function () {
        return view('qf-core::system.dashboard');
    })->name('system.dashboard');
});

// ── Signup & Demo Requests (manage_signup_requests) ─────────────
Route::middleware(['web', 'auth', 'can:manage_signup_requests'])->group(function () {
    Route::get('/system/signup-requests', function () {
        $status = request('status', 'pending');
        $source = request('source');

        // The "Pending" tab also shows in-flight (processing) requests so
        // they don't disappear while their queue job runs.
        $statuses = $status === 'pending' ? ['pending', 'processing'] : [$status];

        $requests = \App\Models\SignupRequest::with('plan')
            ->whereIn('status', $statuses)
            ->when($source, fn ($q) => $q->where('source', $source))
            ->latest()
            ->get();

        $pendingCount = \App\Models\SignupRequest::whereIn('status', ['pending', 'processing'])->count();
        $plans = \App\Models\Plan::active()->ordered()->get();

        return view('admin.signup-requests', compact('requests', 'pendingCount', 'plans'));
    })->name('system.signup-requests');

    Route::post('/system/signup-requests/{id}/approve', function ($id) {
        $req = \App\Models\SignupRequest::findOrFail($id);

        // Demo requests have no plan/subdomain/password — they must be
        // converted into a signup, not approved directly.
        if ($req->isDemo()) {
            return redirect()->back()->with('error',
                'Demo requests must be converted to an account, not approved.');
        }

        // Atomically claim the request (pending → processing) so a rapid
        // double-click cannot dispatch ProvisionAccount twice.
        $claimed = \App\Models\SignupRequest::where('id', $id)
            ->where('status', 'pending')
            ->update(['status' => 'processing']);

        if (!$claimed) {
            return redirect()->back()->with('error',
                'This request is already being processed.');
        }

        \App\Jobs\ProvisionAccount::dispatch($id);
        return redirect()->back()->with('success', "{$req->company_name} approved! Provisioning started.");
    });

    Route::post('/system/signup-requests/{id}/reject', function ($id) {
        $req = \App\Models\SignupRequest::findOrFail($id);
        $req->update(['status' => 'rejected']);
        return redirect()->back()->with('success', "{$req->company_name} rejected.");
    });

    // Convert a demo request into a full signup (sales workflow).
    // Creates a NEW signup_request (source=signup) pre-filled from the
    // demo request, dispatches the same ProvisionAccount pipeline, and
    // marks the demo request as 'converted'.
    Route::post('/system/signup-requests/{id}/convert', function ($id) {
        $req = \App\Models\SignupRequest::findOrFail($id);

        if (!$req->isDemo() || $req->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending demo requests can be converted.');
        }

        // Atomically claim the demo request (pending → processing) so a rapid
        // double-click cannot create two signups / dispatch twice.
        $claimed = \App\Models\SignupRequest::where('id', $id)
            ->where('status', 'pending')
            ->update(['status' => 'processing']);

        if (!$claimed) {
            return redirect()->back()->with('error',
                'This request is already being processed.');
        }

        // Admin chooses the plan; defaults to Professional
        $planId = request('plan_id')
            ?: \App\Models\Plan::where('slug', 'professional')->first()?->id
            ?: \App\Models\Plan::active()->ordered()->first()?->id;

        if (!$planId) {
            // Release the claim so the request can be retried once plans exist.
            $req->update(['status' => 'pending']);
            return redirect()->back()->with('error', 'No plans available. Seed plans first.');
        }

        $password = \Illuminate\Support\Str::random(16);
        $signup = $req->convertToSignup((int) $planId, $password);

        return redirect()->back()->with('success',
            "{$req->company_name} converted to signup! Provisioning started. "
            . "Temporary password: {$password} (share with the client)."
        );
    });

    // Email a prospect the shared demo environment's access details.
    // Deliberately manual (Sales-triggered) — the demo login is shared.
    Route::post('/system/signup-requests/{id}/send-demo-access',
        [\App\Http\Controllers\DemoAccessController::class, 'send']);
});

// ── Database Pool (manage_database_pool — super_admin only) ──────
// cPanel constraint: the MySQL user lacks CREATE DATABASE privilege,
// so the "add" endpoint only registers databases the admin has already
// created in cPanel/phpMyAdmin. The page also generates the SQL to run.
// (Registered here — in the System routes file, BEFORE the catch-all —
// so /system/database-pool is not swallowed by /{module}/{view}/{id?}.)
Route::middleware(['web', 'auth', 'can:manage_database_pool'])->group(function () {
    Route::get('/system/database-pool', [\App\Http\Controllers\DatabasePoolController::class, 'index'])
        ->name('system.database-pool');

    Route::post('/system/database-pool/add', [\App\Http\Controllers\DatabasePoolController::class, 'add'])
        ->name('system.database-pool.add');
});

// ── Demo Environment Reset (manage_platform_settings) ────────────
// Web trigger for the demo DB reset — shared cPanel hosting often has no
// CLI, so `php artisan demo:reset` can't be run there. Dispatches the
// same ResetDemoDatabase job the weekly schedule uses.
Route::post('/system/demo/reset', [\App\Http\Controllers\DemoResetController::class, 'reset'])
    ->middleware(['web', 'auth', 'can:manage_platform_settings'])
    ->name('system.demo.reset');

// ── Devices (manage_devices) ────────────────────────────────────
Route::middleware(['web', 'auth', 'can:manage_devices'])->group(function () {
    Route::get('/system/devices', function () {
        return view('qf-core::system.devices');
    })->name('system.devices');
});

// ── Announcements (manage_platform_settings) ────────────────────
Route::middleware(['web', 'auth', 'can:manage_platform_settings'])->group(function () {
    Route::get('/system/announcements', function () {
        return view('qf-core::system.announcements');
    })->name('system.announcements');

    Route::get('/system/onboarding', function () {
        return view('qf-core::system.onboarding');
    })->name('system.onboarding');

    Route::get('/system/tours', function () {
        return view('qf-core::system.tours');
    })->name('system.tours');

    // Setup wizard (module "setup" not in catch-all allowed_modules)
    Route::get('/setup/wizard', function () {
        return view('qf-core::system.setup.wizard');
    })->name('system.setup.wizard');

    // ── Settings (manage_platform_settings) ─────────────────────
    Route::get('/system/settings', function () {
        return view('qf-core::system.settings');
    })->name('system.settings');

    Route::get('/system/settings/branding', function () {
        return view('qf-core::system.settings.branding');
    })->name('system.settings.branding');

    Route::get('/system/settings/localization', function () {
        return view('qf-core::system.settings.localization');
    })->name('system.settings.localization');

    Route::get('/system/settings/email', function () {
        return view('qf-core::system.settings.email');
    })->name('system.settings.email');

    Route::get('/system/settings/notifications', function () {
        return view('qf-core::system.settings.notifications');
    })->name('system.settings.notifications');

    Route::get('/system/settings/storage', function () {
        return view('qf-core::system.settings.storage');
    })->name('system.settings.storage');
});

// ── Security-Critical Settings (super_admin only) ──────────────
Route::middleware(['web', 'auth', 'can:manage_platform_settings'])->group(function () {
    Route::get('/system/settings/security', function () {
        return view('qf-core::system.settings.security');
    })->name('system.settings.security');

    Route::get('/system/settings/backups', function () {
        return view('qf-core::system.settings.backups');
    })->name('system.settings.backups');

    Route::get('/system/settings/system-logs', function () {
        return view('qf-core::system.settings.system-logs');
    })->name('system.settings.system-logs');
});

// ── Platform Setup (on-demand, idempotent) ─────────────────────
// Accessible without CLI — runs the same logic as the auto-seed migration.
Route::middleware(['web', 'auth', 'can:manage_platform_settings'])->group(function () {
    Route::post('/system/seed-platform-roles', function () {
        $migration = require app()->databasePath('migrations/2026_12_19_100137_seed_platform_staff_roles.php');
        $migration->up();

        return redirect()->back()->with('success', 'Platform roles and permissions seeded successfully.');
    })->name('system.seed-platform-roles');
});

// Catch-all route for business modules (loaded LAST by ModuleServiceProvider)
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/{module}/{view}/{id?}', function ($module, $view, $id = null) {
        // -----------------------------------------------------------------
        // 1. Module allow-list check (config-driven)
        // -----------------------------------------------------------------
        $allowedModules = config('ui-library.catch_all.allowed_modules', []);
        if (!in_array($module, $allowedModules, true)) {
            abort(404);
        }

        // -----------------------------------------------------------------
        // 2. Directory-traversal sanitization (defense in depth)
        //    The regex constraint [a-z-]+ already rejects most traversal
        //    sequences, but we explicitly check for null bytes, slashes,
        //    backslashes, and parent-directory tokens as a second layer.
        // -----------------------------------------------------------------
        foreach ([$module, $view] as $segment) {
            if (
                str_contains($segment, "\0")
                || str_contains($segment, '\\')
                || str_contains($segment, '/')
                || str_contains($segment, '..')
                || str_starts_with($segment, '.')
            ) {
                abort(400);
            }
        }

        // -----------------------------------------------------------------
        // 3. Per-view authorization (config-driven)
        //    Consuming apps can set a callable or a Gate ability name.
        // -----------------------------------------------------------------
        $user = auth()->user();

        if (config('ui-library.catch_all.require_auth', true) && !$user) {
            abort(401);
        }

        $authCallback = config('ui-library.catch_all.authorization_callback');
        if ($authCallback && is_callable($authCallback)) {
            if (!$authCallback($user, $module, $view, $id)) {
                abort(403);
            }
        } else {
            $gate = config('ui-library.catch_all.gate');
            if ($gate && !Gate::allows($gate, [$module, $view, $id])) {
                abort(403);
            }
        }

        // -----------------------------------------------------------------
        // 4. View resolution (unchanged logic)
        // -----------------------------------------------------------------
        $viewName = "{$module}::{$view}";

        if (view()->exists($viewName)) {
            return view($viewName, ['id' => $id]);
        }

        // Fallback: try qf-core namespace (with hyphens)
        $coreViewName = "qf-core::{$module}.{$view}";
        if (view()->exists($coreViewName)) {
            return view($coreViewName, ['id' => $id]);
        }

        // Fallback: try with underscores instead of hyphens
        $underscoreView = str_replace('-', '_', $view);
        $coreViewNameUnderscore = "qf-core::{$module}.{$underscoreView}";
        if (view()->exists($coreViewNameUnderscore)) {
            return view($coreViewNameUnderscore, ['id' => $id]);
        }

        abort(404, "View [{$viewName}] not found.");
    })
    ->where('module', '[a-z-]+')
    ->where('view', '[a-z-]+')
    ->where('id', '[0-9]+')
    ->middleware(config('ui-library.catch_all.rate_limiting.enabled', true) ? 'throttle:qf-catch-all' : []);
});
