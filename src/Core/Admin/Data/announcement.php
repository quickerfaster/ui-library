<?php

/**
 * Announcements — Admin Data Table
 *
 * Config key: admin.announcement
 */
return [
    'model' => 'QuickerFaster\\UILibrary\\Models\\Announcement',
    'fieldDefinitions' => [
        'title' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Title',
            'validation' => 'required|string|max:255',
            'filterable' => true,
            'searchable' => true,
        ],
        'content' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'textarea',
            'label' => 'Content',
            'validation' => 'required|string|max:2000',
        ],
        'severity' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'select',
            'label' => 'Severity',
            'validation' => 'required|string|in:info,warning,critical,success',
            'options' => [
                'info'     => '🔵 Information',
                'warning'  => '🟡 Warning',
                'critical' => '🔴 Critical',
                'success'  => '🟢 Success',
            ],
            'filterable' => true,
        ],
        'is_active' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'checkbox',
            'label' => 'Active',
            'validation' => 'boolean',
            'filterable' => true,
        ],
        'starts_at' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'datetimepicker',
            'label' => 'Starts At',
            'validation' => 'nullable|date',
        ],
        'ends_at' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'datetimepicker',
            'label' => 'Ends At',
            'validation' => 'nullable|date|after_or_equal:starts_at',
        ],
        'target_roles' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Target Roles',
            'validation' => 'nullable',
            'help_text' => 'JSON array of role names, e.g. ["employee","manager"]. Leave empty for all.',
        ],
        'target_companies' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Target Companies',
            'validation' => 'nullable',
            'help_text' => 'JSON array of company IDs, e.g. [1,2]. Leave empty for all.',
        ],
        'created_at' => [
            'display' => 'inline',
            'fillable' => false,
            'field_type' => 'datetimepicker',
            'label' => 'Created At',
        ],
    ],
    'hiddenFields' => [
        'onTable' => [
            '0' => 'content',
            '1' => 'target_roles',
            '2' => 'target_companies',
            '3' => 'updated_at',
        ],
        'onNewForm' => [
            '0' => 'created_at',
            '1' => 'updated_at',
        ],
        'onEditForm' => [
            '0' => 'created_at',
            '1' => 'updated_at',
        ],
        'onQuery' => [],
    ],
    'simpleActions' => [
        '0' => 'show',
        '1' => 'edit',
        '2' => 'delete',
    ],
    'isTransaction' => false,
    'crudType' => 'drawers',
    'includeControllers' => false,
    'tableDefaultFields' => [
        '0' => 'title',
        '1' => 'severity',
        '2' => 'is_active',
        '3' => 'starts_at',
        '4' => 'ends_at',
        '5' => 'created_at',
    ],
    'addRoutes' => false,
    'dispatchEvents' => false,
    'controls' => [
        'addButton' => true,
        'files' => [
            'export' => ['csv', 'xls'],
            'print' => false,
        ],
        'perPage' => [10, 25, 50],
        'search' => true,
        'showHideColumns' => true,
        'filterColumns' => true,
        'editable' => true,
        'softDelete' => true,
        'restore' => true,
        'forceDelete' => true,
        'trashView' => true,
        'bulkActions' => [
            'export' => ['csv', 'xls'],
            'delete' => true,
        ],
    ],
    'fieldGroups' => [
        'content' => [
            'title' => 'Announcement',
            'groupType' => 'admin',
            'icon' => 'fas fa-bullhorn',
            'fields' => ['title', 'content', 'severity', 'is_active'],
        ],
        'targeting' => [
            'title' => 'Targeting & Schedule',
            'groupType' => 'admin',
            'icon' => 'fas fa-filter',
            'fields' => ['target_roles', 'target_companies', 'starts_at', 'ends_at'],
        ],
    ],
    'switchViews' => [
        'default' => 'table',
        'list' => [
            'enabled' => true,
            'titleFields' => ['title'],
            'subtitleFields' => ['severity'],
            'contentFields' => ['is_active', 'starts_at', 'ends_at'],
            'badgeField' => 'severity',
            'badgeColors' => [
                'info'     => 'primary',
                'warning'  => 'warning',
                'critical' => 'danger',
                'success'  => 'success',
            ],
        ],
        'table' => ['enabled' => true],
    ],
];
