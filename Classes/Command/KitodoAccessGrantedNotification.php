<?php

namespace Slub\DigasFeManagement\Command;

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

use Slub\DigasFeManagement\Domain\Model\Access;
use Slub\DigasFeManagement\Domain\Model\User;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Mail\MailMessage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException;
use TYPO3\CMS\Extbase\Persistence\Exception\UnknownObjectException;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility as ExtbaseLocalizationUtility;

/**
 * Class KitodoAccessGrantedNotification
 */
class KitodoAccessGrantedNotification extends DigasBaseCommand
{
    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     *
     * @return void
     */
    public function initialize(InputInterface $input, OutputInterface $output): void
    {
        parent::initialize($input, $output);
    }

    /**
     * Configure the command by defining the name, options and arguments
     *
     * @return void
     */
    protected function configure(): void
    {
        $this->setDescription('[DiGA.Sax FE Management] Notify fe_users about access granted for kitodo documents.')
            ->setHelp(
                'This command informs fe_users with granted kitodo document access.'
            );
    }

    /**
     * Executes the command
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     *
     * @throws IllegalObjectTypeException
     * @throws UnknownObjectException
     *
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Initialize IO
        if (parent::execute($input, $output) !== Command::SUCCESS) {
            return Command::FAILURE;
        }

        $this->io->text('Get fe_users with document requests.');
        // get fe users with requests for access loop
        $grantedAccessUsers = $this->accessRepository->findAccessGrantedUsers();
        $this->io->text(count($grantedAccessUsers) . ' fe_users with requests documents were found.');

        if (!empty($grantedAccessUsers)) {
            foreach ($grantedAccessUsers as $accessUser) {
                /** @var User $feUser */
                $feUser = $this->userRepository->findByUid($accessUser->getFeUser());
                if (!($feUser instanceof User)) {
                    $this->io->warning(sprintf(
                        '[DiGA.Sax FE Management] Skip notification for missing fe_user (UID: %s).',
                        $accessUser->getFeUser()
                    ));
                    continue;
                }
                $grantedAccessEntries = $this->accessRepository->findAccessGrantedEntriesByUser($accessUser->getFeUser());

                if (!empty($grantedAccessEntries)) {
                    $this->io->text(sprintf('Notify fe_user (UID: %s) with %s document requests.', $accessUser->getFeUser(), count($grantedAccessEntries)));

                    $this->notifyUser($feUser, $grantedAccessEntries);
                    $this->persistenceManager->persistAll();
                }
            }
        }

        $this->io->success('Task finished successfully.');

        return Command::SUCCESS;
    }

    /**
     * Update access model object and set accessGrantedNotification
     *
     * @param Access $accessEntry
     * @param int $notificationTimestamp
     *
     * @return void
     *
     * @throws IllegalObjectTypeException
     * @throws UnknownObjectException
     */
    protected function updateAccessEntry(Access $accessEntry, int $notificationTimestamp): void
    {
        // update access entry with notification time
        $accessEntry->setAccessGrantedNotification($notificationTimestamp);
        $accessEntry->setInformUser(false);
        $this->accessRepository->update($accessEntry);
    }

    /**
     * Send email to fe_users with granted access documents
     *
     * @param User $feUser
     * @param array $documentsList
     *
     * @return void
     */
    protected function sendNotificationEmail(User $feUser, array $documentsList): void
    {
        $this->initUserLocal($feUser);
        $languageKey = $this->getLanguageKeyByUser($feUser);
        $userEmail = $feUser->getEmail();
        $userFullName = $feUser->getFullName();
        if (!GeneralUtility::validEmail($userEmail)) {
            $this->io->warning(sprintf('[DiGA.Sax FE Management] Granted access notification warning to user (UID: %s) could not be sent. No valid email address.', $feUser->getUid()));
            return;
        }
        $email = GeneralUtility::makeInstance(MailMessage::class);

        $textEmail = $this->generateNotificationEmail(
            $documentsList,
            'EXT:digas_fe_management/Resources/Private/Templates/Email/Text/KitodoAccessGrantedNotification.html',
            'text',
            $languageKey
        );
        $htmlEmail = $this->generateNotificationEmail(
            $documentsList,
            'EXT:digas_fe_management/Resources/Private/Templates/Email/Html/KitodoAccessGrantedNotification.html',
            'html',
            $languageKey
        );

        $emailSubject = ExtbaseLocalizationUtility::translate(
            'kitodoAccessGrantedNotification.email.subject',
            'DigasFeManagement',
            null,
            $languageKey
        );

        // Prepare and send the message
        $email->setSubject($emailSubject)
            ->setFrom([
                $this->settings['adminEmail'] => $this->settings['adminName']
            ])
            ->setTo([
                $userEmail => $userFullName
            ])
            ->text($textEmail)
            ->html($htmlEmail)
            ->send();
    }
}
