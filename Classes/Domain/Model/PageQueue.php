<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * PageQueue
 */
class PageQueue extends AbstractEntity
{
    /**
     * page
     *
     * @var integer
     */
    protected $page = 0;

    /**
     * url
     *
     * @var string
     */
    protected $url = '';

    /**
     * Get page
     *
     * @return integer
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * Set page
     *
     * @param integer $page
     * @return void
     */
    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    /**
     * Get url
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * Set url
     *
     * @param string $url
     * @return void
     */
    public function setUrl(string $url): void
    {
        $this->url = $url;
    }
}
