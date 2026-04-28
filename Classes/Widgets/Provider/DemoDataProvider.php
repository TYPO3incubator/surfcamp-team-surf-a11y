<?php

namespace SURFCAMP\Surfa11y\Widgets\Provider;

use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;

final readonly class DemoDataProvider implements ListDataProviderInterface
{
    public function getItems() : array
    {
        return [
            [
                'url' => 'https://dequeuniversity.com/demo/mars/',
                'violations' => [
                    [
                        'id' => 'button-name',
                        'impact' => 'critical',
                        'description' => 'Ensure buttons have discernible text',
                        'help' => 'Buttons must have discernible text',
                        'nodes' => [
                            [
                                'impact' => 'critical',
                                'html' => '<button class="ui-datepicker-trigger" type="button"></button>',
                                'target' => ['.departure-date > .ui-datepicker-trigger:nth-child(4)'],
                                'failureSummary' => 'Fix any of the following: Element does not have inner text that is visible to screen readers',
                            ],
                            [
                                'impact' => 'critical',
                                'html' => '<button class="ytmVideoInfoChannelAvatar"><img alt="thumbnail-image"></button>',
                                'target' => ['#player', '.ytmVideoInfoChannelAvatar'],
                                'failureSummary' => 'Fix any of the following: Element does not have inner text that is visible to screen readers',
                            ],
                        ],
                    ],
                    [
                        "id" => "image-alt",
                        "impact" => "critical",
                        "tags" => [
                            "cat.text-alternatives",
                            "wcag2a",
                            "wcag111",
                            "section508",
                            "section508.22.a",
                            "TTv5",
                            "TT7.a",
                            "TT7.b",
                            "EN-301-549",
                            "EN-9.1.1.1",
                            "ACT",
                            "RGAAv4",
                            "RGAA-1.1.1"
                        ],
                        "description" => "Ensure <img> elements have alternative text or a role of none or presentation",
                        "help" => "Images must have alternative text",
                        "helpUrl" => "https://dequeuniversity.com/rules/axe/4.11/image-alt?application=playwright",
                        "nodes" => [
                            [
                                "any" => [
                                    [
                                        "id" => "has-alt",
                                        "data" => null,
                                        "relatedNodes" => [],
                                        "impact" => "critical",
                                        "message" => "Element does not have an alt attribute"
                                    ],
                                    [
                                        "id" => "aria-label",
                                        "data" => null,
                                        "relatedNodes" => [],
                                        "impact" => "critical",
                                        "message" => "aria-label attribute does not exist or is empty"
                                    ],
                                ],
                                "all" => [],
                                "none" => [],
                                "impact" => "critical",
                                "html" => "<img src=\"/assets/demo-sites/mars/js/seg\" width=\"1\" height=\"1\">",
                                "target" => [
                                    "img[src$=\"seg\"]"
                                ],
                                "failureSummary" => "Fix any of the following:\n  Element does not have an alt attribute\n  aria-label attribute does not exist or is empty\n  aria-labelledby attribute does not exist, references elements that do not exist or references elements that are empty\n  Element has no title attribute\n  Element's default semantics were not overridden with role=\"none\" or role=\"presentation\""
                            ],
                            [
                                "any" => [
                                    [
                                        "id" => "has-alt",
                                        "data" => null,
                                        "relatedNodes" => [],
                                        "impact" => "critical",
                                        "message" => "Element does not have an alt attribute"
                                    ],
                                    [
                                        "id" => "aria-label",
                                        "data" => null,
                                        "relatedNodes" => [],
                                        "impact" => "critical",
                                        "message" => "aria-label attribute does not exist or is empty"
                                    ],
                                    [
                                        "id" => "aria-labelledby",
                                        "data" => null,
                                        "relatedNodes" => [],
                                        "impact" => "critical",
                                        "message" => "aria-labelledby attribute does not exist, references elements that do not exist or references elements that are empty"
                                    ],
                                ],
                                "all" => [],
                                "none" => [],
                                "impact" => "critical",
                                "html" => "<img src=\"/assets/demo-sites/mars/images/mars-spaceman.jpg\" class=\"\" width=\"210\" height=\"120\">",
                                "target" => [
                                    "li =>nth-child(1) > a[href=\"mars2.html?a=crater_adventure\"] > img[width=\"210\"][height=\"120\"]"
                                ],
                                "failureSummary" => "Fix any of the following =>\n  Element does not have an alt attribute\n  aria-label attribute does not exist or is empty\n  aria-labelledby attribute does not exist, references elements that do not exist or references elements that are empty\n  Element has no title attribute\n  Element's default semantics were not overridden with role=\"none\" or role=\"presentation\""
                            ],
                        ]
                    ],
                ],
                'incomplete' => [
                    [
                        'id' => 'color-contrast',
                        'impact' => 'serious',
                        'description' => 'Ensure the contrast between foreground and background colors meets WCAG 2 AA minimum contrast ratio thresholds',
                        'help' => 'Elements must meet minimum color contrast ratio thresholds',
                        'nodes' => [
                            [
                                'impact' => 'serious',
                                'html' => '<span class="price">$199</span>',
                                'target' => ['.price'],
                                'failureSummary' => 'Unable to determine contrast ratio - background image present',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
