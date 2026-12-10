<?php

namespace Slub\DigasFeManagement\Command;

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

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException;

/**
 * Class DeleteDeactivatedAccountsCommand
 *
 */
class DeleteDeactivatedAccountsCommand extends DigasBaseCommand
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
        $this->setDescription('[DiGA.Sax FE Management] Delete deactivated (disable=1) fe_users.')
            ->addArgument(
                'timespan',
                InputArgument::REQUIRED,
                'Add a timespan in days (i.e. "30"). Deactivated fe_users will be deleted after this timespan.'
            )->setHelp(
                'This command allows to delete deactivated fe_users accounts.'
            );
    }

    /**
     * Executes the command
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     *
     * @return int
     *
     * @throws InvalidQueryException
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Initialize IO
        if (parent::execute($input, $output) !== Command::SUCCESS) {
            return Command::FAILURE;
        }

        $timespan = $this->getTimespan($input);
        $deleteCounter = 0;
        if ($timespan <= 0) {
            $this->io->error('"timespan" has to a positive integer value. Abort.');
            return Command::FAILURE;
        }
        $time = new \DateTime();
        $deleteTimestamp = $time->getTimestamp() - ((60 * 60 * 24) * $timespan);

        $feUsers = $this->userRepository->findDeactivatedAccounts($deleteTimestamp, $this->feUserGroups);

        if (!empty($feUsers)) {
            $deleteCounter = $this->deleteFeUsers($feUsers);
            if ($deleteCounter !== false) {
                $this->persistenceManager->persistAll();
            } else {
                $this->io->error('Task not finished successfully due to former errors.');
                return Command::FAILURE;
            }
        }

        $this->io->success('Task finished successfully. Deleted fe_users entries: ' . $deleteCounter);

        return Command::SUCCESS;
    }
}
