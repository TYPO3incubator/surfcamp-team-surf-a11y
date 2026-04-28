<?php
return [
    'ctrl' => [
        'title' => 'Scan',
        'label' => 'date',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'iconfile' => 'EXT:surfa11y/Resources/Public/Icons/pagequeue.svg',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        '1' => ['showitem' => 'date'],
    ],
    'columns' => [
        'page' => [
            'exclude' => true,
            'label' => 'Page',
            'config' => [
                'type' => 'number'
            ],
        ],

        'date' => [
            'exclude' => true,
            'label' => 'Date',
            'config' => [
                'type' => 'datetime'
            ],
        ],

        'passes' => [
            'exclude' => true,
            'label' => 'Passes',
            'config' => [
                'type' => 'number',
            ],
        ],

        'violations' => [
            'exclude' => true,
            'label' => 'Violations',
            'config' => [
                'type' => 'number',
            ],
        ],

        'incomplete' => [
            'exclude' => true,
            'label' => 'Incomplete',
            'config' => [
                'type' => 'number',
            ],
        ],
    ],
];
