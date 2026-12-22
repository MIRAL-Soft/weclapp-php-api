<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A comment on a record.
 *
 * Mapped from the specification alone. weclapp does not count comments across a tenant, and none
 * was found on the records sampled in the reference tenant, so no field has been confirmed against
 * a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/comment
 *
 * @see \miralsoft\weclapp\api\Resource\CommentResource
 */
final class CommentDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $authorName       Author name (readOnly).
     * @param string      $authorUserId     Author user, as the ID of a `user` record (readOnly).
     * @param string      $comment          Comment.
     * @param string|null $entityId         ID of the entity.
     * @param string|null $entityName       Entity name.
     * @param string|null $htmlComment      The comment as HTML. Untrusted: sanitise it before showing it
     *                                      in a page.
     * @param int|null    $lastEditDate     Last edit date, in epoch milliseconds (readOnly).
     * @param string|null $parentCommentId  Parent comment, as the ID of a `comment` record.
     * @param bool        $privateComment   Private comment.
     * @param bool        $publicComment    Public comment.
     * @param list<array> $recipientUsers   Recipient users (`user`), as bare id references.
     * @param bool        $solution         Solution.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $authorName,
        public readonly string $authorUserId,
        public readonly string $comment,
        public readonly ?string $entityId,
        public readonly ?string $entityName,
        public readonly ?string $htmlComment,
        public readonly ?int $lastEditDate,
        public readonly ?string $parentCommentId,
        public readonly bool $privateComment,
        public readonly bool $publicComment,
        public readonly array $recipientUsers,
        public readonly bool $solution,
    ) {
    }

    /**
     * Create a CommentDTO from a raw weclapp API response array.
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
            authorName:       self::strOrNull($data, 'authorName'),
            authorUserId:     self::str($data, 'authorUserId'),
            comment:          self::str($data, 'comment'),
            entityId:         self::strOrNull($data, 'entityId'),
            entityName:       self::strOrNull($data, 'entityName'),
            htmlComment:      self::strOrNull($data, 'htmlComment'),
            lastEditDate:     self::intOrNull($data, 'lastEditDate'),
            parentCommentId:  self::strOrNull($data, 'parentCommentId'),
            privateComment:   self::bool($data, 'privateComment'),
            publicComment:    self::bool($data, 'publicComment'),
            recipientUsers:   self::arr($data, 'recipientUsers'),
            solution:         self::bool($data, 'solution'),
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
     * Returns $lastEditDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getLastEditDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['lastEditDate' => $this->lastEditDate], 'lastEditDate');
    }
}
