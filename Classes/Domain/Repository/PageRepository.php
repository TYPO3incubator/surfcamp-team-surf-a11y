<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Repository;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Exception;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DocumentTypeExclusionRestriction;
use TYPO3\CMS\Core\Domain\Repository\PageRepository as CorePageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class PageRepository extends CorePageRepository
{
    /**
     * Get all subpages as raw database records. Also includes the page of $rootPageUid itself.
     *
     * @param int $rootPageUid Uid of the site root page
     * @param int|null $languageId Uid of the overlay language
     * @return list<array<string, mixed>> List of page records
     */
    public function getSubpageRecords(int $rootPageUid, int|null $languageId = null): array
    {
        $pids = $this->getPageIdsRecursive([$rootPageUid], 50);

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable('pages');
        $queryBuilder
            ->getRestrictions()
            ->add(
                GeneralUtility::makeInstance(DocumentTypeExclusionRestriction::class, [
                    CorePageRepository::DOKTYPE_LINK,
                    CorePageRepository::DOKTYPE_SHORTCUT,
                    CorePageRepository::DOKTYPE_BE_USER_SECTION,
                    CorePageRepository::DOKTYPE_MOUNTPOINT,
                    CorePageRepository::DOKTYPE_SPACER,
                    CorePageRepository::DOKTYPE_SYSFOLDER,
                ]),
            );

        try {
            $rows = $queryBuilder
                ->select('*')
                ->from('pages')
                ->where(
                    $queryBuilder->expr()->in(
                        'uid',
                        $queryBuilder->createNamedParameter($pids, ArrayParameterType::INTEGER),
                    ),
                )
                ->executeQuery()
                ->fetchAllAssociative();

            if ($languageId !== null) {
                $rows = array_filter($this->getPagesOverlay($rows, $languageId), function ($row) {
                    return array_key_exists('_LOCALIZED_UID', $row);
                });
            }

            return $rows;
        } catch (Exception) {
            $this->logger->critical('Could not read from database.');
            return [];
        }
    }
}
