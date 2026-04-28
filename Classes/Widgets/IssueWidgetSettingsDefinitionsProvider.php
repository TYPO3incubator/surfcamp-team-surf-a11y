<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Widgets;

use SURFCAMP\Surfa11y\Service\PageService;
use SURFCAMP\Surfa11y\Widgets\Provider\IssueDataProvider;
use TYPO3\CMS\Core\Context\LanguageAspectFactory;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Settings\SettingDefinition;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final readonly class IssueWidgetSettingsDefinitionsProvider
{
    public function __construct(
        private IssueDataProvider $issueDataProvider,
        private PageService $pageService,
    ) {}

    /**
     * @return SettingDefinition[]
     */
    public function getDefinitions(array $options = []): array
    {
        return [
            new SettingDefinition(
                key: 'rootPage',
                type: 'int',
                default: (int)($this->options['rootPage'] ?? ''),
                label: 'Root Page ID',
                description: 'Choose a domain to be checked and set the root-page id',
                enum: $this->getSitesEnum(),
            ),
            new SettingDefinition(
                key: 'issueType',
                type: 'string',
                default: (string)($options['issueType'] ?? ''),
                label: 'Issue Type',
                description: 'Choose an issue type to display',
                readonly: array_key_exists('issueType', $options),
                enum: $this->buildEnum(
                    values: $options['issueTypes'] ?? $this->getAvailableIssueTypes(),
                    emptyLabel: 'All Issue Types',
                ),
            ),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function buildEnum(array $values, string $emptyLabel): array
    {
        $enum = ['' => $emptyLabel];

        foreach ($values as $key => $value) {
            if (is_int($key)) {
                $enum[(string)$value] = (string)$value;
                continue;
            }

            $enum[(string)$key] = (string)$value;
        }

        return $enum;
    }

    /**
     * @return list<string>
     */
    private function getAvailableDomains(): array
    {
        $domains = [];

        foreach ($this->issueDataProvider->getItems() as $item) {
            $url = $item['url'] ?? null;
            if (is_string($url) && $url !== '') {
                $domains[$url] = $url;
            }
        }

        return array_values($domains);
    }

    /**
     * @return list<string>
     */
    private function getAvailableIssueTypes(): array
    {
        $issueTypes = [];

        foreach ($this->issueDataProvider->getItems() as $item) {
            foreach (['violations', 'incomplete'] as $resultType) {
                foreach ($item[$resultType] ?? [] as $issue) {
                    $issueId = $issue->getId() ?? null;
                    if (is_string($issueId) && $issueId !== '') {
                        $issueTypes[$issueId] = $issueId;
                    }
                }
            }
        }

        return array_values($issueTypes);
    }

    private function getSitesEnum(): array {
        $siteFinder = GeneralUtility::makeInstance(SiteFinder::class);
        $siteObjects = $siteFinder->getAllSites();

        $sites = [0 => 'Please select a site'];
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

                $pageRepository = GeneralUtility::makeInstance(PageRepository::class);
                $languageAspect = LanguageAspectFactory::createFromSiteLanguage($siteLanguage);
                $pages = $pageRepository->getPagesOverlay([$siteObject->getRootPageId()], $languageAspect);

                if (
                    empty($pages)
                    || !$pageRepository->isPageSuitableForLanguage($pages[0], $languageAspect)
                    || $this->pageService->pageExists($pages[0]['_LOCALIZED_UID']) === false) {
                    continue;
                }

                $sites[$pages[0]['_LOCALIZED_UID']] = (string)$siteLanguage->getBase();
            }
        }

        return $sites;
    }
}
