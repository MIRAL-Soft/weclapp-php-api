<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A manufacturer of articles.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/manufacturer
 *
 * @see \miralsoft\weclapp\api\Resource\ManufacturerResource
 */
final class ManufacturerDTO extends AbstractDTO
{
    /**
     * @param string                $id               Internal weclapp ID (readOnly).
     * @param string                $version          Optimistic locking version string (readOnly).
     * @param int                   $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                   $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param bool                  $active           Active.
     * @param RecordAddressDTO|null $address          Address, or null when the API sends none.
     * @param string|null           $email            Email.
     * @param string                $name             Name.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $active,
        public readonly ?RecordAddressDTO $address,
        public readonly ?string $email,
        public readonly string $name,
    ) {
    }

    /**
     * Create a ManufacturerDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $address = isset($data['address']) && is_array($data['address'])
            ? RecordAddressDTO::fromArray($data['address'])
            : null;

        return new static(
            id:               self::str($data, 'id'),
            version:          self::str($data, 'version'),
            createdDate:      self::int($data, 'createdDate'),
            lastModifiedDate: self::int($data, 'lastModifiedDate'),
            active:           self::bool($data, 'active'),
            address:          $address,
            email:            self::strOrNull($data, 'email'),
            name:             self::str($data, 'name'),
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
