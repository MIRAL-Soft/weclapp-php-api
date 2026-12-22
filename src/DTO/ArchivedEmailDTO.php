<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * An email weclapp has archived against a record.
 *
 * The specification describes this entity and records in the reference tenant agree with it.
 *
 * Endpoint: /api/v2/archivedEmail
 *
 * @see \miralsoft\weclapp\api\Resource\ArchivedEmailResource
 */
final class ArchivedEmailDTO extends AbstractDTO
{
    /**
     * @param string       $id                Internal weclapp ID (readOnly).
     * @param string       $version           Optimistic locking version string (readOnly).
     * @param int          $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int          $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param list<string> $bccAddresses      Bcc addresses.
     * @param string|null  $body              Body, usually HTML. Written by the sender and therefore
     *                                        untrusted: sanitise it before showing it in a page.
     * @param list<string> $ccAddresses       Cc addresses.
     * @param string|null  $fromAddress       From address.
     * @param string|null  $messageIdentifier Message identifier.
     * @param int|null     $receivedDate      Received date, in epoch milliseconds.
     * @param list<string> $replyToAddress    Reply to address.
     * @param string|null  $subject           Subject.
     * @param list<string> $toAddresses       To addresses.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly array $bccAddresses,
        public readonly ?string $body,
        public readonly array $ccAddresses,
        public readonly ?string $fromAddress,
        public readonly ?string $messageIdentifier,
        public readonly ?int $receivedDate,
        public readonly array $replyToAddress,
        public readonly ?string $subject,
        public readonly array $toAddresses,
    ) {
    }

    /**
     * Create a ArchivedEmailDTO from a raw weclapp API response array.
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
            bccAddresses:      self::arr($data, 'bccAddresses'),
            body:              self::strOrNull($data, 'body'),
            ccAddresses:       self::arr($data, 'ccAddresses'),
            fromAddress:       self::strOrNull($data, 'fromAddress'),
            messageIdentifier: self::strOrNull($data, 'messageIdentifier'),
            receivedDate:      self::intOrNull($data, 'receivedDate'),
            replyToAddress:    self::arr($data, 'replyToAddress'),
            subject:           self::strOrNull($data, 'subject'),
            toAddresses:       self::arr($data, 'toAddresses'),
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

    /**
     * Returns $receivedDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getReceivedDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['receivedDate' => $this->receivedDate], 'receivedDate');
    }
}
