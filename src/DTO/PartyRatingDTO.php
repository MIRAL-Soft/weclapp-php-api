<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A grade a customer or supplier can be given, such as an ABC classification.
 *
 * Shaped like weclapp's other lookup tables but for one extra field: it carries a description
 * saying what the grade means. That is why it maps the entity itself rather than extending
 * {@see AbstractLookupDTO}. The specification does not describe this entity, so the fields were
 * read off the tenant's own records.
 *
 * Endpoint: /api/v2/partyRating
 *
 * @see \miralsoft\weclapp\api\Resource\PartyRatingResource
 */
final class PartyRatingDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name             The grade itself, e.g. "A".
     * @param string|null $description      What the grade means, e.g. "very important".
     * @param bool        $active           Whether the grade can still be chosen.
     * @param int         $positionNumber   Sort position within the list, ascending.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $description,
        public readonly bool $active,
        public readonly int $positionNumber,
    ) {
    }

    /**
     * Create a PartyRatingDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:               self::str($data, 'id'),
            version:          self::str($data, 'version'),
            createdDate:      self::int($data, 'createdDate'),
            lastModifiedDate: self::int($data, 'lastModifiedDate'),
            name:             self::str($data, 'name'),
            description:      self::strOrNull($data, 'description'),
            active:           self::bool($data, 'active'),
            positionNumber:   self::int($data, 'positionNumber'),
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
