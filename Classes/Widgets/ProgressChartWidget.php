<?php

namespace SURFCAMP\Surfa11y\Widgets;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Core\Page\JavaScriptModuleInstruction;
use TYPO3\CMS\Core\Settings\SettingDefinition;
use TYPO3\CMS\Dashboard\WidgetApi;
use TYPO3\CMS\Dashboard\Widgets\AdditionalCssInterface;
use TYPO3\CMS\Dashboard\Widgets\ChartDataProviderInterface;
use TYPO3\CMS\Dashboard\Widgets\EventDataInterface;
use TYPO3\CMS\Dashboard\Widgets\JavaScriptInterface;
use TYPO3\CMS\Dashboard\Widgets\RequestAwareWidgetInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetContext;
use TYPO3\CMS\Dashboard\Widgets\WidgetRendererInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetResult;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class ProgressChartWidget implements WidgetRendererInterface, RequestAwareWidgetInterface, EventDataInterface, AdditionalCssInterface, JavaScriptInterface
{
    private ServerRequestInterface $request;
    private int $page = 0;

    public function __construct(
    private readonly WidgetConfigurationInterface $configuration,
    private readonly BackendViewFactory $backendViewFactory,
    private readonly ChartDataProviderInterface $dataProvider,
    private readonly array $options = []
  ) {}

    /**
     * @return SettingDefinition[]
     */
    public function getSettingsDefinitions(): array
    {
        return [
            new SettingDefinition(
                key: 'page',
                type: 'int',
                default: (int)($this->options['page'] ?? ''),
                label: 'Page ID',
                description: 'Choose a page to be displayed',
            ),
        ];
    }

    public function setRequest(ServerRequestInterface $request): void
    {
        $this->request = $request;
    }

    public function renderWidget(WidgetContext $context): WidgetResult
    {
        $settings = $context->settings;
        $this->page = (int)$settings->get('page');

        $view = $this->backendViewFactory->create($context->request);
        $view->assignMultiple([
            'options' => $this->options,
            'configuration' => $this->configuration,
        ]);

        return new WidgetResult(
            $view->render('ProgressChartWidget/Widget'),
            LocalizationUtility::translate('accessibility.widget.progress.title', 'surfa11y') ?? ''
        );
    }

  public function getEventData(): array
  {
      $chartData = $this->dataProvider->getChartData();
      if ($this->page === 0) {
          $data = [
              'labels' => [],
              'datasets' => [],
          ];
      } else {
          $data = [
              'labels' => $chartData['labels'][$this->page],
              'datasets' => [
                  [
                      'label' => 'Accessibility Score for page ' . $this->page,
                      'backgroundColor' => array_slice(WidgetApi::getDefaultChartColors(), 0, 3),
                      'data' => $chartData['scores'][$this->page],
                  ],
              ],
          ];
      }
    return [
        'graphConfig' => [
            'type' => 'line',
            'data' => $data,
            'options' => [
                'maintainAspectRatio' => false,
                'scales' => [
                    'y' => [
                        'min' => 0,
                        'max' => 100,
                        'title' => [
                            'display' => true,
                            'text' => 'Score (%)',
                        ],
                    ],
                    'x' => [
                        'ticks' => [
                            'maxTicksLimit' => 12,
                        ],
                    ],
                ],
                'plugins' => [
                    'legend' => [
                        'display' => false,
                    ],
                ],
            ],
        ]
    ];
  }

  public function getCssFiles(): array
  {
      return [
        'EXT:surfa11y/Resources/Public/Css/progress-chart-widget.css'
      ];
  }

  public function getJavaScriptModuleInstructions(): array
  {
      return [
          JavaScriptModuleInstruction::create('@typo3/dashboard/contrib/chartjs.js'),
          JavaScriptModuleInstruction::create('@typo3/dashboard/chart-initializer.js'),
      ];
  }

  public function getOptions(): array
  {
    return $this->options;
  }
}
