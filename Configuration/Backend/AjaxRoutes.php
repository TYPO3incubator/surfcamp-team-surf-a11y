<?php

/**
 * Definitions for routes provided by EXT:surfa11y
 * Contains all AJAX-based routes for entry points
 */
return [
    'surfa11y_scanEnqueue' => [
        'path' => '/surfa11y/scan/enqueue',
        'target' => \SURFCAMP\Surfa11y\Controller\PageScannerController::class . '::enqueueScanAction',
        'inheritAccessFromModule' => 'dashboard',
    ],
];
