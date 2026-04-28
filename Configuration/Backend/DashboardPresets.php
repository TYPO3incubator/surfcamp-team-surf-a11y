<?php

return [
    'surfa11y' => [
        'title' => 'LLL:EXT:surfa11y/Resources/Private/Language/locallang.xlf:dashboard.surfa11y',
        'description' => 'LLL:EXT:surfa11y/Resources/Private/Language/locallang.xlf:dashboard.surfa11y.description',
        'iconIdentifier' => 'tx-surfa11y-widget',
        'defaultWidgets' => [
            'surfcamp.surfa11y.queueListWidget',
            'surfcamp.surfa11y.ProgressChartWidget',
            'surfcamp.surfa11y.issueListWidget',
        ],
        'showInWizard' => true,
    ],
];
