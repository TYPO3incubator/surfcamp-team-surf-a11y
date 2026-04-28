<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * The repository for Scans
 */
class ScanRepository extends Repository
{
    public function findLatest(int $limit = 12): array
    {
        $query = $this->createQuery();
        $query->setOrderings(['date' => 'DESC']);
        $query->setLimit($limit);
        return $query->execute()->toArray();
    }

    public function findLatestPerPage(): array
    {
        $query = $this->createQuery();
        $query->setOrderings(['date' => 'DESC']);
        $scans = $query->execute()->toArray();

        $latestScans = [];
        foreach ($scans as $scan) {
            $pageId = $scan->getPage();
            if (!isset($latestScans[$pageId])) {
                $latestScans[$pageId] = $scan;
            }
        }

        return array_values($latestScans);
    }
}
