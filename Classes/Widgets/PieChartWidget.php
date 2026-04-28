<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Widgets;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use SURFCAMP\Surfa11y\Domain\Model\Issue;
use SURFCAMP\Surfa11y\Domain\Model\Scan;
use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Core\Page\JavaScriptModuleInstruction;
use TYPO3\CMS\Dashboard\WidgetApi;
use TYPO3\CMS\Dashboard\Widgets\AdditionalCssInterface;
use TYPO3\CMS\Dashboard\Widgets\ChartDataProviderInterface;
use TYPO3\CMS\Dashboard\Widgets\EventDataInterface;
use TYPO3\CMS\Dashboard\Widgets\JavaScriptInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetContext;
use TYPO3\CMS\Dashboard\Widgets\WidgetRendererInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetResult;

class PieChartWidget implements WidgetRendererInterface, EventDataInterface, AdditionalCssInterface, JavaScriptInterface
{
    protected int $passed = 0;
    protected int $failed = 0;

    public function __construct(
        private readonly WidgetConfigurationInterface $configuration,
        private readonly BackendViewFactory $backendViewFactory,
        private readonly ChartDataProviderInterface $dataProvider,
        private readonly IssueWidgetSettingsDefinitionsProvider $settingsDefinitionsProvider,
        private readonly array $options = []
    ) {}

    public function getSettingsDefinitions(): array
    {
        return $this->settingsDefinitionsProvider->getDefinitions($this->options);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function renderWidget(WidgetContext $context): WidgetResult
    {
        $settings = $context->settings;
        $rootPage = $settings->get('rootPage');
        $issueType = $settings->get('issueType');

        $chartData = $this->dataProvider->getChartData();
        $this->passed = 0;
        $this->failed = 0;

        /** @var Issue $issue */
        foreach ($chartData['issues'] as $issue) {
            if($rootPage !== 0 && $issue->getPage() !== $rootPage) {
                continue;
            }

            if($issueType == "") {
                $this->failed++;
            } else if ($issue->getId() === $issueType) {
                $this->failed++;
            }
        }

        /** @var Scan $scan */
        foreach ($chartData['scans'] as $scan) {
            if($rootPage == 0) {
                $this->passed += $scan->getPasses();
                } else if($scan->getPage() === $rootPage) {
                $this->passed = $scan->getPasses();
                break;
            }
        }

        $view = $this->backendViewFactory->create($context->request);
        $view->assignMultiple([
            'options' => $this->options,
            'configuration' => $this->configuration,
            'issueType' => $issueType,
            'rootPage' => $rootPage,
            'centerText' => $this->buildCenterTextConfig()['text'],
        ]);

        return new WidgetResult(
            content: $view->render('PieChartWidget/Widget'),
            label: 'A11y Check for page: ' . $rootPage,
            refreshable: $this->options['refreshAvailable'] ?? false,
        );
    }

    public function getEventData(): array
    {
        return [
            'graphConfig' => [
                'type' => 'doughnut',
                'data' =>  [
                    'labels' => [
                        'Failed',
                        'Passed',
                    ],
                    'datasets' => [
                        [
                            'backgroundColor' => array_slice(WidgetApi::getDefaultChartColors(), 0, 3),
                            'data' => [
                                $this->passed + $this->failed > 0 ? $this->failed : 0,
                                $this->passed + $this->failed > 0 ? $this->passed : 1
                            ],
                        ],
                    ],
                ],
                'options' => [
                    'maintainAspectRatio' => false,
                    'plugins' => [
                        'legend' => [
                            'display' => true,
                            'position' => 'bottom',
                        ],
                    ],
                ],
            ],
        ];
    }

    public function getCssFiles(): array
    {
        return [
            'EXT:surfa11y/Resources/Public/Css/pie-chart-widget.css',
        ];
    }

    public function getJavaScriptModuleInstructions(): array
    {
        return [
            JavaScriptModuleInstruction::create('@typo3/dashboard/contrib/chartjs.js'),
            JavaScriptModuleInstruction::create('@surfcamp/surfa11y/pie-chart-center-text-positioner.js'),
            JavaScriptModuleInstruction::create('@typo3/dashboard/chart-initializer.js'),
        ];
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    private function buildCenterTextConfig(): array
    {
        $total = $this->passed + $this->failed;
        $percentage = $total > 0 ? (($total - $this->failed) / $total) * 100 : 100;
        $percentageText = rtrim(rtrim(number_format($percentage, 1, '.', ''), '0'), '.');

        return [
            'text' => $percentageText .  '%',
        ];
    }
}
