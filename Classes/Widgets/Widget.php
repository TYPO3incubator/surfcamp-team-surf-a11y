<?php

namespace SURFCAMP\Surfa11y\Widgets;

use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Core\Page\JavaScriptModuleInstruction;
use TYPO3\CMS\Dashboard\Widgets\JavaScriptInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetContext;
use TYPO3\CMS\Dashboard\Widgets\WidgetRendererInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetResult;

class Widget implements WidgetRendererInterface, JavaScriptInterface
{
    public function __construct(
        private readonly WidgetConfigurationInterface $configuration,
        private readonly BackendViewFactory $backendViewFactory,
        private readonly array $options = [],
    ) {}

    public function renderWidget(WidgetContext $context): WidgetResult
    {
        $view = $this->backendViewFactory->create($context->request);

        $view->assignMultiple([
            'options' => $this->options,
            'configuration' => $this->configuration,
        ]);

        return new WidgetResult(
            $view->render('Widget/Widget'),
            'Surfa11y Widget',
            true,
        );
    }


    public function getSettingsDefinitions(): array
    {
        return [];
    }

    public function getJavaScriptModuleInstructions(): array
    {
        return [
            JavaScriptModuleInstruction::create('@surfcamp/surfa11y/scan-ajax-endpoint.js'),
        ];
    }

    public function getOptions(): array
    {
        return $this->options;
    }
}
