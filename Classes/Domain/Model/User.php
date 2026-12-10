<?php

namespace Slub\DigasFeManagement\Domain\Model;

use TYPO3\CMS\Extbase\Annotation\ORM\Cascade;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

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
 * Class User
 *
 * @package Slub\DigasFeManagement\Domain\Model
 */
class User extends \In2code\Femanager\Domain\Model\User
{
    /**
     * companyType
     *
     * @var string
     */
    protected string $companyType;

    /**
     * @var int
     */
    protected int $deleted;

    /**
     * @var \DateTime|null
     */
    protected ?\DateTime $inactivemessageTstamp;

    /**
     * Locale setting (sys_language_uid)
     *
     * @var int
     */
    protected int $locale;

    /**
     * pwChangedOnConfirmation
     *
     * @var bool
     */
    protected bool $pwChangedOnConfirmation;

    /**
     * mustChangePassword
     *
     * @var bool
     */
    protected bool $mustChangePassword;

    /**
     * hidden
     *
     * @var bool
     */
    protected bool $hidden;

    /**
     * oldAccount
     *
     * @var int
     */
    protected int $oldAccount;

    /**
     * tempUserOrderingParty
     *
     * @var string
     */
    protected string $tempUserOrderingParty;

    /**
     * tempUserAreaLocation
     *
     * @var string
     */
    protected string $tempUserAreaLocation;

    /**
     * tempUserPurpose
     *
     * @var string
     */
    protected string $tempUserPurpose;

    /**
     * district
     *
     * @var string
     */
    protected string $district;

    /**
     * Returns the companyType
     *
     * @return string $companyType
     */
    public function getCompanyType(): string
    {
        return $this->companyType;
    }

    /**
     * Sets the companyType
     *
     * @param string $companyType
     *
     * @return void
     */
    public function setCompanyType(string $companyType): void
    {
        $this->companyType = $companyType;
    }

    /**
     * Get the inactivemessageTstamp
     *
     * @return \DateTime|null
     */
    public function getInactivemessageTstamp(): ?\DateTime
    {
        return $this->inactivemessageTstamp;
    }

    /**
     * Sets the inactivemessageTstamp
     *
     * @param \DateTime|null $inactivemessageTstamp
     * @return void
     */
    public function setInactivemessageTstamp(?\DateTime $inactivemessageTstamp): void
    {
        $this->inactivemessageTstamp = $inactivemessageTstamp;
    }

    /**
     * Returns the locale
     *
     * @return int $locale
     */
    public function getLocale(): int
    {
        return $this->locale;
    }

    /**
     * Sets the locale
     *
     * @param int $locale
     *
     * @return void
     */
    public function setLocale(int $locale): void
    {
        $this->locale = $locale;
    }

    /**
     * Returns the mustChangePassword
     *
     * @return bool $mustChangePassword
     */
    public function getMustChangePassword(): bool
    {
        return $this->mustChangePassword;
    }

    /**
     * Sets the mustChangePassword
     *
     * @param bool $mustChangePassword
     *
     * @return void
     */
    public function setMustChangePassword(bool $mustChangePassword): void
    {
        $this->mustChangePassword = $mustChangePassword;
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
     * Sets the companyType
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
     * Sets the deleted
     *
     * @return int
     */
    public function getDeleted(): int
    {
        return $this->deleted;
    }

    /**
     * Sets the deleted flag
     *
     * @param int $deleted
     *
     * @return void
     */
    public function setDeleted(int $deleted): void
    {
        $this->deleted = $deleted;
    }

    /**
     * Sets the isOnline
     *
     * @param bool $isOnline
     *
     * @return void
     */
    public function setIsOnline(bool $isOnline): void
    {
        $this->isOnline = $isOnline;
    }

    /**
     * Returns the oldAccount
     *
     * @return int $oldAccount
     */
    public function getOldAccount(): int
    {
        return $this->oldAccount;
    }

    /**
     * Sets the oldAccount
     *
     * @param int $oldAccount
     * @return void
     */
    public function setOldAccount(int $oldAccount): void
    {
        $this->oldAccount = $oldAccount;
    }

    /**
     * savedSearches
     *
     * @var ObjectStorage<Search>
     */
    #[Cascade(['value' => 'remove'])]
    protected $savedSearches;


    /**
     * kitodoDocumentAccess
     *
     * @var ObjectStorage<Access>
     */
    #[Cascade(['value' => 'remove'])]
    protected $kitodoDocumentAccess;

    /**
     * __construct
     */
    public function __construct()
    {
        parent::__construct();

        //Do not remove the next line: It would break the functionality
        $this->initStorageObjects();
    }

    /**
     * Initializes all ObjectStorage properties
     * Do not modify this method!
     * It will be rewritten on each save in the extension builder
     * You may modify the constructor of this class instead
     *
     * @return void
     */
    protected function initStorageObjects()
    {
        $this->savedSearches = new ObjectStorage();
        $this->kitodoDocumentAccess = new ObjectStorage();
    }

    /**
     * Adds a savedSearch
     *
     * @param Search $savedSearch
     * @return void
     */
    public function addSavedSearch(Search $savedSearch)
    {
        $this->savedSearches->attach($savedSearch);
    }

    /**
     * Removes a savedSearch
     *
     * @param Search $savedSearchToRemove The savedSearch to be removed
     * @return void
     */
    public function removeSavedSearch(Search $savedSearchToRemove)
    {
        $this->savedSearches->detach($savedSearchToRemove);
    }

    /**
     * Returns the savedSearches
     *
     * @return ObjectStorage<Search> $savedSearches
     */
    public function getSavedSearches()
    {
        return $this->savedSearches;
    }

    /**
     * Sets the savedSearches
     *
     * @param ObjectStorage<Search> $savedSearches
     * @return void
     */
    public function setSavedSearches(ObjectStorage $savedSearches)
    {
        $this->savedSearches = $savedSearches;
    }

    /**
     * Returns the firstName and the lastName
     *
     * @return string
     */
    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    /**
     * Sets the pwChangedOnConfirmation
     *
     * @param bool $pwChangedOnConfirmation
     *
     * @return void
     */
    public function setPwChangedOnConfirmation(bool $pwChangedOnConfirmation): void
    {
        $this->pwChangedOnConfirmation = $pwChangedOnConfirmation;
    }

    /**
     * Returns the pwChangedOnConfirmation
     *
     * @return bool $pwChangedOnConfirmation
     */
    public function getPwChangedOnConfirmation(): bool
    {
        return $this->pwChangedOnConfirmation;
    }

    /**
     * Returns the tempUserOrderingParty
     *
     * @return string $tempUserOrderingParty
     */
    public function getTempUserOrderingParty(): string
    {
        return $this->tempUserOrderingParty;
    }

    /**
     * Sets the tempUserOrderingParty
     *
     * @param string $tempUserOrderingParty
     *
     * @return void
     */
    public function setTempUserOrderingParty(string $tempUserOrderingParty): void
    {
        $this->tempUserOrderingParty = $tempUserOrderingParty;
    }

    /**
     * Returns the tempUserAreaLocation
     *
     * @return string $tempUserAreaLocation
     */
    public function getTempUserAreaLocation(): string
    {
        return $this->tempUserAreaLocation;
    }

    /**
     * Sets the tempUserAreaLocation
     *
     * @param string $tempUserAreaLocation
     *
     * @return void
     */
    public function setTempUserAreaLocation(string $tempUserAreaLocation): void
    {
        $this->tempUserAreaLocation = $tempUserAreaLocation;
    }

    /**
     * Returns the tempUserPurpose
     *
     * @return string $tempUserPurpose
     */
    public function getTempUserPurpose(): string
    {
        return $this->tempUserPurpose;
    }

    /**
     * Sets the tempUserPurpose
     *
     * @param string $tempUserPurpose
     *
     * @return void
     */
    public function setTempUserPurpose(string $tempUserPurpose): void
    {
        $this->tempUserPurpose = $tempUserPurpose;
    }

    /**
     * Adds a kitodoDocumentAccess
     *
     * @param Access $kitodoDocumentAccess
     *
     * @return void
     */
    public function addKitodoDocumentAccess(Access $kitodoDocumentAccess): void
    {
        $this->kitodoDocumentAccess->attach($kitodoDocumentAccess);
    }

    /**
     * Removes a kitodoDocumentAccess
     *
     * @param Access $kitodoDocumentAccessSearchToRemove The savedSearch to be removed
     *
     * @return void
     */
    public function removeKitodoDocumentAccess(Access $kitodoDocumentAccessSearchToRemove): void
    {
        $this->kitodoDocumentAccess->detach($kitodoDocumentAccessSearchToRemove);
    }

    /**
     * Returns the kitodoDocumentAccess
     *
     * @return ObjectStorage<Access> $kitodoDocumentAccess
     */
    public function getKitodoDocumentAccess()
    {
        return $this->kitodoDocumentAccess;
    }

    /**
     * Sets the kitodoDocumentAccess
     *
     * @param ObjectStorage<Access> $kitodoDocumentAccess
     * @return void
     */
    public function setKitodoDocumentAccess(ObjectStorage $kitodoDocumentAccess)
    {
        $this->kitodoDocumentAccess = $kitodoDocumentAccess;
    }

    /**
     * Returns the district
     *
     * @return string $district
     */
    public function getDistrict(): string
    {
        return $this->district;
    }

    /**
     * Sets the district
     *
     * @param string $district
     *
     * @return void
     */
    public function setDistrict(string $district): void
    {
        $this->district = $district;
    }
}
