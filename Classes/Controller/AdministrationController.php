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

use In2code\Femanager\Controller\AbstractController;
use In2code\Femanager\Domain\Model\UserGroup;
use In2code\Femanager\Utility\LocalizationUtility;
use In2code\Femanager\Utility\LogUtility;
use In2code\Femanager\Utility\ObjectUtility;
use Psr\Http\Message\ResponseInterface;
use Slub\DigasFeManagement\Domain\Validator\ServersideValidator;
use Slub\DigasFeManagement\Event\BeforeUserStatusChangeEvent;
use Slub\DigasFeManagement\Domain\Model\Log;
use Slub\DigasFeManagement\Domain\Model\User;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Http\ForwardResponse;

use TYPO3\CMS\Extbase\Utility\LocalizationUtility as ExtbaseLocalizationUtility;
use TYPO3\CMS\Extbase\Annotation\Validate;

/**
 * Class AdministrationController
 */
class AdministrationController extends AbstractController
{
    public function initializeAction(): void
    {
        parent::initializeAction();

        // remove "disable" column to show hidden records
        unset($GLOBALS['TCA']['fe_users']['ctrl']['enablecolumns']['disabled']);
    }

    /**
     * List existing fe_users
     *
     * @param array $filter
     *
     * @return ResponseInterface
     */
    public function listAction(array $filter = []): ResponseInterface
    {
        if (($this->settings['view'] ?? '') === 'createUser') {
            return (new ForwardResponse('new'))
                ->withControllerName('Invitation');
        }

        $arguments = $this->request->getArguments();

        $this->view->assignMultiple(
            [
                'users' => $this->userRepository->findByUsergroups(
                    $this->settings['list']['usergroup'],
                    $this->settings,
                    $filter
                ),
                'filter' => isset($arguments['accessPending']) ? [] : $filter,
                'accessPending' => isset($arguments['accessPending'])
            ]
        );

        $typo3Version = (new Typo3Version())->getMajorVersion();
        if ($typo3Version >= 13) {
            $this->addDefaultViewVariables();
        } else {
            $this->assignForAll();
        }

        return $this->htmlResponse();
    }

    /**
     * Show detailed information about a fe_user
     *
     * @param User $user
     *
     * @return ResponseInterface
     */
    public function showAction(User $user): ResponseInterface
    {
        if (!empty($user->getUid())) {
            $this->view->assign('user', $this->userRepository->findByUid($user->getUid()));
            $typo3Version = (new Typo3Version())->getMajorVersion();
            if ($typo3Version >= 13) {
                $this->addDefaultViewVariables();
            } else {
                $this->assignForAll();
            }
        }

        return $this->htmlResponse();
    }

    /**
     * Edit specific fe_user
     *
     * @param User $user
     *
     * @return ResponseInterface
     */
    public function editUserAction(User $user): ResponseInterface
    {
        if (!empty($user->getUid())) {
            $token = GeneralUtility::hmac((string)$user->getUid(), (string)$user->getCrdate()->getTimestamp());

            /** @var UserGroup[] $feUserGroup */
            $feUserGroup = $user->getUsergroup()->toArray();
            if (!empty($feUserGroup[0])) {
                $feUserGroup = $feUserGroup[0]->getUid();
            }

            $this->view->assignMultiple([
                'user' => $user,
                'token' => $token,
                'currentFeUserGroup' => $feUserGroup ?: null,
                'allUserGroups' => $this->userGroupRepository->findAllForFrontendSelection('')
            ]);
            $typo3Version = (new Typo3Version())->getMajorVersion();
            if ($typo3Version >= 13) {
                $this->addDefaultViewVariables();
            } else {
                $this->assignForAll();
            }
        }

        return $this->htmlResponse();
    }

    /**
     * Update specific fe_user
     *
     * @param User $user
     *
     * @return ResponseInterface
     */
    #[Validate(['validator' => ServersideValidator::class, 'param' => 'user'])]
    public function updateUserAction(User $user): ResponseInterface
    {
        // update inactivemessageTstamp for scheduler tasks (RemindUnusedAccountsCommand)
        if ($user->isDisable() === true) {
            $user->setInactivemessageTstamp(new \DateTime());
        } else {
            $user->setInactivemessageTstamp(null);
        }
        $this->updateAllConfirmed($user);
        return $this->redirect('editUser', null, null, ['user' => $user]);
    }

    /**
     * Deactivate fe_user
     *
     * @param User $user
     * @param bool $setActiveState
     *
     * @return ResponseInterface
     */
    public function deactivateUserAction(User $user, bool $setActiveState = false): ResponseInterface
    {
        if (!empty($user->getUid())) {
            $this->eventDispatcher->dispatch(new BeforeUserStatusChangeEvent($user, $this, (bool)$setActiveState));
            $logUtility = GeneralUtility::makeInstance(LogUtility::class);
            $logUtility->log(Log::STATUS_ADMINISTRATION_PROFILE_DEACTIVATE, $user);
            if ($setActiveState) {
                $flashMessageText = ExtbaseLocalizationUtility::translate(
                    'tx_femanager_domain_model_log.state.' . Log::STATUS_ADMINISTRATION_PROFILE_ACTIVATE,
                    'digas_fe_management',
                    [$user->getEmail()]
                );
            } else {
                $flashMessageText = ExtbaseLocalizationUtility::translate(
                    'tx_femanager_domain_model_log.state.' . Log::STATUS_ADMINISTRATION_PROFILE_DEACTIVATE,
                    'digas_fe_management',
                    [$user->getEmail()]
                );
            }
            $this->addFlashMessage($flashMessageText);

            $user->setDisable(!$setActiveState);
            $user->setInactivemessageTstamp(new \DateTime());
            $this->userRepository->update($user);
            $this->persistenceManager->persistAll();

            return $this->redirect('list');
        }

        return $this->htmlResponse();
    }

    /**
     * Check: If there are no changes, simple redirect back
     *
     * @param User $user
     *
     * @return ResponseInterface|null
     *
     * @see \In2code\Femanager\Controller\EditController::redirectIfDirtyObject()
     */
    protected function redirectIfDirtyObject(User $user): ?ResponseInterface
    {
        if (!ObjectUtility::isDirtyObject($user, $this->request)) {
            $this->addFlashMessage(
                LocalizationUtility::translate('noChanges', 'DigasFeManagement'),
                '',
                ContextualFeedbackSeverity::NOTICE
            );
            return $this->redirect('editUser');
        }

        return null;
    }
}
