<?php

/**
 * Global Announcements — System Module Data Table
 *
 * Config key: system.global_announcement
 */
return [
    'model' => 'QuickerFaster\\UILibrary\\Models\\GlobalAnnouncement',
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
        'link_url' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Link URL',
            'validation' => 'nullable|url|max:2048',
            'hint' => 'Optional. Users will see a clickable link arrow when set.',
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
            'field_type' => 'boolcheckbox',
            'label' => 'Active',
            'validation' => 'boolean',
            'filterable' => true,
        ],
        'is_mandatory' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'boolcheckbox',
            'label' => 'Mandatory (cannot dismiss)',
            'validation' => 'boolean',
            'hint' => 'When checked, client users cannot dismiss this announcement.',
        ],
        'target_client_ids' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'textarea',
            'label' => 'Target Client IDs (JSON)',
            'validation' => 'nullable|json',
            'hint' => 'JSON array of client IDs, e.g. [1, 3, 5]. Leave empty for all clients.',
        ],
        'starts_at' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'datetimepicker',
            'label' => 'Starts At',
            'validation' => 'nullable|date',
            'hint' => 'Timezone: ' . config('app.timezone', 'UTC') . '. Leave empty for immediate start.',
        ],
        'ends_at' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'datetimepicker',
            'label' => 'Ends At',
            'validation' => 'nullable|date|after_or_equal:starts_at',
            'hint' => 'Timezone: ' . config('app.timezone', 'UTC') . '. Leave empty for indefinite.',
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
            '1' => 'link_url',
            '2' => 'target_client_ids',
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
        '3' => 'is_mandatory',
        '4' => 'starts_at',
        '5' => 'ends_at',
        '6' => 'created_at',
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
            'fields' => ['title', 'content', 'link_url', 'severity', 'is_active', 'is_mandatory'],
        ],
        'targeting' => [
            'title' => 'Targeting & Schedule',
            'groupType' => 'admin',
            'icon' => 'fas fa-filter',
            'fields' => ['target_client_ids', 'starts_at', 'ends_at'],
        ],
    ],
    'switchViews' => [
        'default' => 'table',
        'list' => [
            'enabled' => true,
            'titleFields' => ['title'],
            'subtitleFields' => ['severity'],
            'contentFields' => ['is_active', 'is_mandatory', 'starts_at', 'ends_at'],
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
