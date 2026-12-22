<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A weclapp user account, the thing every responsibleUserId points at.
 *
 * Endpoint: /api/v2/user
 *
 * Fields marked as not populated in the reference tenant exist in the specification but were
 * absent from every record read while this DTO was written. They are mapped all the same.
 *
 * @see \miralsoft\weclapp\api\Resource\UserResource
 */
final class UserDTO extends AbstractDTO
{
    /**
     * @param string                   $id                Internal weclapp ID (readOnly).
     * @param string                   $version           Optimistic locking version string (readOnly).
     * @param int                      $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int                      $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string                   $username          The login name.
     * @param string|null              $firstName         Given name.
     * @param string|null              $lastName          Family name.
     * @param string|null              $email             E-mail address.
     * @param string|null              $phoneNumber       Landline number.
     * @param string|null              $mobilePhoneNumber Mobile number.
     * @param string|null              $faxNumber         Fax number. Not populated on any record in the reference
                                                          tenant.
     * @param string|null              $title             Form of address. Not populated on any record in the reference
                                                          tenant.
     * @param string|null              $status            "ACTIVE", "DEPARTURE" or "NOT_ACTIVE".
     * @param bool                     $superUser         Whether the account has unrestricted rights.
     * @param bool                     $canEditDashboard  Whether the account may edit dashboards.
     * @param string|null              $imageId           ID of the profile image. Not populated on any record in the
                                                          reference tenant.
     * @param list<array>              $licenses          Licences assigned to the account, as raw arrays.
     * @param list<array>              $userRoles         Roles assigned to the account, as raw arrays.
     * @param list<CustomAttributeDTO> $customAttributes  Custom attribute values.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $username,
        public readonly ?string $firstName,
        public readonly ?string $lastName,
        public readonly ?string $email,
        public readonly ?string $phoneNumber,
        public readonly ?string $mobilePhoneNumber,
        public readonly ?string $faxNumber,
        public readonly ?string $title,
        public readonly ?string $status,
        public readonly bool $superUser,
        public readonly bool $canEditDashboard,
        public readonly ?string $imageId,
        public readonly array $licenses,
        public readonly array $userRoles,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a UserDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                self::str($data, 'id'),
            version:           self::str($data, 'version'),
            createdDate:       self::int($data, 'createdDate'),
            lastModifiedDate:  self::int($data, 'lastModifiedDate'),
            username:          self::str($data, 'username'),
            firstName:         self::strOrNull($data, 'firstName'),
            lastName:          self::strOrNull($data, 'lastName'),
            email:             self::strOrNull($data, 'email'),
            phoneNumber:       self::strOrNull($data, 'phoneNumber'),
            mobilePhoneNumber: self::strOrNull($data, 'mobilePhoneNumber'),
            faxNumber:         self::strOrNull($data, 'faxNumber'),
            title:             self::strOrNull($data, 'title'),
            status:            self::strOrNull($data, 'status'),
            superUser:         self::bool($data, 'superUser'),
            canEditDashboard:  self::bool($data, 'canEditDashboard'),
            imageId:           self::strOrNull($data, 'imageId'),
            licenses:          self::arr($data, 'licenses'),
            userRoles:         self::arr($data, 'userRoles'),
            customAttributes:  array_map(
                static fn(array $i) => CustomAttributeDTO::fromArray($i),
                self::arr($data, 'customAttributes'),
            ),
        );
    }

    /**
     * First and last name joined, falling back to the login name when neither is set.
     *
     * Named the same as on the party DTOs, so the same call works wherever a person is meant.
     */
    public function getFullName(): string
    {
        $name = trim(($this->firstName ?? '') . ' ' . ($this->lastName ?? ''));

        return $name !== '' ? $name : $this->username;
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
