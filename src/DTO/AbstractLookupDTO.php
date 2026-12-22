<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * Shared shape of weclapp's simple lookup tables.
 *
 * A number of weclapp entities are plain configurable lists: a name, a flag saying whether the
 * entry may still be chosen, and a position that decides the order it appears in. The tenant's
 * own records show them to be identical down to the field: `id`, `version`, `active`,
 * `createdDate`, `lastModifiedDate`, `name` and `positionNumber`, and nothing else. The
 * specification describes none of them, so the fields here were read off live records rather
 * than off the document.
 *
 * Subclasses add nothing and cannot: the constructor is final, which is what makes `new static()`
 * in fromArray() safe for every one of them. They exist so that a consumer gets `LegalFormDTO`
 * where a legal form is meant. Should one of these tables ever grow a field of its own, that
 * subclass stops extending this base and maps the whole entity itself, which is a visible change
 * rather than a quiet divergence.
 *
 * @see \miralsoft\weclapp\api\Resource\AbstractLookupResource
 */
abstract class AbstractLookupDTO extends AbstractDTO
{
    /**
     * @param string $id               Internal weclapp ID (readOnly).
     * @param string $version          Optimistic locking version string (readOnly).
     * @param int    $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int    $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string $name             The entry as it is shown in the user interface.
     * @param bool   $active           Whether the entry can still be chosen. Entries that are no
     *                                 longer offered are deactivated rather than deleted, so
     *                                 records that already reference them keep resolving.
     * @param int    $positionNumber   Sort position within the list, ascending.
     */
    final public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly bool $active,
        public readonly int $positionNumber,
    ) {
    }

    /**
     * Create the DTO from a raw weclapp API response array.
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
