<?php

namespace QuickerFaster\UILibrary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use QuickerFaster\UILibrary\Core\Organization\Models\Company;

class UserFeedback extends Model
{
    protected $table = 'user_feedback';

    protected $fillable = [
        'user_id',
        'company_id',
        'category',
        'subject',
        'description',
        'is_anonymous',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    public const CATEGORIES = [
        'issue'      => 'Report Issue',
        'suggestion' => 'Suggest Feature',
        'question'   => 'Ask Question',
        'complaint'  => 'File Complaint',
    ];

    public const STATUSES = [
        'new'        => 'New',
        'reviewed'   => 'Reviewed',
        'in_progress'=> 'In Progress',
        'resolved'   => 'Resolved',
        'closed'     => 'Closed',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('ui-library.user.model', \App\Models\User::class), 'user_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(config('ui-library.user.model', \App\Models\User::class), 'resolved_by');
    }
}
