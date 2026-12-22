<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A rule saying which event sends which email.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/recordEmailingRule
 *
 * @see \miralsoft\weclapp\api\Resource\RecordEmailingRuleResource
 */
final class RecordEmailingRuleDTO extends AbstractDTO
{
    /**
     * @param string       $id                                Internal weclapp ID (readOnly).
     * @param string       $version                           Optimistic locking version string (readOnly).
     * @param int          $createdDate                       Creation timestamp in epoch milliseconds (readOnly).
     * @param int          $lastModifiedDate                  Last modification timestamp in epoch milliseconds
     *                                                        (readOnly).
     * @param bool         $active                            Active.
     * @param bool         $attachPurchaseOrderRequestCsvFile Attach purchase order request CSV file.
     * @param bool         $attachRecordDocument              Attach record document.
     * @param bool         $attachReturnLabel                 Attach return label.
     * @param bool         $attachShippingLabel               Attach shipping label.
     * @param string|null  $bccRecipients                     Bcc recipients.
     * @param string|null  $ccRecipients                      Cc recipients.
     * @param string|null  $event                             Event: one of the 52 values the schema lists, e.g.
     *                                                        "CREDIT_ADVICE_CANCELLATION_DOCUMENT_CREATED".
     * @param string|null  $mailAccountId                     ID of the mail account.
     * @param string|null  $name                              Name.
     * @param string|null  $otherRecipients                   Other recipients.
     * @param list<array>  $paymentMethods                    Payment methods (`paymentMethod`), as bare id
     *                                                        references.
     * @param list<string> $performanceRecordInvoicingModes   Performance record invoicing modes, each
     *                                                        "INVOICE_AND_SERVICE_QUOTA", "INVOICE_ONLY" or
     *                                                        "SERVICE_QUOTA_ONLY".
     * @param list<string> $purchaseCreditAdviceTypes         Purchase credit advice types, each
     *                                                        "ADVANCE_PAYMENT_INVOICE", "COMMISSION_CREDIT_ADVICE",
     *                                                        "CREDIT_NOTE", "FINAL_INVOICE", "PART_PAYMENT_INVOICE",
     *                                                        "PREPAYMENT_INVOICE", "STANDARD_CREDIT_ADVICE" or
     *                                                        "STANDARD_INVOICE".
     * @param string|null  $recipientType                     Recipient type: "OTHER_RECIPIENT" or "RECORD_RECIPIENT".
     * @param list<string> $salesChannels                     Sales channels, each one of the 600 values the schema
     *                                                        lists, e.g. "GROSS1".
     * @param list<string> $salesInvoiceOrigins               Sales invoice origins, each one of the 11 values the
     *                                                        schema lists, e.g. "ADVANCE_PAYMENT_INVOICE".
     * @param list<string> $salesInvoiceTypes                 Sales invoice types, each "ADVANCE_PAYMENT_INVOICE",
     *                                                        "CREDIT_NOTE", "FINAL_INVOICE", "PART_PAYMENT_INVOICE",
     *                                                        "PREPAYMENT_INVOICE", "RETAIL_INVOICE" or
     *                                                        "STANDARD_INVOICE".
     * @param list<string> $salesOrderOrigins                 Sales order origins, each "BLANKET_SALES_ORDER",
     *                                                        "CONTRACT", "NO_ORIGIN" or "QUOTATION".
     * @param list<string> $shipmentOutTypes                  Shipment out types, each "CONSIGNMENT",
     *                                                        "CONSIGNMENT_RETURN", "CUSTOMER_COMPENSATION",
     *                                                        "INTERNAL", "STANDARD" or "SUPPLIER_RETURN".
     * @param string       $templateId                        Template, as the ID of a `mailTemplate` record.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $active,
        public readonly bool $attachPurchaseOrderRequestCsvFile,
        public readonly bool $attachRecordDocument,
        public readonly bool $attachReturnLabel,
        public readonly bool $attachShippingLabel,
        public readonly ?string $bccRecipients,
        public readonly ?string $ccRecipients,
        public readonly ?string $event,
        public readonly ?string $mailAccountId,
        public readonly ?string $name,
        public readonly ?string $otherRecipients,
        public readonly array $paymentMethods,
        public readonly array $performanceRecordInvoicingModes,
        public readonly array $purchaseCreditAdviceTypes,
        public readonly ?string $recipientType,
        public readonly array $salesChannels,
        public readonly array $salesInvoiceOrigins,
        public readonly array $salesInvoiceTypes,
        public readonly array $salesOrderOrigins,
        public readonly array $shipmentOutTypes,
        public readonly string $templateId,
    ) {
    }

    /**
     * Create a RecordEmailingRuleDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                                self::str($data, 'id'),
            version:                           self::str($data, 'version'),
            createdDate:                       self::int($data, 'createdDate'),
            lastModifiedDate:                  self::int($data, 'lastModifiedDate'),
            active:                            self::bool($data, 'active'),
            attachPurchaseOrderRequestCsvFile: self::bool($data, 'attachPurchaseOrderRequestCsvFile'),
            attachRecordDocument:              self::bool($data, 'attachRecordDocument'),
            attachReturnLabel:                 self::bool($data, 'attachReturnLabel'),
            attachShippingLabel:               self::bool($data, 'attachShippingLabel'),
            bccRecipients:                     self::strOrNull($data, 'bccRecipients'),
            ccRecipients:                      self::strOrNull($data, 'ccRecipients'),
            event:                             self::strOrNull($data, 'event'),
            mailAccountId:                     self::strOrNull($data, 'mailAccountId'),
            name:                              self::strOrNull($data, 'name'),
            otherRecipients:                   self::strOrNull($data, 'otherRecipients'),
            paymentMethods:                    self::arr($data, 'paymentMethods'),
            performanceRecordInvoicingModes:   self::arr($data, 'performanceRecordInvoicingModes'),
            purchaseCreditAdviceTypes:         self::arr($data, 'purchaseCreditAdviceTypes'),
            recipientType:                     self::strOrNull($data, 'recipientType'),
            salesChannels:                     self::arr($data, 'salesChannels'),
            salesInvoiceOrigins:               self::arr($data, 'salesInvoiceOrigins'),
            salesInvoiceTypes:                 self::arr($data, 'salesInvoiceTypes'),
            salesOrderOrigins:                 self::arr($data, 'salesOrderOrigins'),
            shipmentOutTypes:                  self::arr($data, 'shipmentOutTypes'),
            templateId:                        self::str($data, 'templateId'),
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
