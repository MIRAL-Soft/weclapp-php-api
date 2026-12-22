<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A named set of permissions that can be granted to users.
 *
 * A role may include other roles.
 *
 * Endpoint: /api/v2/userRole
 *
 * @see \miralsoft\weclapp\api\Resource\UserRoleResource
 * @see \miralsoft\weclapp\api\DTO\UserDTO
 */
final class UserRoleDTO extends AbstractDTO
{
    /**
     * @param string       $id                    Internal weclapp ID (readOnly).
     * @param string       $version               Optimistic locking version string (readOnly).
     * @param int          $createdDate           Creation timestamp in epoch milliseconds (readOnly).
     * @param int          $lastModifiedDate      Last modification timestamp in epoch milliseconds (readOnly).
     * @param string       $name                  The role as it is shown.
     * @param bool         $allPermissionsEnabled Whether the role grants everything, rather than the listed permissions
     *                                            (readOnly).
     * @param list<string> $permissions           The permission keys the role grants, e.g. "entity-article-read".
     * @param list<array>  $includedUserRoles     The roles this one includes, as weclapp returns them: bare id
     *                                            references.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly bool $allPermissionsEnabled,
        public readonly array $permissions,
        public readonly array $includedUserRoles,
    ) {
    }

    /**
     * Create a UserRoleDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                    self::str($data, 'id'),
            version:               self::str($data, 'version'),
            createdDate:           self::int($data, 'createdDate'),
            lastModifiedDate:      self::int($data, 'lastModifiedDate'),
            name:                  self::str($data, 'name'),
            allPermissionsEnabled: self::bool($data, 'allPermissionsEnabled'),
            permissions:           self::arr($data, 'permissions'),
            includedUserRoles:     self::arr($data, 'includedUserRoles'),
        );
    }

    /**
     * Returns the creation date as a DateTimeImmutable object in UTC.
     */
    public function getCreatedAt(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['createdDate' => $this->createdDate], 'createdDate');
    }

    /**
     * Returns the last modification date as a DateTimeImmutable object in UTC.
     */
    public function getLastModifiedAt(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['lastModifiedDate' => $this->lastModifiedDate], 'lastModifiedDate');
    }
}
