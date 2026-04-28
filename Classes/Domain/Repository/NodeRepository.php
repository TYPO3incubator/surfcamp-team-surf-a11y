<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Repository;

use Doctrine\DBAL\ParameterType;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * The repository for Node
 */
class NodeRepository extends Repository
{
    public function removeByPage(int $page): void
    {
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable('tx_surfa11y_domain_model_node');
        $queryBuilder->delete('tx_surfa11y_domain_model_node')
            ->where(
                $queryBuilder->expr()->eq('page', $queryBuilder->createNamedParameter($page, ParameterType::INTEGER))
            )
            ->executeStatement();
    }
}
