<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Service;

use Psr\Http\Message\UriInterface;
use Psr\Log\LoggerInterface;
use SURFCAMP\Surfa11y\Domain\Model\PageQueue;
use SURFCAMP\Surfa11y\Domain\Repository\PageQueueRepository;
use SURFCAMP\Surfa11y\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;

class PageService
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly PageRepository $pageRepository,
        private readonly PageQueueRepository $pageQueueRepository,
        private readonly PersistenceManager $persistenceManager,
    ) {}

    public function getRootPageBaseUrl(int $rootPageUid): string
    {
        if (empty($this->pageRepository->getPage($rootPageUid))) {
            return '';
        }

        $languageId = $this->getRootPageLanguageId($rootPageUid);
        try {
            return (string)$this->getSiteBaseUrl($rootPageUid, $languageId);
        } catch (SiteNotFoundException $e) {
            return '';
        }
    }

    /**
     * Get all page URLs of the given site root page recursively.
     *
     * @param int $rootPageUid Uid of the site root page
     * @return array<int, string> Associative array of uid => URLs
     * @throws \InvalidArgumentException if the given $rootPageUid is invalid
     * @throws SiteNotFoundException if no site is found for the given $rootPageUid
     */
    public function getPageUrlsRecursively(int $rootPageUid): array
    {
        if (empty($this->pageRepository->getPage($rootPageUid))) {
            throw new \InvalidArgumentException('Invalid $rootPageUid given');
        }

        $languageId = $this->getRootPageLanguageId($rootPageUid);
        $originalRootPageUid = $this->getOriginalRootPageUid($rootPageUid);
        $pages = $this->pageRepository->getSubpageRecords(
            $originalRootPageUid,
            $originalRootPageUid === $rootPageUid ? null : $languageId
        );
        return $this->getUrlsFromPageRecords($originalRootPageUid, $languageId, $pages);
    }

    public function enqueueUrls(array $urls): void
    {
        foreach ($urls as $pageUid => $url) {
            if($this->pageQueueRepository->findOneBy(['page' => $pageUid]) !== null) {
                continue;
            }

            $pageQueue = GeneralUtility::makeInstance(PageQueue::class);
            $pageQueue->setPage($pageUid);
            $pageQueue->setUrl($url);
            try {
                $this->pageQueueRepository->add($pageQueue);
            } catch (IllegalObjectTypeException) {
                $this->logger->critical('Illegal object type given to PageQueueRepository.');
            }
        }
        $this->persistenceManager->persistAll();
    }

    /**
     * Get URLs from the page records by combining the site base URL with the pages' slugs.
     *
     * @param int $rootPageUid Uid of the site root page
     * @param int $languageId Uid of the overlay language
     * @param list<array<string, mixed>> $pages List of page records
     * @return list<string> List of URLs
     * @throws SiteNotFoundException
     */
    private function getUrlsFromPageRecords(int $rootPageUid, int $languageId, array $pages): array
    {
        $baseUri = $this->getSiteBaseUrl($rootPageUid, $languageId);
        if ($baseUri === null) {
            return [];
        }

        $urls = [];
        foreach ($pages as $page) {
            $urls[$page['_LOCALIZED_UID'] ?? $page['uid']] = (string)$baseUri->withPath(
                rtrim($baseUri->getPath(), '/') . '/' . ltrim($page['slug'], '/')
            );
        }
        return $urls;
    }

    /**
     * @param int $rootPageUid
     * @param int $languageId
     * @return UriInterface|null
     * @throws SiteNotFoundException if no site exists for the given $rootPageUid
     */
    public function getSiteBaseUrl(int $rootPageUid, int $languageId): UriInterface|null
    {
        $site = GeneralUtility::makeInstance(SiteFinder::class)->getSiteByRootPageId($rootPageUid);
        return $site->getLanguageById($languageId)->getBase();
    }

    private function getOriginalRootPageUid(int $rootPageUid): int
    {
        $rootPage = $this->pageRepository->getPage($rootPageUid);
        while ($rootPage['l10n_parent'] > 0) {
            $rootPage = $this->pageRepository->getPage($rootPage['l10n_parent']);
        }
        return $rootPage['uid'];
    }

    public function getRootPageLanguageId(int $rootPageUid): int
    {
        $rootPage = $this->pageRepository->getPage($rootPageUid);
        return $rootPage['sys_language_uid'];
    }

    public function pageExists(int $pageUid): bool
    {
        return !empty($this->pageRepository->getPage($pageUid, true));
    }

}
