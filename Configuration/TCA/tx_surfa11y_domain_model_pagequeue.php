<?php
return [
    'ctrl' => [
        'title' => 'Page Queue',
        'label' => 'url',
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
        '1' => ['showitem' => 'sys_language_uid, l10n_parent, l10n_diffsource, page, url'],
    ],
    'columns' => [
        'page' => [
            'exclude' => true,
            'label' => 'LLL:EXT:surfa11y/Resources/Private/Language/locallang_db.xlf:tx_surfa11y_domain_model_pagequeue.page',
            'config' => [
                'type' => 'number'
            ],
        ],
        'url' => [
            'exclude' => true,
            'label' => 'LLL:EXT:surfa11y/Resources/Private/Language/locallang_db.xlf:tx_surfa11y_domain_model_pagequeue.url',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim'
            ],
        ]
    ],
];
