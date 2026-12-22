<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;
use miralsoft\weclapp\api\Enum\CustomAttributeType;

/**
 * Represents a custom attribute *definition* from the weclapp API.
 *
 * A definition describes a user-defined field (the "schema"): its key, label,
 * value type and which entity types it applies to. The concrete *values* for a
 * given entity instance are carried by {@see CustomAttributeDTO}.
 *
 * Maps to the `customAttributeDefinition` schema: `/api/v2/customAttributeDefinition`.
 *
 * **Entity scoping:** weclapp scopes a definition through the `entities` array
 * (e.g. `["salesOrder"]`), not through `attributeEntityType`.
 *
 * **Unconfirmed fields:** the specification names the fields from `$attributeEntityType` on, with their
 * types, but does not explain them. Those marked "meaning unconfirmed" were empty on every definition in
 * the reference tenant, so what they stand for is not known.
 *
 * @see \miralsoft\weclapp\api\Resource\CustomAttributeDefinitionResource
 * @see \miralsoft\weclapp\api\DTO\CustomAttributeDTO
 * @see \miralsoft\weclapp\api\Enum\CustomAttributeType
 */
final class CustomAttributeDefinitionDTO extends AbstractDTO
{
    /**
     * @param string        $id                   Internal weclapp UUID (readOnly).
     * @param string        $version              Optimistic locking version string (readOnly).
     * @param int           $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int           $lastModifiedDate     Last modification timestamp in epoch milliseconds (readOnly).
     * @param string        $attributeKey         Stable key of the field (e.g. "docbeeTicketId").
     * @param string        $label                Human-readable label.
     * @param string|null   $attributeDescription Optional longer description.
     * @param string        $attributeType        Value type. See CustomAttributeType enum.
     * @param list<string>  $entities             Entity types this definition applies to (e.g. ["salesOrder"]).
     * @param bool          $active               Whether the definition is active.
     * @param bool          $mandatory            Whether a value is required on the entity.
     * @param bool          $readOnly             Whether the value is read-only in the UI.
     * @param bool          $systemCustomAttribute Whether this is a system-managed attribute (readOnly).
     * @param string|null   $groupName            Optional UI grouping name.
     * @param list<array<string,mixed>> $selectableValues Option list for LIST/MULTISELECT_LIST types.
     * @param string|null $attributeEntityType One of the entity types of the schema; meaning unconfirmed.
     * @param list<array<string,mixed>> $attributeLabels Labels, each with `locale` and `labelText`.
     * @param array<string,mixed> $conditions Holds `conditionsForEntityType` and
     *                                       `ignoreConditionsIfValueIsSet`; meaning unconfirmed.
     * @param bool|null   $defaultBooleanValue Default value, null when the API sends none.
     * @param int|null    $defaultDateValue Default value, in epoch milliseconds.
     * @param string|null $defaultNumberValue Default value, as a decimal string.
     * @param string|null $defaultStringValue Default value, as text.
     * @param bool        $inheritOnCopy The flag `inheritOnCopy`, as weclapp sends it.
     * @param list<string> $legacyEntities List of strings; meaning unconfirmed.
     * @param list<array<string,mixed>> $permissions Entries with `permissionType` and
     *                                       `userRoleId`; meaning unconfirmed.
     * @param list<string> $publicPageTypes "PURCHASE_ORDER_REQUEST" or "QUOTATION"; meaning unconfirmed.
     * @param bool        $showAttributeEntityType The flag `showAttributeEntityType`, as weclapp sends it.
     * @param bool        $showInOverview The flag `showInOverview`, as weclapp sends it.
     * @param bool        $showOnCreationDialog The flag `showOnCreationDialog`, as weclapp sends it.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $attributeKey,
        public readonly string $label,
        public readonly ?string $attributeDescription,
        public readonly string $attributeType,
        public readonly array $entities,
        public readonly bool $active,
        public readonly bool $mandatory,
        public readonly bool $readOnly,
        public readonly bool $systemCustomAttribute,
        public readonly ?string $groupName,
        public readonly array $selectableValues,
        public readonly ?string $attributeEntityType = null,
        public readonly array $attributeLabels = [],
        public readonly array $conditions = [],
        public readonly ?bool $defaultBooleanValue = null,
        public readonly ?int $defaultDateValue = null,
        public readonly ?string $defaultNumberValue = null,
        public readonly ?string $defaultStringValue = null,
        public readonly bool $inheritOnCopy = false,
        public readonly array $legacyEntities = [],
        public readonly array $permissions = [],
        public readonly array $publicPageTypes = [],
        public readonly bool $showAttributeEntityType = false,
        public readonly bool $showInOverview = false,
        public readonly bool $showOnCreationDialog = false,
    ) {
    }

    /**
     * Create a CustomAttributeDefinitionDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                      self::str($data, 'id'),
            version:                 self::str($data, 'version'),
            createdDate:             self::int($data, 'createdDate'),
            lastModifiedDate:        self::int($data, 'lastModifiedDate'),
            attributeKey:            self::str($data, 'attributeKey'),
            label:                   self::str($data, 'label'),
            attributeDescription:    self::strOrNull($data, 'attributeDescription'),
            attributeType:           self::str($data, 'attributeType'),
            entities:                array_values(array_map(
                static fn ($e): string => (string) $e,
                self::arr($data, 'entities'),
            )),
            active:                  self::bool($data, 'active'),
            mandatory:               self::bool($data, 'mandatory'),
            readOnly:                self::bool($data, 'readOnly'),
            systemCustomAttribute:   self::bool($data, 'systemCustomAttribute'),
            groupName:               self::strOrNull($data, 'groupName'),
            selectableValues:        self::arr($data, 'selectableValues'),
            attributeEntityType:     self::strOrNull($data, 'attributeEntityType'),
            attributeLabels:         self::arr($data, 'attributeLabels'),
            conditions:              is_array($data['conditions'] ?? null) ? $data['conditions'] : [],
            defaultBooleanValue:     isset($data['defaultBooleanValue'])
                ? self::bool($data, 'defaultBooleanValue')
                : null,
            defaultDateValue:        self::intOrNull($data, 'defaultDateValue'),
            defaultNumberValue:      self::strOrNull($data, 'defaultNumberValue'),
            defaultStringValue:      self::strOrNull($data, 'defaultStringValue'),
            inheritOnCopy:           self::bool($data, 'inheritOnCopy'),
            legacyEntities:          self::arr($data, 'legacyEntities'),
            permissions:             self::arr($data, 'permissions'),
            publicPageTypes:         self::arr($data, 'publicPageTypes'),
            showAttributeEntityType: self::bool($data, 'showAttributeEntityType'),
            showInOverview:          self::bool($data, 'showInOverview'),
            showOnCreationDialog:    self::bool($data, 'showOnCreationDialog'),
        );
    }

    /**
     * Returns the attribute type as a typed enum, or null for unknown values.
     */
    public function getType(): ?CustomAttributeType
    {
        return CustomAttributeType::tryFrom($this->attributeType);
    }

    /**
     * Returns true if this definition applies to the given entity type.
     */
    public function appliesTo(string $entityType): bool
    {
        return in_array($entityType, $this->entities, true);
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
