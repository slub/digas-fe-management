<?php

namespace Slub\DigasFeManagement\Domain\Model;

use Slub\SlubWebDigas\Domain\Model\KitodoDocument;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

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

/**
 * Class Access
 */
class Access extends AbstractEntity
{
    /**
     * dlfDocument
     *
     * @var KitodoDocument|null
     */
    protected ?KitodoDocument $dlfDocument;

    /**
     * recordId
     *
     * @var string
     */
    protected string $recordId;

    /**
     * feUser
     *
     * @var int
     */
    protected int $feUser;

    /**
     * hidden
     *
     * @var bool
     */
    protected bool $hidden;

    /**
     * startTime
     *
     * @var int
     */
    protected int $startTime;

    /**
     * endTime
     *
     * @var int
     */
    protected int $endTime;

    /**
     * startTimeString
     *
     * @var string
     */
    protected string $startTimeString;

    /**
     * endTimeString
     *
     * @var string
     */
    protected string $endTimeString;

    /**
     * @var int Timestamp of email notification to user for granted access
     */
    protected int $accessGrantedNotification;

    /**
     * @var int Timestamp of email notification to user for expiration notice
     */
    protected int $expireNotification;

    /**
     * rejected
     *
     * @var bool
     */
    protected bool $rejected;

    /**
     * rejectedReason
     *
     * @var string
     */
    protected string $rejectedReason;

    /**
     * informUser
     *
     * @var bool
     */
    protected bool $informUser;

    /**
     * Returns the dlfDocument
     *
     * @return KitodoDocument|null $dlfDocument
     */
    public function getDlfDocument(): ?KitodoDocument
    {
        return $this->dlfDocument;
    }

    /**
     * Sets the dlfDocument
     *
     * @param KitodoDocument $dlfDocument
     *
     * @return void
     */
    public function setDlfDocument(KitodoDocument $dlfDocument): void
    {
        $this->dlfDocument = $dlfDocument;
    }

    /**
     * Returns the recordId
     *
     * @return string $recordId
     */
    public function getRecordId(): string
    {
        return $this->recordId;
    }

    /**
     * Sets the recordId
     *
     * @param string $recordId
     *
     * @return void
     */
    public function setRecordId(string $recordId): void
    {
        $this->recordId = $recordId;
    }

    /**
     * Returns the feUser
     *
     * @return int $feUser
     */
    public function getFeUser(): int
    {
        return $this->feUser;
    }

    /**
     * Sets the feUser
     *
     * @param int $feUser
     *
     * @return void
     */
    public function setFeUser(int $feUser): void
    {
        $this->feUser = $feUser;
    }

    /**
     * Returns the hidden
     *
     * @return bool $hidden
     */
    public function getHidden(): bool
    {
        return $this->hidden;
    }

    /**
     * Sets hidden
     *
     * @param bool $hidden
     *
     * @return void
     */
    public function setHidden(bool $hidden): void
    {
        $this->hidden = $hidden;
    }

    /**
     * Returns the start time
     *
     * @return int $startTime
     */
    public function getStartTime(): int
    {
        return $this->startTime;
    }

    /**
     * Sets the start time
     *
     * @param int $startTime
     *
     * @return void
     */
    public function setStartTime(int $startTime): void
    {
        $this->startTime = $startTime;
    }

    /**
     * Returns the end time
     *
     * @return int $endTime
     */
    public function getEndTime(): int
    {
        return $this->endTime;
    }

    /**
     * Sets the end time
     *
     * @param int $endTime
     *
     * @return void
     */
    public function setEndTime(int $endTime): void
    {
        $this->endTime = $endTime;
    }

    /**
     * Returns the start time as string
     *
     * @return string $startTimeString
     */
    public function getStartTimeString(): string
    {
        return $this->startTimeString;
    }

    /**
     * Sets the start time as string
     *
     * @param string $startTimeString
     *
     * @return void
     */
    public function setStartTimeString(string $startTimeString): void
    {
        $this->startTime = strtotime($startTimeString);
        $this->startTimeString = $startTimeString;
    }

    /**
     * Returns the end time as string
     *
     * @return string $endTimeString
     */
    public function getEndTimeString(): string
    {
        return $this->endTimeString;
    }

    /**
     * Sets the end time as string
     *
     * @param string $endTimeString
     *
     * @return void
     */
    public function setEndTimeString(string $endTimeString): void
    {
        $this->endTime = strtotime($endTimeString);
        $this->endTimeString = $endTimeString;
    }

    /**
     * Returns the accessGrantedNotification
     *
     * @return int $access_granted_notification
     */
    public function getAccessGrantedNotification(): int
    {
        return $this->accessGrantedNotification;
    }

    /**
     * Sets the accessGrantedNotification
     *
     * @param int $accessGrantedNotification
     *
     * @return void
     */
    public function setAccessGrantedNotification(int $accessGrantedNotification): void
    {
        $this->accessGrantedNotification = $accessGrantedNotification;
    }

    /**
     * Returns the expireNotification
     *
     * @return int $access_granted_notification
     */
    public function getExpireNotification(): int
    {
        return $this->expireNotification;
    }

    /**
     * Sets the expireNotification
     *
     * @param int $expireNotification
     *
     * @return void
     */
    public function setExpireNotification(int $expireNotification): void
    {
        $this->expireNotification = $expireNotification;
    }

    /**
     * Returns the rejected
     *
     * @return bool $rejected
     */
    public function getRejected(): bool
    {
        return $this->rejected;
    }

    /**
     * Sets the rejected
     *
     * @param bool $rejected
     *
     * @return void
     */
    public function setRejected(bool $rejected): void
    {
        $this->rejected = $rejected;
    }

    /**
     * Returns the rejectedReason
     *
     * @return string $rejectedReason
     */
    public function getRejectedReason(): string
    {
        return $this->rejectedReason;
    }

    /**
     * Sets the rejectedReason
     *
     * @param string $rejectedReason
     *
     * @return void
     */
    public function setRejectedReason(string $rejectedReason): void
    {
        $this->rejectedReason = $rejectedReason;
    }

    /**
     * Returns the informUser
     *
     * @return bool $informUser
     */
    public function getInformUser(): bool
    {
        return $this->informUser;
    }

    /**
     * Sets the informUser
     *
     * @param bool $informUser
     *
     * @return void
     */
    public function setInformUser(bool $informUser): void
    {
        $this->informUser = $informUser;
    }
}
