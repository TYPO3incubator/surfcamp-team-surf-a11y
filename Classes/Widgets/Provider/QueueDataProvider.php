<?php

namespace SURFCAMP\Surfa11y\Widgets\Provider;

use SURFCAMP\Surfa11y\Domain\Repository\PageQueueRepository;
use SURFCAMP\Surfa11y\Domain\Repository\PageRepository;
use SURFCAMP\Surfa11y\Service\PageService;
use TYPO3\CMS\Core\Context\LanguageAspectFactory;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;

final readonly class QueueDataProvider implements ListDataProviderInterface
{
    public function __construct(
        private readonly PageQueueRepository $pageQueueRepository,
        private readonly PageRepository $pageRepository,
        private readonly PageService $pageService,
        private readonly SiteFinder $siteFinder
    )
    {
    }

    public function getItems() : array
    {
        return [
            'list' => $this->pageQueueRepository->findAll()->toArray(),
            'sites' => $this->getSitesEnum()
        ];
    }

    private function getSitesEnum(): array {
        $siteObjects = $this->siteFinder->getAllSites();

        $sites = [];
        foreach ($siteObjects as $siteObject) {
            $defaultSiteLanguage = $siteObject->getDefaultLanguage();
            foreach ($siteObject->getLanguages() as $siteLanguage) {
                if ($siteLanguage === $defaultSiteLanguage) {
                    if($this->pageService->pageExists($siteObject->getRootPageId()) === false) {
                        continue;
                    }

                    $sites[$siteObject->getRootPageId()] = (string)$siteLanguage->getBase();
                    continue;
                }

                $languageAspect = LanguageAspectFactory::createFromSiteLanguage($siteLanguage);
                $pages = $this->pageRepository->getPagesOverlay([$siteObject->getRootPageId()], $languageAspect);

                if (
                    empty($pages)
                    || !$this->pageRepository->isPageSuitableForLanguage($pages[0], $languageAspect)
                    || $this->pageService->pageExists($pages[0]['_LOCALIZED_UID']) === false) {
                    continue;
                }

                $sites[$pages[0]['_LOCALIZED_UID']] = (string)$siteLanguage->getBase();
            }
        }

        return $sites;
    }
}
