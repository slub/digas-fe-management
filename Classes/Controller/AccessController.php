<?php

namespace Slub\DigasFeManagement\Controller;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2022 SLUB Dresden <typo3@slub-dresden.de>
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
use Slub\DigasFeManagement\Domain\Model\Access;
use Slub\DigasFeManagement\Domain\Model\User;
use Slub\DigasFeManagement\Domain\Repository\AccessRepository;
use Slub\DigasFeManagement\Domain\Repository\KitodoDocumentRepository;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Extbase\Http\ForwardResponse;
use TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException;
use TYPO3\CMS\Extbase\Persistence\Exception\UnknownObjectException;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

/**
 * Class AccessController
 */
class AccessController extends AbstractController
{
    /**
     * accessRepository
     *
     * @var AccessRepository
     */
    protected AccessRepository $accessRepository;

    /**
     * @param AccessRepository $accessRepository
     */
    public function injectAccessRepository(AccessRepository $accessRepository)
    {
        $this->accessRepository = $accessRepository;
    }

    /**
     * kitodoDocumentRepository
     *
     * @var KitodoDocumentRepository
     */
    protected KitodoDocumentRepository $kitodoDocumentRepository;

    /**
     * @param KitodoDocumentRepository $kitodoDocumentRepository
     */
    public function injectKitodoDocumentRepository(KitodoDocumentRepository $kitodoDocumentRepository)
    {
        $this->kitodoDocumentRepository = $kitodoDocumentRepository;
    }

    /**
     * @return void
     */
    public function initializeAction(): void
    {
        parent::initializeAction();

        // remove "disabled", "start_time" & "end_time" column to show hidden access
        unset($GLOBALS['TCA']['tx_digasfemanagement_domain_model_access']['ctrl']['enablecolumns']['disabled']);
        unset($GLOBALS['TCA']['tx_digasfemanagement_domain_model_access']['ctrl']['enablecolumns']['start_time']);
        unset($GLOBALS['TCA']['tx_digasfemanagement_domain_model_access']['ctrl']['enablecolumns']['end_time']);
    }

    /**
     * List granted and pending access for documents for single fe_user
     *
     * @param User|null $user
     *
     * @return ResponseInterface
     */
    public function listAction(?User $user = null): ResponseInterface
    {
        $accessGranted = [];
        $accessPending = [];
        $accessExpired = [];
        $accessRejected = [];
        $informUser = 0;

        // if user is not part of the admin user group, he can only see its own requests
        if ($this->isAdminAccessGranted() === false) {
            $user = $this->user;
        } else if($user === null) {
            // special case: an admin user will see its own requests
            $user = $this->user;
        }

        $documents = $this->accessRepository->findRequestsForUser($user->getUid());

        // sort records by access granted / pending
        /** @var Access $document */
        foreach ($documents as $document) {
            // access rejected documents: hidden and rejected are true
            if ($document->getHidden() === true && $document->getRejected() === true) {
                $accessRejected[] = $document;
                // documents about whose rejections the user has not yet been informed
                if (!$document->getAccessGrantedNotification()) {
                    $informUser++;
                }
            } // access pending documents: hidden is true
            elseif ($document->getHidden() === true) {
                $accessPending[] = $document;
            } // access expired documents: endTime is lower than today's date
            elseif ($document->getEndTime() < time()) {
                $accessExpired[] = $document;
            } // access granted documents
            else {
                $accessGranted[] = $document;
                // documents about whose access the user has not yet been informed
                if (!$document->getAccessGrantedNotification()) {
                    $informUser++;
                }
            }
        }

        // get request arguments for error handling
        $arguments = $this->request->getArguments();

        $this->view->assignMultiple([
            'accessGranted' => $accessGranted,
            'accessPending' => $accessPending,
            'accessExpired' => $accessExpired,
            'accessRejected' => $accessRejected,
            'user' => $user,
            'errorItem' => $arguments['error'],
            'informUser' => $informUser,
            'isAdminUser' => $this->isAdminAccessGranted()
        ]);

        if ($informUser) {
            $this->addFlashMessage(
                LocalizationUtility::translate($this->settings['languageFile'] . ':access.user.inform'),
                '',
                ContextualFeedbackSeverity::INFO
            );
        }

        return $this->htmlResponse();
    }

    /**
     * @param User $user
     *
     * @throws IllegalObjectTypeException
     * @throws UnknownObjectException
     * @throws PropagateResponseException
     */
    public function informUserAction(User $user): ResponseInterface
    {
        if ($this->isAdminAccessGranted() === false) {
            $this->throwStatus(403, 'Forbidden');
        }

        /** @var Access $documentAccess */
        foreach ($user->getKitodoDocumentAccess() as $documentAccess) {
            if (!$documentAccess->getInformUser()) {
                $documentAccess->setInformUser(true);
                $this->accessRepository->update($documentAccess);
            }
        }

        $this->addFlashMessage(
            LocalizationUtility::translate($this->settings['languageFile'] . ':access.user.inform.queued')
        );

        //redirect to list view
        return $this->redirect('list', null, null, ['user' => $user]);
    }

    /**
     * @param User $user
     * @param Access|null $access
     *
     * @return ResponseInterface
     *
     * @throws PropagateResponseException
     */
    public function newAction(User $user, ?Access $access = null): ResponseInterface
    {
        if ($this->isAdminAccessGranted() === false) {
            $this->throwStatus(403, 'Forbidden');
        }

        $this->view->assignMultiple([
            'user' => $user,
            'access' => $access
        ]);

        return $this->htmlResponse();
    }

    /**
     * @param User $user
     * @param Access $access
     *
     * @return ResponseInterface
     *
     * @throws IllegalObjectTypeException
     * @throws PropagateResponseException
     */
    public function createAction(User $user, Access $access): ResponseInterface
    {
        if ($this->isAdminAccessGranted() === false) {
            $this->throwStatus(403, 'Forbidden');
        }

        // process and validate form data
        $access = $this->processFormData($user, $access, 'new');
        if ($access instanceof ResponseInterface) {
            return $access;
        }

        // add to database
        $this->accessRepository->add($access);

        // add success message
        $message = LocalizationUtility::translate($this->settings['languageFile'] . ':access.success.granted');
        $this->addFlashMessage(sprintf($message, $access->getRecordId()));

        // redirect to list view
        return $this->redirect('list', null, null, ['user' => $user]);
    }

    /**
     * approve action
     *
     * @param User $user
     * @param Access $access
     *
     * @return ResponseInterface
     *
     * @throws IllegalObjectTypeException
     * @throws UnknownObjectException
     * @throws PropagateResponseException
     */
    public function approveAction(User $user, Access $access): ResponseInterface
    {
        if ($this->isAdminAccessGranted() === false) {
            $this->throwStatus(403, 'Forbidden');
        }

        // process and validate form data
        $access = $this->processFormData($user, $access);
        if ($access instanceof ResponseInterface) {
            return $access;
        }

        // update access to document
        $this->accessRepository->update($access);

        // add success message
        $arguments = $this->request->getArguments();
        $message = LocalizationUtility::translate($this->settings['languageFile'] . ':access.success.' . ($arguments['edit'] ? 'updated' : 'granted'));
        $this->addFlashMessage(sprintf($message, $access->getRecordId()));

        // redirect to list view
        return $this->redirect('list', null, null, ['user' => $user]);
    }


    /**
     * @param User $user
     * @param Access $access
     * @param string $action
     *
     * @return Access|ResponseInterface
     */
    protected function processFormData(User $user, Access $access, string $action = 'list'): Access|ResponseInterface
    {
        // set dlfDocument for new entries
        if (!$access->getDlfDocument() && $access->getRecordId() && $action === 'new') {
            $dlfDocument = $this->kitodoDocumentRepository->findDocumentsByRecordId([$access->getRecordId()]);
            if (!empty($dlfDocument) && isset($dlfDocument[0])) {
                $access->setDlfDocument($dlfDocument[0]);
            }
        }
        // set feUser for new entries
        if (!$access->getFeUser() && $action === 'new') {
            $access->setFeUser($user->getUid());
        }

        // check if validation failed
        if ($this->validateApproval($access, $user, $action) === false) {
            return (new ForwardResponse($action))
                ->withControllerName($this->request->getControllerName())
                ->withArguments(['user' => $user, 'access' => $access, 'error' => $access->getUid()]);
        }

        // set record unhidden - set start_time & end_time
        $access->setStartTimeString('today');
        $access->setHidden(false);

        // (re-)set reject state and reason
        $access->setRejected(false);
        $access->setRejectedReason('');

        return $access;
    }

    /**
     * validation of access properties
     *
     * @param Access $access
     * @param User $user
     * @param string $action
     * @return bool
     */
    public function validateApproval(Access $access, User $user, string $action) : bool
    {
        $validate = true;

        // start_time < end_time
        if ($access->getEndTime() && $access->getEndTime() < strtotime("today + 1day")) {

            $validate = false;
            $this->addFlashMessage(
                LocalizationUtility::translate($this->settings['languageFile'] . ':access.error.endtime'),
                '',
                ContextualFeedbackSeverity::ERROR
            );
        }

        // recordId empty
        if (!$access->getRecordId() && $action === 'new') {
            $validate = false;
            $this->addFlashMessage(
                LocalizationUtility::translate($this->settings['languageFile'] . ':access.error.recordId.missing'),
                '',
                ContextualFeedbackSeverity::ERROR
            );
        }

        // dlfDocument not found
        if ($access->getRecordId() && !$access->getDlfDocument() && $action === 'new') {
            $validate = false;
            $this->addFlashMessage(
                LocalizationUtility::translate($this->settings['languageFile'] . ':access.error.recordId.notFound'),
                '',
                ContextualFeedbackSeverity::ERROR
            );
        }

        // dlfDocument already exists in access list
        if ($access->getDlfDocument() && $action === 'new') {
            $checkAvailableDocuments = [];

            if ($user->getKitodoDocumentAccess()) {
                foreach ($user->getKitodoDocumentAccess() as $document) {
                    $checkAvailableDocuments[$document->getRecordId()] = $document;
                }

                if (array_key_exists($access->getRecordId(), $checkAvailableDocuments)) {
                    $validate = false;
                    $this->addFlashMessage(
                        LocalizationUtility::translate($this->settings['languageFile'] . ':access.error.dlfDocument.exists'),
                        '',
                        ContextualFeedbackSeverity::ERROR
                    );
                }
            }

        }

        return $validate;
    }


    /**
     * @param Access $access
     * @param User $user
     * @return ResponseInterface
     */
    public function rejectReasonAction(Access $access, User $user): ResponseInterface
    {
        if ($this->isAdminAccessGranted() === false) {
            $this->throwStatus(403, 'Forbidden');
        }

        $this->view->assignMultiple([
            'access' => $access,
            'user' => $user
        ]);

        return $this->htmlResponse();
    }

    /**
     * refuse access:
     *  - remove access-record from fe_user
     *  - delete access-record in db (deleted=1)
     *
     * @param Access $access
     * @param User $user
     *
     * @return ResponseInterface
     *
     * @throws IllegalObjectTypeException
     * @throws UnknownObjectException
     * @throws PropagateResponseException
     */
    public function rejectAction(Access $access, User $user): ResponseInterface
    {
        if ($this->isAdminAccessGranted() === false) {
            $this->throwStatus(403, 'Forbidden');
        }

        $access->setHidden(true);
        $access->setRejected(true);
        $access->setStartTime(0);
        $access->setEndTime(0);
        $access->setExpireNotification(0);
        $access->setAccessGrantedNotification(0);
        $access->setInformUser(true);

        if ($access->getRejectedReason()) {
            $rejectedReason = strip_tags($access->getRejectedReason());
            $access->setRejectedReason($rejectedReason);
        }

        // update access to document
        $this->accessRepository->update($access);

        // add success message
        $message = LocalizationUtility::translate($this->settings['languageFile'] . ':access.success.deleted');
        $this->addFlashMessage(sprintf($message, $access->getDlfDocument()->getTitle()));

        // redirect to list view
        return $this->redirect('list', null, null, ['user' => $user]);
    }


    /**
     * Check if the current fe_user is allowed to do administration tasks
     *
     * @return bool
     */
    protected function isAdminAccessGranted(): bool
    {
        $isAdmin = false;

        // first check, if we are allowed to access this action (be part of feUserAdminGroups)
        $feUserAdminGroups = array_intersect(
            explode(',', $GLOBALS['TSFE']->fe_user->user['usergroup']),
            explode(',', $this->settings['feUserAdminGroups'])
        );

        // if user is not part of the admin user group, he can only see its own requests
        if (!empty($feUserAdminGroups)) {
            $isAdmin = true;
        }

        return $isAdmin;
    }

}
