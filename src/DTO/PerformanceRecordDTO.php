<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A record of work performed for a customer.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/performanceRecord
 *
 * @see \miralsoft\weclapp\api\Resource\PerformanceRecordResource
 */
final class PerformanceRecordDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $commercialLanguage Commercial language.
     * @param string|null $creatorId Creator, as the ID of a `user` record (readOnly).
     * @param string|null $description Description, which may contain HTML.
     * @param bool|null $disableRecordEmailingRule Disable record emailing rule.
     * @param string|null $recordComment Record comment, which may contain HTML.
     * @param string|null $recordFreeText Record free text, which may contain HTML.
     * @param string|null $recordOpening Record opening, which may contain HTML.
     * @param bool $sentToRecipient Sent to recipient.
     * @param list<string> $tags Tags.
     * @param string|null $commission Commission.
     * @param string $customerId Customer, as the ID of a `party` record.
     * @param int|null $customerSignatureDate Customer signature date, in epoch milliseconds (readOnly).
     * @param RecordAddressDTO|null $invoiceAddress Invoice address, or null when the API sends none.
     * @param string|null $invoiceRecipientId Invoice recipient, as the ID of a `party` record.
     * @param string|null $lastStatusChangeUserId Last status change user, as the ID of a `user` record (readOnly).
     * @param string|null $orderNumberAtCustomer Order number at customer.
     * @param int|null $performanceRecordDate Performance record date, in epoch milliseconds.
     * @param list<PerformanceRecordItemDTO> $performanceRecordItems Performance record items.
     * @param string $performanceRecordNumber Performance record number.
     * @param RecordAddressDTO|null $recordAddress Record address, or null when the API sends none.
     * @param bool $recordCommentInheritance Record comment inheritance.
     * @param EmailAddressesDTO|null $recordEmailAddresses Record email addresses, or null when the API sends none.
     * @param bool $recordFreeTextInheritance Record free text inheritance.
     * @param bool $recordOpeningInheritance Record opening inheritance.
     * @param string|null $salesChannel Sales channel: one of the 600 values the schema lists, e.g. "GROSS1"
     *     (readOnly).
     * @param EmailAddressesDTO|null $salesInvoiceEmailAddresses Sales invoice email addresses, or null when the API
     *     sends none.
     * @param string|null $salesOrderId Sales order, as the ID of a `salesOrder` record (readOnly).
     * @param int|null $servicePeriodFrom Service period from, in epoch milliseconds.
     * @param int|null $servicePeriodTo Service period to, in epoch milliseconds.
     * @param string|null $serviceProviderId Service provider, as the ID of a `user` record.
     * @param int|null $serviceProviderSignatureDate Service provider signature date, in epoch milliseconds
     *     (readOnly).
     * @param string|null $status Status: "CANCELLED", "DOCUMENT_CREATED", "OPEN" or "RECORDED".
     * @param list<StatusChangeDTO> $statusHistory Status history (readOnly).
     * @param list<CustomAttributeDTO> $customAttributes Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $commercialLanguage,
        public readonly ?string $creatorId,
        public readonly ?string $description,
        public readonly ?bool $disableRecordEmailingRule,
        public readonly ?string $recordComment,
        public readonly ?string $recordFreeText,
        public readonly ?string $recordOpening,
        public readonly bool $sentToRecipient,
        public readonly array $tags,
        public readonly ?string $commission,
        public readonly string $customerId,
        public readonly ?int $customerSignatureDate,
        public readonly ?RecordAddressDTO $invoiceAddress,
        public readonly ?string $invoiceRecipientId,
        public readonly ?string $lastStatusChangeUserId,
        public readonly ?string $orderNumberAtCustomer,
        public readonly ?int $performanceRecordDate,
        public readonly array $performanceRecordItems,
        public readonly string $performanceRecordNumber,
        public readonly ?RecordAddressDTO $recordAddress,
        public readonly bool $recordCommentInheritance,
        public readonly ?EmailAddressesDTO $recordEmailAddresses,
        public readonly bool $recordFreeTextInheritance,
        public readonly bool $recordOpeningInheritance,
        public readonly ?string $salesChannel,
        public readonly ?EmailAddressesDTO $salesInvoiceEmailAddresses,
        public readonly ?string $salesOrderId,
        public readonly ?int $servicePeriodFrom,
        public readonly ?int $servicePeriodTo,
        public readonly ?string $serviceProviderId,
        public readonly ?int $serviceProviderSignatureDate,
        public readonly ?string $status,
        public readonly array $statusHistory,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a PerformanceRecordDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $invoiceAddress = isset($data['invoiceAddress']) && is_array($data['invoiceAddress'])
            ? RecordAddressDTO::fromArray($data['invoiceAddress'])
            : null;

        $recordAddress = isset($data['recordAddress']) && is_array($data['recordAddress'])
            ? RecordAddressDTO::fromArray($data['recordAddress'])
            : null;

        $recordEmailAddresses = isset($data['recordEmailAddresses']) && is_array($data['recordEmailAddresses'])
            ? EmailAddressesDTO::fromArray($data['recordEmailAddresses'])
            : null;

        $salesInvoiceEmailAddresses = isset($data['salesInvoiceEmailAddresses'])
            && is_array($data['salesInvoiceEmailAddresses'])
            ? EmailAddressesDTO::fromArray($data['salesInvoiceEmailAddresses'])
            : null;

        return new static(
            id:                           self::str($data, 'id'),
            version:                      self::str($data, 'version'),
            createdDate:                  self::int($data, 'createdDate'),
            lastModifiedDate:             self::int($data, 'lastModifiedDate'),
            commercialLanguage:           self::strOrNull($data, 'commercialLanguage'),
            creatorId:                    self::strOrNull($data, 'creatorId'),
            description:                  self::strOrNull($data, 'description'),
            disableRecordEmailingRule:    isset($data['disableRecordEmailingRule'])
                ? self::bool($data, 'disableRecordEmailingRule')
                : null,
            recordComment:                self::strOrNull($data, 'recordComment'),
            recordFreeText:               self::strOrNull($data, 'recordFreeText'),
            recordOpening:                self::strOrNull($data, 'recordOpening'),
            sentToRecipient:              self::bool($data, 'sentToRecipient'),
            tags:                         self::arr($data, 'tags'),
            commission:                   self::strOrNull($data, 'commission'),
            customerId:                   self::str($data, 'customerId'),
            customerSignatureDate:        self::intOrNull($data, 'customerSignatureDate'),
            invoiceAddress:               $invoiceAddress,
            invoiceRecipientId:           self::strOrNull($data, 'invoiceRecipientId'),
            lastStatusChangeUserId:       self::strOrNull($data, 'lastStatusChangeUserId'),
            orderNumberAtCustomer:        self::strOrNull($data, 'orderNumberAtCustomer'),
            performanceRecordDate:        self::intOrNull($data, 'performanceRecordDate'),
            performanceRecordItems:       array_map(
                static fn(array $item) => PerformanceRecordItemDTO::fromArray($item),
                self::arr($data, 'performanceRecordItems'),
            ),
            performanceRecordNumber:      self::str($data, 'performanceRecordNumber'),
            recordAddress:                $recordAddress,
            recordCommentInheritance:     self::bool($data, 'recordCommentInheritance'),
            recordEmailAddresses:         $recordEmailAddresses,
            recordFreeTextInheritance:    self::bool($data, 'recordFreeTextInheritance'),
            recordOpeningInheritance:     self::bool($data, 'recordOpeningInheritance'),
            salesChannel:                 self::strOrNull($data, 'salesChannel'),
            salesInvoiceEmailAddresses:   $salesInvoiceEmailAddresses,
            salesOrderId:                 self::strOrNull($data, 'salesOrderId'),
            servicePeriodFrom:            self::intOrNull($data, 'servicePeriodFrom'),
            servicePeriodTo:              self::intOrNull($data, 'servicePeriodTo'),
            serviceProviderId:            self::strOrNull($data, 'serviceProviderId'),
            serviceProviderSignatureDate: self::intOrNull($data, 'serviceProviderSignatureDate'),
            status:                       self::strOrNull($data, 'status'),
            statusHistory:                array_map(
                static fn(array $item) => StatusChangeDTO::fromArray($item),
                self::arr($data, 'statusHistory'),
            ),
            customAttributes:             array_map(
                static fn(array $item) => CustomAttributeDTO::fromArray($item),
                self::arr($data, 'customAttributes'),
            ),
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
     * Returns $customerSignatureDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCustomerSignatureDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['customerSignatureDate' => $this->customerSignatureDate],
            'customerSignatureDate',
        );
    }

    /**
     * Returns $performanceRecordDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getPerformanceRecordDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['performanceRecordDate' => $this->performanceRecordDate],
            'performanceRecordDate',
        );
    }

    /**
     * Returns $servicePeriodFrom as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodFrom(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['servicePeriodFrom' => $this->servicePeriodFrom], 'servicePeriodFrom');
    }

    /**
     * Returns $servicePeriodTo as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodTo(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['servicePeriodTo' => $this->servicePeriodTo], 'servicePeriodTo');
    }

    /**
     * Returns $serviceProviderSignatureDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServiceProviderSignatureDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['serviceProviderSignatureDate' => $this->serviceProviderSignatureDate],
            'serviceProviderSignatureDate',
        );
    }
}
