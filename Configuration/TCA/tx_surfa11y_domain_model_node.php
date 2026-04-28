<?php
return [
    'ctrl' => [
        'title' => 'Node',
        'label' => 'target',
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
        '1' => [
            'showitem' => 'page, impact, html, target, issues',
        ],
    ],

    'columns' => [
        'page' => [
            'exclude' => true,
            'label' => 'Page',
            'config' => [
                'type' => 'number',
            ],
        ],

        'impact' => [
            'exclude' => true,
            'label' => 'Impact',
            'config' => [
                'type' => 'input',
            ],
        ],

        'html' => [
            'exclude' => true,
            'label' => 'HTML Snippet',
            'config' => [
                'type' => 'text',
                'rows' => 10,
                'wrap' => 'off',
            ],
        ],

        'target' => [
            'exclude' => true,
            'label' => 'Target',
            'config' => [
                'type' => 'input',
            ],
        ],

        'issues' => [
            'exclude' => true,
            'label' => 'Issues',
            'config' => [
                'type' => 'group',
                'allowed' => 'tx_surfa11y_domain_model_issue',
                'MM' => 'tx_surfa11y_issue_node_mm',
                'MM_opposite_field' => 'nodes',
            ],
        ]
    ],
];
