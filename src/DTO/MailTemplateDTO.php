<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A reusable template for an email or a letter.
 *
 * Endpoint: /api/v2/mailTemplate
 *
 * @see \miralsoft\weclapp\api\Resource\MailTemplateResource
 */
final class MailTemplateDTO extends AbstractDTO
{
    /**
     * @param string      $id                Internal weclapp ID (readOnly).
     * @param string      $version           Optimistic locking version string (readOnly).
     * @param int         $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $name              The template as it is shown in the picker.
     * @param string|null $subject           Subject line the template fills in.
     * @param string|null $text              Body of the template, which may contain HTML.
     * @param string|null $type              "EMAIL" or "LETTER".
     * @param string      $creatorId         ID of the user who created the template.
     * @param bool        $useAsDefault      Whether this template is preselected for its purpose.
     * @param string|null $toEmailAddresses  Recipients the template prefills, as weclapp stores them.
     * @param string|null $ccEmailAddresses  Copy recipients the template prefills.
     * @param string|null $bccEmailAddresses Blind copy recipients the template prefills.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $name,
        public readonly ?string $subject,
        public readonly ?string $text,
        public readonly ?string $type,
        public readonly string $creatorId,
        public readonly bool $useAsDefault,
        public readonly ?string $toEmailAddresses,
        public readonly ?string $ccEmailAddresses,
        public readonly ?string $bccEmailAddresses,
    ) {
    }

    /**
     * Create a MailTemplateDTO from a raw weclapp API response array.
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
            name:              self::strOrNull($data, 'name'),
            subject:           self::strOrNull($data, 'subject'),
            text:              self::strOrNull($data, 'text'),
            type:              self::strOrNull($data, 'type'),
            creatorId:         self::str($data, 'creatorId'),
            useAsDefault:      self::bool($data, 'useAsDefault'),
            toEmailAddresses:  self::strOrNull($data, 'toEmailAddresses'),
            ccEmailAddresses:  self::strOrNull($data, 'ccEmailAddresses'),
            bccEmailAddresses: self::strOrNull($data, 'bccEmailAddresses'),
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
