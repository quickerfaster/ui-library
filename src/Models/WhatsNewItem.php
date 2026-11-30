<?php

namespace QuickerFaster\UILibrary\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsNewItem extends Model
{
    protected $table = 'whats_new_items';

    protected $fillable = [
        'version', 'company_id', 'title', 'description', 'link_url', 'icon', 'order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForVersion($query, string $version)
    {
        return $query->where('version', $version);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('id');
    }
}
