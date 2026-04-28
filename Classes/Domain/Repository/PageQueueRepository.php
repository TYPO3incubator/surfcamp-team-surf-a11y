<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Repository;

use SURFCAMP\Surfa11y\Domain\Model\PageQueue;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * The repository for PageQueue
 */
class PageQueueRepository extends Repository
{
    /**
     * Returns the next object of this repository.
     *
     * @return PageQueue|null
     */
    public function findNext(): ?PageQueue
    {
        $query = $this->createQuery();
        $querySettings = $query->getQuerySettings()->setRespectStoragePage(false);
        $query->setQuerySettings($querySettings);
        $this->addTableToCacheTags($query);
        return $query->execute()->getFirst();
    }
}
