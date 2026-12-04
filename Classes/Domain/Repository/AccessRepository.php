<?php

namespace Slub\DigasFeManagement\Domain\Repository;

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

use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\ParameterType;
use Slub\DigasFeManagement\Domain\Model\Access;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;
use TYPO3\CMS\Core\Database\Query\Restriction\HiddenRestriction;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\Mapper\DataMapper;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * DiGA.Sax Frontend User repository
 *
 * @extends Repository<Access>
 */
class AccessRepository extends Repository
{
    /**
     * @var int Storage PID
     */
    protected int $storagePid;

    /**
     * @param int $storagePid
     *
     * @return void
     */
    public function setStoragePid(int $storagePid): void
    {
        $this->storagePid = $storagePid;
    }

    /**
     * @var string
     */
    protected string $tableName = 'tx_digasfemanagement_domain_model_access';

    /**
     * Find all access requests for a given frontend user id.
     *
     * @param int $feUserId
     *
     * @return array
     */
    public function findRequestsForUser(int $feUserId): array
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setIgnoreEnableFields(true);

        return $query->matching(
            $query->logicalAnd(
                $query->equals('fe_user', $feUserId),
            ))
            ->execute()
            ->toArray();
    }

    /**
     * Count all open access requests for a given frontend user id.
     *
     * @param int $feUserId
     *
     * @return int
     */
    public function countByFeUserAndOpen(int $feUserId): int
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setIgnoreEnableFields(true);

        $query->matching(
            $query->logicalAnd(
                $query->equals('fe_user', $feUserId),
                $query->equals('hidden', true),
                $query->equals('rejected', 0)
            )
        );

        return $query->count();
    }

    /**
     * Get all access entries for the given user where access has been granted
     * but no notification has been sent yet
     *
     * @param int $feUserId
     *
     * @return Access[]
     */
    public function findAccessGrantedEntriesByUser(int $feUserId): array
    {
        $queryBuilder = $this->getQueryBuilder();
        $rejectedQueryBuilder = $this->getQueryBuilder();
        $currentTimestamp = time();

        // remove hidden restriction and filter manually to ensure consistent behavior in CLI context
        $queryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);

        $rows = $queryBuilder->select('*')
            ->where(
                $queryBuilder->expr()->eq($this->tableName . '.access_granted_notification', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.inform_user', $queryBuilder->createNamedParameter(1, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.hidden', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.rejected', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->lte($this->tableName . '.start_time', $queryBuilder->createNamedParameter($currentTimestamp, ParameterType::INTEGER)),
                $queryBuilder->expr()->gt($this->tableName . '.end_time', $queryBuilder->createNamedParameter($currentTimestamp, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.fe_user', $queryBuilder->createNamedParameter($feUserId, ParameterType::INTEGER))
            )
            ->from($this->tableName)
            ->orderBy($this->tableName . '.rejected','ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $rejectedQueryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);

        $rejectedRows = $rejectedQueryBuilder->select('*')
            ->where(
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.access_granted_notification', $rejectedQueryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.inform_user', $rejectedQueryBuilder->createNamedParameter(1, ParameterType::INTEGER)),
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.rejected', $rejectedQueryBuilder->createNamedParameter(1, ParameterType::INTEGER)),
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.fe_user', $rejectedQueryBuilder->createNamedParameter($feUserId, ParameterType::INTEGER))
            )
            ->from($this->tableName)
            ->executeQuery()
            ->fetchAllAssociative();

        $rows = array_merge($rows, $rejectedRows);

        $dataMapper = GeneralUtility::makeInstance(DataMapper::class);

        return $dataMapper->map(Access::class, $rows);
    }

    /**
     * Get uids of fe_users with granted access
     *
     * @return Access[]
     */
    public function findAccessGrantedUsers(): array
    {
        $queryBuilder = $this->getQueryBuilder();
        $rejectedQueryBuilder = $this->getQueryBuilder();
        $currentTimestamp = time();

        // remove hidden restriction and filter manually to ensure consistent behavior in CLI context
        $queryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);

        $rows = $queryBuilder->select('*')
            ->where(
                $queryBuilder->expr()->eq($this->tableName . '.access_granted_notification', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.inform_user', $queryBuilder->createNamedParameter(1, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.hidden', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq($this->tableName . '.rejected', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->lte($this->tableName . '.start_time', $queryBuilder->createNamedParameter($currentTimestamp, ParameterType::INTEGER)),
                $queryBuilder->expr()->gt($this->tableName . '.end_time', $queryBuilder->createNamedParameter($currentTimestamp, ParameterType::INTEGER))
            )
            ->from($this->tableName)
            ->groupBy($this->tableName . '.fe_user')
            ->executeQuery()
            ->fetchAllAssociative();

        $rejectedQueryBuilder->getRestrictions()->removeByType(HiddenRestriction::class);

        $rejectedRows = $rejectedQueryBuilder->select('*')
            ->where(
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.access_granted_notification', $rejectedQueryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.inform_user', $rejectedQueryBuilder->createNamedParameter(1, ParameterType::INTEGER)),
                $rejectedQueryBuilder->expr()->eq($this->tableName . '.rejected', $rejectedQueryBuilder->createNamedParameter(1, ParameterType::INTEGER))
            )
            ->from($this->tableName)
            ->groupBy($this->tableName . '.fe_user')
            ->executeQuery()
            ->fetchAllAssociative();

        $rows = array_values(array_reduce(
            array_merge($rows, $rejectedRows),
            static function (array $carry, array $row): array {
                $carry[$row['fe_user']] = $row;
                return $carry;
            },
            []
        ));

        $dataMapper = GeneralUtility::makeInstance(DataMapper::class);
        return $dataMapper->map(Access::class, $rows);
    }

    /**
     * Get uids of fe_users with expiring document access
     *
     * @param int $expirationTimestamp
     *
     * @return Access[]
     */
    public function findExpirationUsers(int $expirationTimestamp): array
    {
        $queryBuilder = $this->getQueryBuilder();

        $rows = $queryBuilder->select('*')
            ->where(
                $queryBuilder->expr()->eq($this->tableName . '.expire_notification', 0),
                $queryBuilder->expr()->lte($this->tableName . '.end_time', $expirationTimestamp)
            )
            ->from($this->tableName)
            ->groupBy($this->tableName . '.fe_user')
            ->executeQuery()
            ->fetchAllAssociative();

        $dataMapper = GeneralUtility::makeInstance(DataMapper::class);
        return $dataMapper->map(Access::class, $rows);
    }

    /**
     * Get all access entries for the given user where access is about to expire
     * but no notification has been sent yet.
     *
     * @param int $feUserId
     * @param int $expirationTimestamp
     *
     * @return array
     */
    public function findExpiringEntriesByUser(int $feUserId, int $expirationTimestamp): array
    {
        $queryBuilder = $this->getQueryBuilder();

        // start_time + end_time get checked by typo3 core logic
        $rows = $queryBuilder->select('*')
            ->where(
                $queryBuilder->expr()->eq($this->tableName . '.expire_notification', 0),
                $queryBuilder->expr()->lte($this->tableName . '.end_time', $expirationTimestamp),
                $queryBuilder->expr()->eq($this->tableName . '.fe_user', $feUserId)
            )
            ->from($this->tableName)
            ->executeQuery()
            ->fetchAllAssociative();

        $dataMapper = GeneralUtility::makeInstance(DataMapper::class);

        return $dataMapper->map(Access::class, $rows);
    }

    /**
     * Get QueryBuilder for the repository's table.
     *
     * @return QueryBuilder
     */
    private function getQueryBuilder(): QueryBuilder
    {
        return GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($this->tableName)->createQueryBuilder();
    }
}
