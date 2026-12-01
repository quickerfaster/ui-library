<?php

namespace QuickerFaster\UILibrary\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalAnnouncement extends Model
{
    protected $table = 'global_announcements';

    protected $fillable = [
        'title', 'content', 'link_url', 'severity', 'is_active',
        'is_mandatory', 'target_client_ids', 'starts_at', 'ends_at', 'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_mandatory' => 'boolean',
        'target_client_ids' => 'json',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'created_by' => 'integer',
    ];

    public const SEVERITIES = Announcement::SEVERITIES;

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()->startOfMinute());
            });
    }
}
