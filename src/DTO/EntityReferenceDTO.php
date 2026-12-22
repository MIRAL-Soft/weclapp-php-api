<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * One `entityReference`, read as part of a `calendarEvent`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\CalendarEventDTO
 */
final class EntityReferenceDTO extends AbstractDTO
{
    /**
     * @param string|null $entityId   ID of the entity.
     * @param string|null $entityName Entity name.
     */
    public function __construct(
        public readonly ?string $entityId,
        public readonly ?string $entityName,
    ) {
    }

    /**
     * Create a EntityReferenceDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            entityId:   self::strOrNull($data, 'entityId'),
            entityName: self::strOrNull($data, 'entityName'),
        );
    }
}
