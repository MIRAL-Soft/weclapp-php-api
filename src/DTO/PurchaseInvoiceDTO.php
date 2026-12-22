<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * An invoice received from a supplier, with its items.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/purchaseInvoice
 *
 * @see \miralsoft\weclapp\api\Resource\PurchaseInvoiceResource
 */
final class PurchaseInvoiceDTO extends AbstractDTO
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
     * @param int $currencyConversionDate Currency conversion date, in epoch milliseconds (readOnly).
     * @param bool $currencyConversionLocked Currency conversion locked.
     * @param string|null $currencyConversionRate Currency conversion rate, as a decimal string.
     * @param string|null $grossAmount Gross amount, as a decimal string (readOnly).
     * @param string|null $grossAmountInCompanyCurrency Gross amount in company currency, as a decimal string
     *     (readOnly).
     * @param string|null $grossAmountWithoutShippingCosts Gross amount without shipping costs, as a decimal string
     *     (readOnly).
     * @param string|null $grossAmountWithoutShippingCostsInCompanyCurrency Gross amount without shipping costs in
     *     company currency, as a decimal string (readOnly).
     * @param string|null $headerDiscount Header discount, as a decimal string.
     * @param string|null $headerSurcharge Header surcharge, as a decimal string.
     * @param string|null $netAmount Net amount, as a decimal string (readOnly).
     * @param string|null $netAmountInCompanyCurrency Net amount in company currency, as a decimal string (readOnly).
     * @param string|null $netAmountWithoutShippingCosts Net amount without shipping costs, as a decimal string
     *     (readOnly).
     * @param string|null $netAmountWithoutShippingCostsInCompanyCurrency Net amount without shipping costs in company
     *     currency, as a decimal string (readOnly).
     * @param string|null $nonStandardTaxId Non standard tax, as the ID of a `tax` record.
     * @param string|null $paymentMethodId Payment method, as the ID of a `paymentMethod` record.
     * @param string $recordCurrencyId Record currency, as the ID of a `currency` record.
     * @param string|null $termOfPaymentId Term of payment, as the ID of a `termOfPayment` record.
     * @param string|null $vatAmount VAT amount, as a decimal string (readOnly).
     * @param string|null $vatAmountInCompanyCurrency VAT amount in company currency, as a decimal string (readOnly).
     * @param string|null $lastStatusChangeUserId Last status change user, as the ID of a `user` record (readOnly).
     * @param EmailAddressesDTO|null $recordEmailAddresses Record email addresses, or null when the API sends none.
     * @param string|null $responsibleUserId Responsible user, as the ID of a `user` record.
     * @param int|null $servicePeriodFrom Service period from, in epoch milliseconds.
     * @param int|null $servicePeriodTo Service period to, in epoch milliseconds.
     * @param string|null $supplierId Supplier, as the ID of a `party` record.
     * @param int|null $bookingDate Booking date, in epoch milliseconds.
     * @param string|null $bookingText Booking text.
     * @param int|null $cancellationDate Cancellation date, in epoch milliseconds (readOnly).
     * @param string|null $costCenterId Cost center, as the ID of a `costCenter` record.
     * @param string|null $costTypeId Cost type, as the ID of a `costType` record.
     * @param bool|null $createdViaOcr Created via OCR (readOnly).
     * @param bool $creditResetsOrderState Credit resets order state.
     * @param RecordAddressDTO|null $deliveryAddress Delivery address, or null when the API sends none.
     * @param int|null $deliveryDate Delivery date, in epoch milliseconds.
     * @param int|null $dueDate Due date, in epoch milliseconds.
     * @param string|null $grossAmountOfHeaderTaxes Gross amount of header taxes, as a decimal string (readOnly).
     * @param string|null $grossAmountOfHeaderTaxesInCompanyCurrency Gross amount of header taxes in company currency,
     *     as a decimal string (readOnly).
     * @param bool $grossPrices Gross prices.
     * @param string|null $importSalesTaxAmount Import sales tax amount, as a decimal string.
     * @param string|null $importSalesTaxId Import sales tax, as the ID of a `tax` record (readOnly).
     * @param string $internalInvoiceNumber Internal invoice number.
     * @param RecordAddressDTO|null $invoiceAddress Invoice address, or null when the API sends none.
     * @param int $invoiceDate Invoice date, in epoch milliseconds.
     * @param string|null $invoiceNumber Invoice number.
     * @param bool $paymentBlock Payment block.
     * @param string|null $paymentBlockNote Payment block note.
     * @param string|null $paymentStatus Payment status: "CLEARED_WITH_CREDIT_NOTE", "CREDIT_NOTE_CLEARED",
     *     "NO_OPEN_ITEM", "OPEN", "PAID" or "UNKNOWN".
     * @param string|null $precedingPurchaseInvoiceId Preceding purchase invoice, as the ID of a `purchaseInvoice`
     *     record (readOnly).
     * @param int $pricingDate Pricing date, in epoch milliseconds.
     * @param list<PurchaseInvoiceItemDTO> $purchaseInvoiceItems Purchase invoice items.
     * @param string|null $purchaseInvoiceType Purchase invoice type: "ADVANCE_PAYMENT_INVOICE",
     *     "COMMISSION_CREDIT_ADVICE", "CREDIT_NOTE", "FINAL_INVOICE", "PART_PAYMENT_INVOICE", "PREPAYMENT_INVOICE",
     *     "STANDARD_CREDIT_ADVICE" or "STANDARD_INVOICE".
     * @param list<array> $purchaseOrders Purchase orders (`purchaseOrder`), as bare id references.
     * @param string|null $recipientCountryCode Recipient country code: one of the 260 values the schema lists, e.g.
     *     "AC".
     * @param RecordAddressDTO|null $recordAddress Record address, or null when the API sends none.
     * @param string|null $senderCountryCode Sender country code: one of the 260 values the schema lists, e.g. "AC".
     * @param list<PurchaseInvoiceShippingCostItemDTO> $shippingCostItems Shipping cost items.
     * @param int|null $shippingDate Shipping date, in epoch milliseconds.
     * @param string|null $status Status: "CANCELLED", "DOCUMENT_CREATED", "ENTRY_COMPLETED", "INVOICE_CHECKED",
     *     "INVOICE_RECEIVED", "INVOICE_VERIFICATION", "NEW" or "OPEN_ITEM_CREATED".
     * @param list<StatusChangeDTO> $statusHistory Status history (readOnly).
     * @param string|null $supplierHabitualExporterLetterOfIntentId ID of the supplier habitual exporter letter of
     *     intent.
     * @param string|null $vatRegistrationNumber VAT registration number.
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
        public readonly int $currencyConversionDate,
        public readonly bool $currencyConversionLocked,
        public readonly ?string $currencyConversionRate,
        public readonly ?string $grossAmount,
        public readonly ?string $grossAmountInCompanyCurrency,
        public readonly ?string $grossAmountWithoutShippingCosts,
        public readonly ?string $grossAmountWithoutShippingCostsInCompanyCurrency,
        public readonly ?string $headerDiscount,
        public readonly ?string $headerSurcharge,
        public readonly ?string $netAmount,
        public readonly ?string $netAmountInCompanyCurrency,
        public readonly ?string $netAmountWithoutShippingCosts,
        public readonly ?string $netAmountWithoutShippingCostsInCompanyCurrency,
        public readonly ?string $nonStandardTaxId,
        public readonly ?string $paymentMethodId,
        public readonly string $recordCurrencyId,
        public readonly ?string $termOfPaymentId,
        public readonly ?string $vatAmount,
        public readonly ?string $vatAmountInCompanyCurrency,
        public readonly ?string $lastStatusChangeUserId,
        public readonly ?EmailAddressesDTO $recordEmailAddresses,
        public readonly ?string $responsibleUserId,
        public readonly ?int $servicePeriodFrom,
        public readonly ?int $servicePeriodTo,
        public readonly ?string $supplierId,
        public readonly ?int $bookingDate,
        public readonly ?string $bookingText,
        public readonly ?int $cancellationDate,
        public readonly ?string $costCenterId,
        public readonly ?string $costTypeId,
        public readonly ?bool $createdViaOcr,
        public readonly bool $creditResetsOrderState,
        public readonly ?RecordAddressDTO $deliveryAddress,
        public readonly ?int $deliveryDate,
        public readonly ?int $dueDate,
        public readonly ?string $grossAmountOfHeaderTaxes,
        public readonly ?string $grossAmountOfHeaderTaxesInCompanyCurrency,
        public readonly bool $grossPrices,
        public readonly ?string $importSalesTaxAmount,
        public readonly ?string $importSalesTaxId,
        public readonly string $internalInvoiceNumber,
        public readonly ?RecordAddressDTO $invoiceAddress,
        public readonly int $invoiceDate,
        public readonly ?string $invoiceNumber,
        public readonly bool $paymentBlock,
        public readonly ?string $paymentBlockNote,
        public readonly ?string $paymentStatus,
        public readonly ?string $precedingPurchaseInvoiceId,
        public readonly int $pricingDate,
        public readonly array $purchaseInvoiceItems,
        public readonly ?string $purchaseInvoiceType,
        public readonly array $purchaseOrders,
        public readonly ?string $recipientCountryCode,
        public readonly ?RecordAddressDTO $recordAddress,
        public readonly ?string $senderCountryCode,
        public readonly array $shippingCostItems,
        public readonly ?int $shippingDate,
        public readonly ?string $status,
        public readonly array $statusHistory,
        public readonly ?string $supplierHabitualExporterLetterOfIntentId,
        public readonly ?string $vatRegistrationNumber,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a PurchaseInvoiceDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $recordEmailAddresses = isset($data['recordEmailAddresses']) && is_array($data['recordEmailAddresses'])
            ? EmailAddressesDTO::fromArray($data['recordEmailAddresses'])
            : null;

        $deliveryAddress = isset($data['deliveryAddress']) && is_array($data['deliveryAddress'])
            ? RecordAddressDTO::fromArray($data['deliveryAddress'])
            : null;

        $invoiceAddress = isset($data['invoiceAddress']) && is_array($data['invoiceAddress'])
            ? RecordAddressDTO::fromArray($data['invoiceAddress'])
            : null;

        $recordAddress = isset($data['recordAddress']) && is_array($data['recordAddress'])
            ? RecordAddressDTO::fromArray($data['recordAddress'])
            : null;

        return new static(
            id:                                               self::str($data, 'id'),
            version:                                          self::str($data, 'version'),
            createdDate:                                      self::int($data, 'createdDate'),
            lastModifiedDate:                                 self::int($data, 'lastModifiedDate'),
            commercialLanguage:                               self::strOrNull($data, 'commercialLanguage'),
            creatorId:                                        self::strOrNull($data, 'creatorId'),
            description:                                      self::strOrNull($data, 'description'),
            disableRecordEmailingRule:                        isset($data['disableRecordEmailingRule'])
                ? self::bool($data, 'disableRecordEmailingRule')
                : null,
            recordComment:                                    self::strOrNull($data, 'recordComment'),
            recordFreeText:                                   self::strOrNull($data, 'recordFreeText'),
            recordOpening:                                    self::strOrNull($data, 'recordOpening'),
            sentToRecipient:                                  self::bool($data, 'sentToRecipient'),
            tags:                                             self::arr($data, 'tags'),
            currencyConversionDate:                           self::int($data, 'currencyConversionDate'),
            currencyConversionLocked:                         self::bool($data, 'currencyConversionLocked'),
            currencyConversionRate:                           self::strOrNull($data, 'currencyConversionRate'),
            grossAmount:                                      self::strOrNull($data, 'grossAmount'),
            grossAmountInCompanyCurrency:                     self::strOrNull($data, 'grossAmountInCompanyCurrency'),
            grossAmountWithoutShippingCosts:                  self::strOrNull($data, 'grossAmountWithoutShippingCosts'),
            grossAmountWithoutShippingCostsInCompanyCurrency: self::strOrNull(
                $data,
                'grossAmountWithoutShippingCostsInCompanyCurrency',
            ),
            headerDiscount:                                   self::strOrNull($data, 'headerDiscount'),
            headerSurcharge:                                  self::strOrNull($data, 'headerSurcharge'),
            netAmount:                                        self::strOrNull($data, 'netAmount'),
            netAmountInCompanyCurrency:                       self::strOrNull($data, 'netAmountInCompanyCurrency'),
            netAmountWithoutShippingCosts:                    self::strOrNull($data, 'netAmountWithoutShippingCosts'),
            netAmountWithoutShippingCostsInCompanyCurrency:   self::strOrNull(
                $data,
                'netAmountWithoutShippingCostsInCompanyCurrency',
            ),
            nonStandardTaxId:                                 self::strOrNull($data, 'nonStandardTaxId'),
            paymentMethodId:                                  self::strOrNull($data, 'paymentMethodId'),
            recordCurrencyId:                                 self::str($data, 'recordCurrencyId'),
            termOfPaymentId:                                  self::strOrNull($data, 'termOfPaymentId'),
            vatAmount:                                        self::strOrNull($data, 'vatAmount'),
            vatAmountInCompanyCurrency:                       self::strOrNull($data, 'vatAmountInCompanyCurrency'),
            lastStatusChangeUserId:                           self::strOrNull($data, 'lastStatusChangeUserId'),
            recordEmailAddresses:                             $recordEmailAddresses,
            responsibleUserId:                                self::strOrNull($data, 'responsibleUserId'),
            servicePeriodFrom:                                self::intOrNull($data, 'servicePeriodFrom'),
            servicePeriodTo:                                  self::intOrNull($data, 'servicePeriodTo'),
            supplierId:                                       self::strOrNull($data, 'supplierId'),
            bookingDate:                                      self::intOrNull($data, 'bookingDate'),
            bookingText:                                      self::strOrNull($data, 'bookingText'),
            cancellationDate:                                 self::intOrNull($data, 'cancellationDate'),
            costCenterId:                                     self::strOrNull($data, 'costCenterId'),
            costTypeId:                                       self::strOrNull($data, 'costTypeId'),
            createdViaOcr:                                    isset($data['createdViaOcr'])
                ? self::bool($data, 'createdViaOcr')
                : null,
            creditResetsOrderState:                           self::bool($data, 'creditResetsOrderState'),
            deliveryAddress:                                  $deliveryAddress,
            deliveryDate:                                     self::intOrNull($data, 'deliveryDate'),
            dueDate:                                          self::intOrNull($data, 'dueDate'),
            grossAmountOfHeaderTaxes:                         self::strOrNull($data, 'grossAmountOfHeaderTaxes'),
            grossAmountOfHeaderTaxesInCompanyCurrency:        self::strOrNull(
                $data,
                'grossAmountOfHeaderTaxesInCompanyCurrency',
            ),
            grossPrices:                                      self::bool($data, 'grossPrices'),
            importSalesTaxAmount:                             self::strOrNull($data, 'importSalesTaxAmount'),
            importSalesTaxId:                                 self::strOrNull($data, 'importSalesTaxId'),
            internalInvoiceNumber:                            self::str($data, 'internalInvoiceNumber'),
            invoiceAddress:                                   $invoiceAddress,
            invoiceDate:                                      self::int($data, 'invoiceDate'),
            invoiceNumber:                                    self::strOrNull($data, 'invoiceNumber'),
            paymentBlock:                                     self::bool($data, 'paymentBlock'),
            paymentBlockNote:                                 self::strOrNull($data, 'paymentBlockNote'),
            paymentStatus:                                    self::strOrNull($data, 'paymentStatus'),
            precedingPurchaseInvoiceId:                       self::strOrNull($data, 'precedingPurchaseInvoiceId'),
            pricingDate:                                      self::int($data, 'pricingDate'),
            purchaseInvoiceItems:                             array_map(
                static fn(array $item) => PurchaseInvoiceItemDTO::fromArray($item),
                self::arr($data, 'purchaseInvoiceItems'),
            ),
            purchaseInvoiceType:                              self::strOrNull($data, 'purchaseInvoiceType'),
            purchaseOrders:                                   self::arr($data, 'purchaseOrders'),
            recipientCountryCode:                             self::strOrNull($data, 'recipientCountryCode'),
            recordAddress:                                    $recordAddress,
            senderCountryCode:                                self::strOrNull($data, 'senderCountryCode'),
            shippingCostItems:                                array_map(
                static fn(array $item) => PurchaseInvoiceShippingCostItemDTO::fromArray($item),
                self::arr($data, 'shippingCostItems'),
            ),
            shippingDate:                                     self::intOrNull($data, 'shippingDate'),
            status:                                           self::strOrNull($data, 'status'),
            statusHistory:                                    array_map(
                static fn(array $item) => StatusChangeDTO::fromArray($item),
                self::arr($data, 'statusHistory'),
            ),
            supplierHabitualExporterLetterOfIntentId:         self::strOrNull(
                $data,
                'supplierHabitualExporterLetterOfIntentId',
            ),
            vatRegistrationNumber:                            self::strOrNull($data, 'vatRegistrationNumber'),
            customAttributes:                                 array_map(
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
     * Returns $currencyConversionDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCurrencyConversionDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['currencyConversionDate' => $this->currencyConversionDate],
            'currencyConversionDate',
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
     * Returns $bookingDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getBookingDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['bookingDate' => $this->bookingDate], 'bookingDate');
    }

    /**
     * Returns $cancellationDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCancellationDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['cancellationDate' => $this->cancellationDate], 'cancellationDate');
    }

    /**
     * Returns $deliveryDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getDeliveryDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['deliveryDate' => $this->deliveryDate], 'deliveryDate');
    }

    /**
     * Returns $dueDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getDueDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['dueDate' => $this->dueDate], 'dueDate');
    }

    /**
     * Returns $invoiceDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getInvoiceDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['invoiceDate' => $this->invoiceDate], 'invoiceDate');
    }

    /**
     * Returns $pricingDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getPricingDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['pricingDate' => $this->pricingDate], 'pricingDate');
    }

    /**
     * Returns $shippingDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getShippingDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['shippingDate' => $this->shippingDate], 'shippingDate');
    }
}
