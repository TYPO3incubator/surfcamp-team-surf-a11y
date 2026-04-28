<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Widgets;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Http\Message\ServerRequestInterface;
use SURFCAMP\Surfa11y\Service\PageService;
use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Core\Settings\SettingDefinition;
use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;
use TYPO3\CMS\Dashboard\Widgets\RequestAwareWidgetInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetContext;
use TYPO3\CMS\Dashboard\Widgets\WidgetRendererInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetResult;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class IssueListWidget implements WidgetRendererInterface, RequestAwareWidgetInterface
{
    private ServerRequestInterface $request;

    public function __construct(
        private readonly WidgetConfigurationInterface $configuration,
        private readonly ListDataProviderInterface $dataProvider,
        private readonly BackendViewFactory $backendViewFactory,
        private readonly IssueWidgetSettingsDefinitionsProvider $settingsDefinitionsProvider,
        private readonly PageService $pageService,
        private readonly array $options = [],
    ) {}

    /**
     * @return SettingDefinition[]
     */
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
        $rootPageId = (int)$settings->get('rootPage');
        $issueType = $settings->get('issueType');

        if($this->pageService->pageExists($rootPageId) === false) {
            $rootPageId = 0;
        }

        $view = $this->backendViewFactory->create($context->request);
        $view->assignMultiple([
            'items' => $this->getItems(),
            'rootPage' => $rootPageId,
            'issueType' => $issueType,
            'options' => $this->options,
            'configuration' => $this->configuration,
        ]);

         $label = $rootPageId === 0
            ? LocalizationUtility::translate(
                'accessibility.widget.invalidRootPage',
                'surfa11y',
                request: $this->request
            )
            : LocalizationUtility::translate(
                'accessibility.widget.title',
                'surfa11y',
                [$this->pageService->getSiteBaseUrl($rootPageId, $this->pageService->getRootPageLanguageId($rootPageId))],
                request: $this->request
            );

        // Use settings to customize widget output
        return new WidgetResult(
            content: $view->render('IssueListWidget/Widget'),
            label: $label,
            refreshable: true
        );
    }

    protected function getItems(): array
    {
        return $this->dataProvider->getItems();
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function setRequest(ServerRequestInterface $request): void
    {
        $this->request = $request;
    }
}
