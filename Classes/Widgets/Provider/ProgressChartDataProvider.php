<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Widgets\Provider;

use SURFCAMP\Surfa11y\Domain\Model\Scan;
use SURFCAMP\Surfa11y\Domain\Repository\ScanRepository;
use TYPO3\CMS\Dashboard\Widgets\ChartDataProviderInterface;

final readonly class ProgressChartDataProvider implements ChartDataProviderInterface
{
    public function __construct(
        private readonly ScanRepository $scanRepository
    )
    {}

    public function getChartData(): array
    {
        $labels = [];
        $scores = [];

        /** @var Scan[] $scans */
        $scans = $this->scanRepository->findLatest(1000);
        foreach(array_reverse($scans) as $scan) {
            $scores[$scan->getPage()][] = $scan->getPasses() / ($scan->getPasses() + $scan->getIncomplete() + $scan->getViolations()) * 100;
            $labels[$scan->getPage()][] = $scan->getDate()->format('H:i');
        }

        return [
            'labels' => $labels,
            'scores' => $scores,
        ];
    }
}
