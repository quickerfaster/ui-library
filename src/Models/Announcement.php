<?php

namespace QuickerFaster\UILibrary\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'announcements';

    protected $fillable = [
        'title', 'content', 'severity', 'is_active',
        'starts_at', 'ends_at', 'target_roles',
        'target_companies', 'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'target_roles' => 'array',
        'target_companies' => 'array',
        'created_by' => 'integer',
    ];

    /**
     * Normalize target_roles from comma-separated string to array.
     */
    public function getTargetRolesAttribute($value): array
    {
        if (is_string($value) && !str_starts_with($value, '[')) {
            return array_filter(explode(',', $value));
        }
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return (array) $value;
    }

    /**
     * Normalize target_companies from various formats to array.
     */
    public function getTargetCompaniesAttribute($value): array
    {
        if (is_string($value) && !str_starts_with($value, '[')) {
            return array_filter(array_map('intval', explode(',', $value)));
        }
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return (array) $value;
    }

    public const SEVERITIES = [
        'info'     => ['label' => 'Information', 'color' => 'primary',   'icon' => 'fas fa-info-circle'],
        'warning'  => ['label' => 'Warning',     'color' => 'warning',   'icon' => 'fas fa-exclamation-triangle'],
        'critical' => ['label' => 'Critical',    'color' => 'danger',    'icon' => 'fas fa-exclamation-circle'],
        'success'  => ['label' => 'Success',     'color' => 'success',   'icon' => 'fas fa-check-circle'],
    ];

    public function dismissals()
    {
        return $this->hasMany(AnnouncementDismissal::class);
    }

    public function isDismissedBy(int $userId): bool
    {
        return $this->dismissals()->where('user_id', $userId)->exists();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                // Use startOfMinute() so the announcement remains visible
                // for the full minute of its end time (not cut off by seconds).
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()->startOfMinute());
            });
    }
}
