<?php
return [
    'ctrl' => [
        'title' => 'Issue',
        'label' => 'id',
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
        '1' => ['showitem' => 'page, id, impact, description, help, helpUrl, tags, nodes'],
    ],

    'columns' => [
        'page' => [
            'exclude' => true,
            'label' => 'Page',
            'config' => [
                'type' => 'number',
                'size' => 20,
            ],
        ],

        'id' => [
            'exclude' => true,
            'label' => 'Id',
            'config' => [
                'type' => 'input',
                'size' => 20,
            ],
        ],

        'impact' => [
            'exclude' => true,
            'label' => 'Impact',
            'config' => [
                'type' => 'input'
            ],
        ],

        'description' => [
            'exclude' => true,
            'label' => 'Description',
            'config' => [
                'type' => 'text',
                'rows' => 3,
            ],
        ],

        'help' => [
            'exclude' => true,
            'label' => 'Help',
            'config' => [
                'type' => 'text',
                'rows' => 3,
            ],
        ],

        'helpUrl' => [
            'exclude' => true,
            'label' => 'Help URL',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
                'size' => 50,
            ],
        ],

        'tags' => [
            'exclude' => true,
            'label' => 'Tags',
            'config' => [
                'type' => 'group',
                'allowed' => 'tx_surfa11y_domain_model_tag',
                'MM' => 'tx_surfa11y_issue_tag_mm',
            ],
        ],

        'nodes' => [
            'exclude' => true,
            'label' => 'Nodes',
            'config' => [
                'type' => 'group',
                'allowed' => 'tx_surfa11y_domain_model_node',
                'MM' => 'tx_surfa11y_issue_node_mm',
            ],
        ]
    ],
];
