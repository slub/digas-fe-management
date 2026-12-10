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
use In2code\Femanager\Utility\LocalizationUtility;
use Psr\Http\Message\ResponseInterface;
use Slub\DigasFeManagement\Domain\Model\User;
use Slub\DigasFeManagement\Utility\RequestUtility;
use Slub\DigasFeManagement\Xclass\Extbase\Mvc\Controller\Argument;
use TYPO3\CMS\Extbase\Annotation\Validate;

/**
 * Class NewController
 */
class NewController extends \In2code\Femanager\Controller\NewController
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
     * Render registration form
     *
     * @return ResponseInterface
     */
    public function newAction(): ResponseInterface
    {
        //get kitodo ID if set
        $kitodoParams = RequestUtility::getQueryParameter('tx_dlf');
        $this->view->assign('kitodoParams', $kitodoParams);

        $this->view->assign('currentUser', $this->user);
        return parent::newAction();
    }

    /**
     * action create
     *
     * @param User|\In2code\Femanager\Domain\Model\User $user
     *
     * @return ResponseInterface
     */
    #[Validate(['validator' => ServersideValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => PasswordValidator::class, 'param' => 'user'])]
    #[Validate(['validator' => CaptchaValidator::class, 'param' => 'captcha'])]
    public function createAction(\In2code\Femanager\Domain\Model\User $user, ?string $captcha = null): ResponseInterface
    {

        // change e-mail
        if ($this->settings['new']['changeEmail']) {

            //get new e-mail-address
            $newEmailAddress = $user->getEmail();

            //clone user record
            $properties = $this->user->_getProperties();
            unset($properties['uid']);
            foreach ($properties as $key => $value) {
                $user->_setProperty($key, $value);
            }

            //set properties
            $user->setEmail($newEmailAddress);
            $user->setUsername($newEmailAddress);
            $user->setUsergroup($this->user->getUsergroup());
            // @phpstan-ignore-next-line
            $user->setOldAccount($this->user->getUid());
            $user->setTxFemanagerConfirmedbyuser(false);
        }

        return parent::createAction($user, $captcha);
    }

    /**
     * Send email to user for confirmation
     *
     * @param User|\In2code\Femanager\Domain\Model\User $user
     *
     * @return ResponseInterface
     */
    protected function createUserConfirmationRequest(\In2code\Femanager\Domain\Model\User $user): ResponseInterface
    {
        $this->sendCreateUserConfirmationMail($user);
        $this->addFlashMessage(LocalizationUtility::translate($this->settings['new']['changeEmail'] ? 'emailChangedRequestWaitingForUserConfirm' : 'createRequestWaitingForUserConfirm', 'DigasFeManagement'));
        return $this->redirectByAction('new', 'requestRedirect');
    }
}
