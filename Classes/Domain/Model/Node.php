<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * Node
 */
class Node extends AbstractEntity
{
    protected int $page = 0;
    protected string $impact = '';
    protected string $html = '';
    protected string $target = '';
    /** @var ObjectStorage<Issue> */
    protected ObjectStorage $issues;

    public function __construct()
    {
        $this->initializeObject();
    }

    public function initializeObject(): void
    {
        $this->issues = new ObjectStorage();
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    public function getImpact(): string
    {
        return $this->impact;
    }

    public function setImpact(string $impact): void
    {
        $this->impact = $impact;
    }

    public function getHtml(): string
    {
        return $this->html;
    }

    public function setHtml(string $html): void
    {
        $this->html = $html;
    }

    public function getTarget(): string
    {
        return $this->target;
    }

    public function setTarget(string $target): void
    {
        $this->target = $target;
    }

    /**
     * @return ObjectStorage<Issue>
     */
    public function getIssues(): ObjectStorage
    {
        return $this->issues;
    }

    /**
     * @param ObjectStorage<Issue> $issues
     */
    public function setIssues(ObjectStorage $issues): void
    {
        $this->issues = $issues;
    }

    public function addIssue(Issue $issue): void
    {
        $this->issues->attach($issue);
    }

    public function removeIssue(Issue $issue): void
    {
        $this->issues->detach($issue);
    }
}
