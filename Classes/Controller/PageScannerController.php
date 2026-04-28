<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Controller;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use SURFCAMP\Surfa11y\Service\PageService;
use TYPO3\CMS\Backend\Attribute\AsController;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Http\JsonResponse;

#[AsController]
class PageScannerController
{
    public function __construct(
        private readonly PageService $pageService,
    ) {}

    public function enqueueScanAction(ServerRequestInterface $request): ResponseInterface
    {
        $pid = (int)($request->getQueryParams()['pid'] ?? 1);
        try {
            $urls = $this->pageService->getPageUrlsRecursively($pid);
        } catch (\InvalidArgumentException|SiteNotFoundException $e) {
            return new JsonResponse(['message' => $e->getMessage()], 400);
        }
        $this->pageService->enqueueUrls($urls);

        return new JsonResponse([]);
    }

}
