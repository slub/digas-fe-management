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

use In2code\Femanager\Domain\Validator\CaptchaValidator;
use In2code\Femanager\Domain\Validator\PasswordValidator;
use In2code\Femanager\Domain\Validator\ServersideValidator;
use In2code\Femanager\Utility\ConfigurationUtility;
use In2code\Femanager\Utility\FrontendUtility;
use In2code\Femanager\Utility\LocalizationUtility;
use Slub\DigasFeManagement\Domain\Model\User;
use Slub\DigasFeManagement\Xclass\Extbase\Mvc\Controller\Argument;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Extbase\Annotation\Validate;
use Psr\Http\Message\ResponseInterface;

/**
 * Class InvitationController
 */
class InvitationController extends \In2code\Femanager\Controller\InvitationController
{
    /**
     * @return void
     */
    public function initializeCreateAction(): void
    {
        if ($this->arguments->hasArgument('user')) {
            // Workaround to avoid php7 warnings of wrong type hint.
            /** @var Argument $user */
            $user = $this->arguments['user'];
            $user->setDataType(User::class);
        }
    }

    /**
     * action create
     *
     * @param User|\In2code\Femanager\Domain\Model\User $user
     */
    #[Validate(['validator' => ServersideValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => PasswordValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => CaptchaValidator::class, 'param' => 'captcha'])]
    public function createAction(\In2code\Femanager\Domain\Model\User $user, ?string $captcha = null): ResponseInterface
    {
        return parent::createAction($user, $captcha);
    }

    /**
     * Reapply the usergroup from TypoScript forceValues, which the femanager 7.5.5
     * sanitizer drops for new records.
     *
     * @param \In2code\Femanager\Domain\Model\User $user
     *
     * @return ResponseInterface
     */
    public function createAllConfirmed(\In2code\Femanager\Domain\Model\User $user): ResponseInterface
    {
        $user = FrontendUtility::forceValues(
            $user,
            ConfigurationUtility::getValue(
                'invitation./forceValues./beforeAnyConfirmation.',
                $this->config
            )
        );
        return parent::createAllConfirmed($user);
    }

    /**
     * Set the data type to the digas subclass, otherwise the parent's preloaded
     * user is not found and the still disabled record cannot be resolved.
     *
     * @return void
     */
    public function initializeUpdateAction(): void
    {
        if ($this->arguments->hasArgument('user')) {
            // Workaround to avoid php7 warnings of wrong type hint.
            /** @var Argument $user */
            $user = $this->arguments['user'];
            $user->setDataType(User::class);
        }
    }

    /**
     * action update
     * Set setTxFemanagerConfirmedbyuser=true. The user sets the password here, so
     * fe_change_pwd must not ask again and the AfterPasswordChange mail must not be sent.
     *
     * @param \In2code\Femanager\Domain\Model\User $user
     * @param string $hash
     *
     * @return ResponseInterface
     */
    #[Validate(['validator' => ServersideValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => PasswordValidator::class, 'param' => 'user'])]
    public function updateAction(\In2code\Femanager\Domain\Model\User $user, string $hash = ''): ResponseInterface
    {
        // A missing hash would reach validHash(string $hash) as null and raise a TypeError.
        if (empty($hash)) {
            return $this->redirect('status');
        }
        // femanager checks this only in editAction. Without it, the never-expiring link
        // would overwrite the password of an already active account and log it in.
        if (!$user->isDisable()) {
            $this->addFlashMessage(
                LocalizationUtility::translate('userAlreadyConfirmed'),
                '',
                ContextualFeedbackSeverity::ERROR
            );
            return $this->redirect('status');
        }
        $user->setTxFemanagerConfirmedbyuser(true);
        // @phpstan-ignore-next-line
        $user->setMustChangePassword(false);
        // @phpstan-ignore-next-line
        $user->setPwChangedOnConfirmation(true);
        return parent::updateAction($user, $hash);
    }
}
