<?php
namespace Slub\DigasFeManagement\Domain\Model;

use Kitodo\Dlf\Domain\Model\Document;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2017 Alexander Bigga <typo3@slub-dresden.de>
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

class KitodoDocument extends Document
{
    /**
     * aDisIdentifier
     *
     * @var string
     */
    protected string $adisIdentifier;

    /**
     * Returns the adisIdentifier
     *
     * @return string $adisIdentifier
     */
    public function getAdisIdentifier(): string
    {
        return $this->adisIdentifier;
    }

    /**
     * Sets the aDIS Identifier
     *
     * @param string $adisIdentifier
     *
     * @return void
     */
    public function setAdisIdentifier(string $adisIdentifier): void
    {
        $this->adisIdentifier = $adisIdentifier;
    }

    /**
     * aDIS Identifier is set
     *
     * @return bool
     */
    public function hasAdisIdentifier(): bool
    {
        return !empty($this->adisIdentifier);
    }
}
