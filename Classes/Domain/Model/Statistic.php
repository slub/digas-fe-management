<?php

namespace Slub\DigasFeManagement\Domain\Model;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2020 SLUB Dresden <typo3@slub-dresden.de>
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use Slub\SlubWebDigas\Domain\Model\KitodoDocument;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

/**
 * Class Statistic
 * @package Slub\DigasFeManagement\Domain\Model
 */
class Statistic extends AbstractEntity
{
    /**
     * @var \DateTime
     */
    protected $tstamp;

    /**
     * document
     *
     * @var KitodoDocument
     */
    protected KitodoDocument $document;

    /**
     * @var User
     */
    protected User $feUser;

    /**
     * @var int
     */
    protected int $downloadPages;

    /**
     * @var int
     */
    protected int $downloadWork;

    /**
     * @var int
     */
    protected int $workViews;

    /**
     * @return \DateTime
     */
    public function getTstamp(): \DateTime
    {
        return $this->tstamp;
    }

    /**
     * @param \DateTime $tstamp
     *
     * @return void
     */
    public function setTstamp(\DateTime $tstamp): void
    {
        $this->tstamp = $tstamp;
    }

    /**
     * Returns the document
     *
     * @return KitodoDocument $document
     */
    public function getDocument(): KitodoDocument
    {
        return $this->document;
    }

    /**
     * Sets the document
     *
     * @param KitodoDocument $document
     *
     * @return void
     */
    public function setDocument(KitodoDocument $document): void
    {
        $this->document = $document;
    }

    /**
     * @return User $feUser
     */
    public function getFeUser(): User
    {
        return $this->feUser;
    }

    /**
     *
     * @param User|\In2code\Femanager\Domain\Model\User $feUser
     *
     * @return void
     */
    public function setFeUser($feUser): void
    {
        // @phpstan-ignore-next-line
        $this->feUser = $feUser;
    }

    /**
     * @return int
     */
    public function getDownloadPages(): int
    {
        return $this->downloadPages;
    }

    /**
     * @param int $downloadPages
     *
     * @return void
     */
    public function setDownloadPages(int $downloadPages): void
    {
        $this->downloadPages = $downloadPages;
    }

    /**
     * @return void
     */
    public function incDownloadPages(): void
    {
        $this->downloadPages++;
    }

    /**
     * @return int
     */
    public function getDownloadWork(): int
    {
        return $this->downloadWork;
    }

    /**
     * @param int $downloadWork
     *
     * @return void
     */
    public function setDownloadWork(int $downloadWork): void
    {
        $this->downloadWork = $downloadWork;
    }

    /**
     * @return int
     */
    public function getWorkViews(): int
    {
        return $this->workViews;
    }

    /**
     * @param int $workViews
     *
     * @return void
     */
    public function setWorkViews(int $workViews): void
    {
        $this->workViews = $workViews;
    }

}
