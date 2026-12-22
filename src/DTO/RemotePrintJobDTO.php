<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A document sent to a printer through weclapp OS.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/remotePrintJob
 *
 * @see \miralsoft\weclapp\api\Resource\RemotePrintJobResource
 */
final class RemotePrintJobDTO extends AbstractDTO
{
    /**
     * @param string      $id                  Internal weclapp ID (readOnly).
     * @param string      $version             Optimistic locking version string (readOnly).
     * @param int         $createdDate         Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate    Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $documentId          ID of the document.
     * @param string|null $printStatus         Print status: "DOCUMENT_NOT_FOUND", "ERROR", "NEW", "PRINTED",
     *                                         "SUBMITTED" or "UNKNOWN_PRINTER".
     * @param string      $printerName         Printer name.
     * @param int         $quantity            Quantity.
     * @param string      $userId              User, as the ID of a `user` record (readOnly).
     * @param string|null $weclappOsHardwareId ID of the weclapp os hardware.
     * @param string      $weclappOsId         Weclapp os, as the ID of a `weclappOs` record.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $documentId,
        public readonly ?string $printStatus,
        public readonly string $printerName,
        public readonly int $quantity,
        public readonly string $userId,
        public readonly ?string $weclappOsHardwareId,
        public readonly string $weclappOsId,
    ) {
    }

    /**
     * Create a RemotePrintJobDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                  self::str($data, 'id'),
            version:             self::str($data, 'version'),
            createdDate:         self::int($data, 'createdDate'),
            lastModifiedDate:    self::int($data, 'lastModifiedDate'),
            documentId:          self::str($data, 'documentId'),
            printStatus:         self::strOrNull($data, 'printStatus'),
            printerName:         self::str($data, 'printerName'),
            quantity:            self::int($data, 'quantity'),
            userId:              self::str($data, 'userId'),
            weclappOsHardwareId: self::strOrNull($data, 'weclappOsHardwareId'),
            weclappOsId:         self::str($data, 'weclappOsId'),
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
