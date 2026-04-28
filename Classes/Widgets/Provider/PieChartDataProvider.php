<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Widgets\Provider;

use SURFCAMP\Surfa11y\Domain\Model\Node;
use SURFCAMP\Surfa11y\Domain\Repository\IssueRepository;
use SURFCAMP\Surfa11y\Domain\Repository\ScanRepository;
use TYPO3\CMS\Dashboard\Widgets\ChartDataProviderInterface;
final readonly class PieChartDataProvider implements ChartDataProviderInterface
{
    public function __construct(
        private readonly IssueRepository $issueRepository,
        private readonly ScanRepository $scanRepository
    )
    {}

    public function getChartData(): array
    {
        return [
            'issues' => $this->issueRepository->findAll()->toArray(),
            'scans' => $this->scanRepository->findLatestPerPage(),
        ];
    }
}
