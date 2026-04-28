<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * Issue
 */
class Issue extends AbstractEntity
{
    protected int $page = 0;
    protected string $id = '';
    protected ?string $impact = '';
    /** @var ObjectStorage<Tag> */
    protected ObjectStorage $tags;
    protected string $description = '';
    protected string $help = '';
    protected string $helpUrl = '';
    /** @var ObjectStorage<Node> */
    protected ObjectStorage $nodes;

    public function __construct()
    {
        $this->initializeObject();
    }

    public function initializeObject(): void
    {
        $this->tags = new ObjectStorage();
        $this->nodes = new ObjectStorage();
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getImpact(): ?string
    {
        return $this->impact;
    }

    public function setImpact(?string $impact): void
    {
        $this->impact = $impact;
    }

    /**
     * @return ObjectStorage<Tag>
     */
    public function getTags(): ObjectStorage
    {
        return $this->tags;
    }

    /**
     * @param ObjectStorage<Tag> $tags
     */
    public function setTags(ObjectStorage $tags): void
    {
        $this->tags = $tags;
    }

    public function addTag(Tag $tag): void
    {
        $this->tags->attach($tag);
    }

    public function removeTag(Tag $tag): void
    {
        $this->tags->detach($tag);
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getHelp(): string
    {
        return $this->help;
    }

    public function setHelp(string $help): void
    {
        $this->help = $help;
    }

    public function getHelpUrl(): string
    {
        return $this->helpUrl;
    }

    public function setHelpUrl(string $helpUrl): void
    {
        $this->helpUrl = $helpUrl;
    }

    /**
     * @return ObjectStorage<Node>
     */
    public function getNodes(): ObjectStorage
    {
        return $this->nodes;
    }

    /**
     * @param ObjectStorage<Node> $nodes
     */
    public function setNodes(ObjectStorage $nodes): void
    {
        $this->nodes = $nodes;
    }

    public function addNode(Node $node): void
    {
        $this->nodes->attach($node);
    }

    public function removeNode(Node $node): void
    {
        $this->nodes->detach($node);
    }
}
