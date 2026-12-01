<?php

namespace QuickerFaster\UILibrary\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'announcements';

    protected $fillable = [
        'title', 'content', 'link_url', 'severity', 'is_active',
        'is_mandatory', 'source', 'platform_announcement_id',
        'starts_at', 'ends_at', 'target_roles',
        'target_companies', 'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_mandatory' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'created_by' => 'integer',
    ];

    /**
     * Mutator: parse datetime strings in the app's timezone and store as UTC.
     */
    public function setStartsAtAttribute($value): void
    {
        if (is_string($value) && !empty($value)) {
            $this->attributes['starts_at'] = \Carbon\Carbon::parse($value, config('app.timezone', 'UTC'))
                ->setTimezone('UTC')->format('Y-m-d H:i:s');
        } else {
            $this->attributes['starts_at'] = $value;
        }
    }

    public function setEndsAtAttribute($value): void
    {
        if (is_string($value) && !empty($value)) {
            $this->attributes['ends_at'] = \Carbon\Carbon::parse($value, config('app.timezone', 'UTC'))
                ->setTimezone('UTC')->format('Y-m-d H:i:s');
        } else {
            $this->attributes['ends_at'] = $value;
        }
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
