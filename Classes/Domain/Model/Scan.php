<?php
declare(strict_types=1);

namespace SURFCAMP\Surfa11y\Domain\Model;

use DateTime;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Scan
 */
class Scan extends AbstractEntity
{
    protected int $page = 0;

    protected DateTime $date;

    protected int $passes = 0;

    protected int $violations = 0;

    protected int $incomplete = 0;

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function setDate(DateTime $date): void
    {
        $this->date = $date;
    }

    public function getPasses(): int
    {
        return $this->passes;
    }

    public function setPasses(int $passes): void
    {
        $this->passes = $passes;
    }

    public function getViolations(): int
    {
        return $this->violations;
    }

    public function setViolations(int $violations): void
    {
        $this->violations = $violations;
    }

    public function getIncomplete(): int
    {
        return $this->incomplete;
    }

    public function setIncomplete(int $incomplete): void
    {
        $this->incomplete = $incomplete;
    }
}
