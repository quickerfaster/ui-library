<?php

namespace QuickerFaster\UILibrary\Models;

use Illuminate\Database\Eloquent\Model;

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
}
