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

    public const SEVERITIES = [
        'info'     => ['label' => 'Information', 'color' => 'primary',   'icon' => 'fas fa-info-circle'],
        'warning'  => ['label' => 'Warning',     'color' => 'warning',   'icon' => 'fas fa-exclamation-triangle'],
        'critical' => ['label' => 'Critical',    'color' => 'danger',    'icon' => 'fas fa-exclamation-circle'],
        'success'  => ['label' => 'Success',     'color' => 'success',   'icon' => 'fas fa-check-circle'],
    ];

    /**
     * Mutator: convert comma-separated string to array for storage.
     */
    public function setTargetCompaniesAttribute($value): void
    {
        if (is_string($value) && str_contains($value, ',')) {
            $value = array_map('intval', explode(',', $value));
        } elseif (is_string($value) && is_numeric($value)) {
            $value = [(int) $value];
        }
        $this->attributes['target_companies'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Accessor: convert stored JSON array to comma-separated string for display.
     */
    public function getTargetCompaniesAttribute($value): string
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return implode(',', $decoded);
            }
        }
        return (string) $value;
    }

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
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }
}
