<?php

/**
 * What's New Items — Admin Data Table
 *
 * Config key: admin.whats_new
 */
return [
    'model' => 'QuickerFaster\\UILibrary\\Models\\WhatsNewItem',
    'fieldDefinitions' => [
        'version' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Version',
            'validation' => 'required|string|max:50',
            'filterable' => true,
            'searchable' => true,
        ],
        'company_id' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'select',
            'label' => 'Target Company',
            'validation' => 'nullable|exists:companies,id',
            'hint' => 'Leave empty to show to all companies',
            'options' => [
                'model' => 'QuickerFaster\\UILibrary\\Core\\Organization\\Models\\Company',
                'column' => 'name',
            ],
        ],
        'title' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Title',
            'validation' => 'required|string|max:255',
            'filterable' => true,
            'searchable' => true,
        ],
        'description' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'textarea',
            'label' => 'Description',
            'validation' => 'required|string|max:2000',
        ],
        'link_url' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Link URL',
            'validation' => 'nullable|url|max:2048',
            'hint' => 'Optional. Users will see a "Try it →" link when set.',
            'filterable' => false,
            'searchable' => false,
        ],
        'icon' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'string',
            'label' => 'Icon (FontAwesome)',
            'validation' => 'nullable|string|max:100',
            'hint' => 'e.g., fas fa-star, fas fa-rocket',
        ],
        'order' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'integer',
            'label' => 'Display Order',
            'validation' => 'nullable|integer|min:0',
            'hint' => 'Lower numbers appear first',
        ],
        'is_active' => [
            'display' => 'inline',
            'fillable' => true,
            'field_type' => 'boolcheckbox',
            'label' => 'Active',
            'validation' => 'boolean',
            'filterable' => true,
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
            '0' => 'description',
            '1' => 'link_url',
            '2' => 'company_id',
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
        '0' => 'version',
        '1' => 'title',
        '2' => 'icon',
        '3' => 'order',
        '4' => 'is_active',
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
            'title' => 'What\'s New Item',
            'groupType' => 'admin',
            'icon' => 'fas fa-gift',
            'fields' => ['version', 'company_id', 'title', 'description', 'link_url', 'icon', 'order', 'is_active'],
        ],
    ],
    'switchViews' => [
        'default' => 'table',
        'list' => [
            'enabled' => true,
            'titleFields' => ['title'],
            'subtitleFields' => ['version'],
            'contentFields' => ['description', 'is_active'],
            'badgeField' => 'is_active',
            'badgeColors' => [
                '1' => 'success',
                '0' => 'secondary',
            ],
        ],
        'table' => ['enabled' => true],
    ],
];
