# Multi-Company Kiosk Architecture

## Current State

- `kiosk_devices.company_id` is already **nullable** in the migration
- `KioskController.employees()` filters by `$device->company_id`
- `KioskController.activate()` links device to a company via the activation code
- Android app syncs employees for a single company
- Clock events are recorded locally with `employee_id` and `employee_number`

## Use Case

A kiosk device in a shared workspace (or multi-tenant building) where employees from **multiple companies** can clock in/out at the same physical device. Example: a co-working space with 10 client companies, each with their own employees.

## Recommendation: **Opt-In Multi-Company Mode**

Rather than making all devices multi-company by default, add a **flag** on the kiosk device that enables multi-company mode. This keeps the simple single-company flow for most use cases.

### Architecture Changes

#### 1. Database (Server - MySQL)

```php
// New migration: add multi_company flag
Schema::table('kiosk_devices', function (Blueprint $table) {
    $table->boolean('is_multi_company')->default(false)->after('company_id');
});
```

**Rules:**
- `company_id = NULL AND is_multi_company = true` → serves ALL companies
- `company_id = 5 AND is_multi_company = false` → serves only company 5 (current behavior)
- `company_id = 5 AND is_multi_company = true` → serves company 5 PLUS any others (hybrid)

#### 2. Server API Changes

**`GET /api/kiosk/employees`** — when `is_multi_company`:
```php
if ($device->is_multi_company && !$device->company_id) {
    // Fetch ALL active employees across all companies
    $employees = Employee::where('is_active', true)->get();
} elseif ($device->is_multi_company && $device->company_id) {
    // Fetch primary company + optionally others
    $employees = Employee::where('is_active', true)->get();
} else {
    // Current behavior: single company
    $employees = Employee::where('company_id', $device->company_id)
        ->where('is_active', true)->get();
}
```

**`POST /api/kiosk/activate`** — accept optional `is_multi_company`:
```php
$validated = $request->validate([
    'activation_code'   => 'required|string|size:14',
    'device_id'         => 'required|string',
    'is_multi_company'  => 'nullable|boolean',
    // ...
]);
```

**Employee response** — include `company_id` and `company_name`:
```php
'map(fn ($e) => [
    'id'              => $e->id,
    'company_id'      => $e->company_id,       // NEW
    'company_name'    => $e->company?->name,    // NEW
    'employee_number' => $e->employee_number,
    'first_name'      => $e->first_name,
    // ...
]);
```

#### 3. Android App Changes

**Local database** — add `company_id` and `company_name` to `Employee` entity:
```kotlin
@ColumnInfo(name = "company_id")
val companyId: String? = null,

@ColumnInfo(name = "company_name")
val companyName: String? = null,
```

**Kiosk screen** — show company name in recognition confirmation:
```
✓ John Doe
  Acme Corporation
  Clock In · 9:30 AM
```

**Enrollment list** — group or filter by company (optional enhancement).

#### 4. Activation Flow

The activation screen already has a Server URL field. For multi-company:
- Admin creates a kiosk device with `is_multi_company = true` and no `company_id`
- The activation code is used as usual
- On activation, the server returns `is_multi_company: true` in the config
- The app syncs ALL employees (could be thousands)

### Risks & Mitigations

| Risk | Mitigation |
|------|-----------|
| **Large employee sync** (10K+ across companies) | Paginate the employees endpoint; sync in batches |
| **Face recognition accuracy** (more faces = more false matches) | Increase `face_match_threshold`; show company name for disambiguation |
| **Data privacy** (Company A sees Company B employees) | The kiosk is a shared device — this is by design. Add PIN-protected admin mode |
| **Clock event attribution** | Each clock event already records `employee_id` → server resolves company |

### Implementation Order

1. **Server**: Add `is_multi_company` column + migration
2. **Server**: Update `employees()` endpoint to support multi-company
3. **Server**: Update `activate()` response to include `is_multi_company`
4. **Android**: Add `companyId`/`companyName` to `Employee` entity + DTO
5. **Android**: Update sync to handle larger datasets
6. **Android**: Show company name in recognition UI
7. **Android**: Bump database version

### Alternative: Simpler Approach

If you don't need the full multi-company complexity, a simpler approach:

- Keep `company_id` nullable
- When null, the device serves **all** companies (no flag needed)
- The `employees()` endpoint returns all active employees when `company_id` is null
- This is a 2-line change on the server

**Trade-off**: Every device without a company becomes multi-company automatically. Less control but simpler.
