<?php

namespace Slub\DigasFeManagement\Controller;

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

use Slub\DigasFeManagement\Domain\Model\User;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Annotation\Validate;

/**
 * Class EditController
 */
class EditController extends \In2code\Femanager\Controller\EditController
{
    /**
     * @return void
     */
    public function initializeUpdateAction(): void
    {
        if ($this->arguments->hasArgument('user')) {
            // Workaround to avoid php7 warnings of wrong type hint.
            /** @var \Slub\DigasFeManagement\Xclass\Extbase\Mvc\Controller\Argument $user */
            $user = $this->arguments['user'];
            $user->setDataType(User::class);
        }
    }

    /**
     * action update
     *
     * @param User|\In2code\Femanager\Domain\Model\User $user
     */
    #[Validate(['validator' => \In2code\Femanager\Domain\Validator\ServersideValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => \In2code\Femanager\Domain\Validator\PasswordValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => \In2code\Femanager\Domain\Validator\CaptchaValidator::class, 'param' => 'captcha'])]
    public function updateAction(\In2code\Femanager\Domain\Model\User $user, ?string $captcha = null): ResponseInterface
    {
        return parent::updateAction($user, $captcha);
    }

    /**
     * action disable
     *
     * @return ResponseInterface
     */
    public function disableAction(): ResponseInterface
    {
        $this->view->assign('user', $this->user);
        return $this->htmlResponse();
    }
}
