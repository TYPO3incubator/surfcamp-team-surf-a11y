<?php

declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Widgets\Provider;

use SURFCAMP\Surfa11y\Domain\Model\Issue;
use SURFCAMP\Surfa11y\Domain\Model\Node;
use SURFCAMP\Surfa11y\Domain\Model\Tag;
use SURFCAMP\Surfa11y\Domain\Repository\IssueRepository;
use TYPO3\CMS\Dashboard\Widgets\ListDataProviderInterface;

final class IssueDataProvider implements ListDataProviderInterface
{
    public function __construct(
        private readonly IssueRepository $issueRepository,
    ) {}

    public function getItems(): array
    {
        $byPage = [];

        foreach ($this->issueRepository->findAll() as $issue) {
            /** @var Issue $issue */
            $byPage[$issue->getPage()][] = $issue;
        }

        $results = [];
        foreach ($byPage as $violations) {
            $results[] = [
                'violations' => $violations,
                'incomplete' => [],
            ];
        }

        return $results;
    }
}
