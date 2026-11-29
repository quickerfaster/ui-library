<?php

/**
 * User Feedback — Admin Data Table
 *
 * Config key: admin.user_feedback
 *
 * Provides a filterable, searchable data table for reviewing
 * user-submitted feedback: issues, suggestions, questions, and complaints.
 * Supports status workflow and anonymous submission handling.
 */
return [
    'model' => 'QuickerFaster\\UILibrary\\Models\\UserFeedback',
    'fieldDefinitions' => [
        'id' => [
            'display' => 'inline',
            'field_type' => 'number',
            'label' => 'ID',
            'filterable' => true,
            'searchable' => true,
        ],
        'category' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'select',
            'label' => 'Category',
            'validation' => 'required|string|in:issue,suggestion,question,complaint',
            'options' => [
                'issue'      => '🐛 Report Issue',
                'suggestion' => '💡 Suggest Feature',
                'question'   => '❓ Ask Question',
                'complaint'  => '⚠️ File Complaint',
            ],
            'filterable' => true,
            'searchable' => true,
        ],
        'subject' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Subject',
            'validation' => 'required|string|max:255',
            'filterable' => true,
            'searchable' => true,
        ],
        'description' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'textarea',
            'label' => 'Description',
            'validation' => 'required|string|min:10|max:2000',
        ],
        'is_anonymous' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'checkbox',
            'label' => 'Anonymous',
            'validation' => 'boolean',
            'filterable' => true,
        ],
        'user_id' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'select',
            'label' => 'Submitted By',
            'filterable' => true,
            'searchable' => true,
            'help_text' => 'Null for anonymous submissions',
            'relationship' => [
                'model' => config('ui-library.user.model', 'App\\Models\\User'),
                'type' => 'belongsTo',
                'display_field' => 'name',
                'dynamic_property' => 'user',
                'foreign_key' => 'user_id',
            ],
        ],
        'company_id' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'select',
            'label' => 'Company',
            'validation' => 'nullable|integer|exists:companies,id',
            'filterable' => true,
            'relationship' => [
                'model' => 'QuickerFaster\\UILibrary\\Core\\Organization\\Models\\Company',
                'type' => 'belongsTo',
                'display_field' => 'name',
                'dynamic_property' => 'company',
                'foreign_key' => 'company_id',
            ],
            'options' => [
                'model' => 'QuickerFaster\\UILibrary\\Core\\Organization\\Models\\Company',
                'column' => 'name',
            ],
        ],
        'status' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'select',
            'label' => 'Status',
            'validation' => 'required|string|in:new,reviewed,in_progress,resolved,closed',
            'options' => [
                'new'         => 'New',
                'reviewed'    => 'Reviewed',
                'in_progress' => 'In Progress',
                'resolved'    => 'Resolved',
                'closed'      => 'Closed',
            ],
            'filterable' => true,
            'searchable' => true,
        ],
        'admin_notes' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'textarea',
            'label' => 'Admin Notes',
            'validation' => 'nullable|string|max:2000',
        ],
        'resolved_by' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'select',
            'label' => 'Resolved By',
            'help_text' => 'Admin who resolved this feedback',
            'relationship' => [
                'model' => config('ui-library.user.model', 'App\\Models\\User'),
                'type' => 'belongsTo',
                'display_field' => 'name',
                'dynamic_property' => 'resolver',
                'foreign_key' => 'resolved_by',
            ],
        ],
        'resolved_at' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'datetimepicker',
            'label' => 'Resolved At',
            'help_text' => 'When this feedback was resolved',
        ],
        'created_at' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'datetimepicker',
            'label' => 'Submitted At',
            'filterable' => true,
        ],
        'updated_at' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'datetimepicker',
            'label' => 'Updated At',
        ],
    ],
    'hiddenFields' => [
        'onTable' => [
            '0' => 'description',
            '1' => 'admin_notes',
            '2' => 'updated_at',
        ],
        'onNewForm' => [
            '0' => 'user_id',
            '1' => 'company_id',
            '2' => 'admin_notes',
            '3' => 'created_at',
            '4' => 'updated_at',
        ],
        'onEditForm' => [
            '0' => 'category',
            '1' => 'subject',
            '2' => 'description',
            '3' => 'is_anonymous',
            '4' => 'company_id',
            '5' => 'created_at',
            '6' => 'updated_at',
        ],
        'onDetail' => [
            '0' => 'updated_at',
        ],
        'onQuery' => [],
    ],
    'simpleActions' => [
        '0' => 'show',
        '1' => 'edit',
    ],
    'isTransaction' => false,
    'crudType' => 'drawers',
    'includeControllers' => false,
    'tableDefaultFields' => [
        '0' => 'category',
        '1' => 'subject',
        '2' => 'status',
        '3' => 'is_anonymous',
        '4' => 'company_id',
        '5' => 'created_at',
    ],
    'addRoutes' => false,
    'dispatchEvents' => false,
    'controls' => [
        'addButton' => false,
        'files' => [
            'export' => [
                '0' => 'csv',
                '1' => 'xls',
            ],
            'print' => false,
        ],
        'perPage' => [
            '0' => 10,
            '1' => 25,
            '2' => 50,
        ],
        'search' => true,
        'showHideColumns' => true,
        'filterColumns' => true,
        'editable' => true,
        'softDelete' => false,
        'restore' => false,
        'forceDelete' => false,
        'trashView' => false,
        'bulkActions' => [
            'export' => [
                '0' => 'csv',
                '1' => 'xls',
            ],
        ],
    ],
    'fieldGroups' => [
        'details' => [
            'title' => 'Feedback Details',
            'groupType' => 'admin',
            'icon' => 'fas fa-info-circle',
            'fields' => [
                '0' => 'category',
                '1' => 'subject',
                '2' => 'description',
                '3' => 'is_anonymous',
                '4' => 'user_id',
            ],
        ],
        'resolution' => [
            'title' => 'Resolution',
            'groupType' => 'admin',
            'icon' => 'fas fa-check-circle',
            'fields' => [
                '0' => 'status',
                '1' => 'admin_notes',
                '2' => 'resolved_by',
                '3' => 'resolved_at',
            ],
        ],
    ],
    'switchViews' => [
        'default' => 'table',
        'list' => [
            'enabled' => true,
            'titleFields' => [
                '0' => 'subject',
            ],
            'subtitleFields' => [
                '0' => 'category',
            ],
            'contentFields' => [
                '0' => 'status',
                '1' => 'is_anonymous',
                '2' => 'created_at',
            ],
            'badgeField' => 'status',
            'badgeColors' => [
                'new'         => 'danger',
                'reviewed'    => 'warning',
                'in_progress' => 'info',
                'resolved'    => 'success',
                'closed'      => 'secondary',
            ],
        ],
        'card' => [
            'enabled' => true,
            'titleFields' => [
                '0' => 'subject',
            ],
            'subtitleFields' => [
                '0' => 'category',
            ],
            'contentFields' => [
                '0' => 'description',
            ],
            'metaFields' => [
                '0' => 'status',
                '1' => 'created_at',
            ],
            'badgeField' => 'status',
            'badgeColors' => [
                'new'         => 'danger',
                'reviewed'    => 'warning',
                'in_progress' => 'info',
                'resolved'    => 'success',
                'closed'      => 'secondary',
            ],
        ],
        'table' => [
            'enabled' => true,
        ],
    ],
];
