<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * Represents a Quotation (offer/Angebot) from the weclapp API.
 *
 * Quotations map to the /api/v2/quotation endpoint.
 * A quotation can be converted to a SalesOrder via QuotationResource::convertToSalesOrder().
 *
 * NOTE: The API uses `validFrom` / `validTo` (not `validUntilDate`).
 * The former `validUntilDate` field has been corrected to `validTo`.
 *
 * @see \miralsoft\weclapp\api\Resource\QuotationResource
 */
final class QuotationDTO extends AbstractDTO
{
    /**
     * @param string      $id                             Internal weclapp UUID (readOnly).
     * @param string      $version                        Optimistic locking version string (readOnly).
     * @param int         $createdDate                    Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate               Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $quotationNumber                Human-readable quotation number (e.g. "ANG-10042").
     * @param string|null $status                         Quotation status (e.g. "QUOTATION_DRAFT", "QUOTATION_SENT").
     * @param string      $customerId                     ID of the linked customer.
     * @param int         $quotationDate                  Quotation date in epoch milliseconds.
     * @param string|null $description                    Internal description / comment.
     * @param string|null $responsibleUserId              ID of the responsible weclapp user.
     * @param string|null $creatorId                      ID of the user who created the quotation (readOnly).
     * @param bool        $activeVersion                  True if this is the active version of the quotation.
     * @param int         $quotationVersion               Version number of the quotation (readOnly).
     * @param string|null $quotationType                  Quotation type identifier.
     * @param string|null $salesChannel                   Assigned sales channel.
     * @param string|null $commission                     Commission note or identifier.
     * @param string|null $commercialLanguage             Commercial language code.
     * @param string|null $currencyConversionRate         Currency conversion rate as a decimal string.
     * @param int|null    $currencyConversionDate         Date of currency conversion in epoch ms (readOnly).
     * @param bool        $currencyConversionLocked       True if the currency conversion rate is locked.
     * @param string|null $recordCurrencyId               ID of the document currency.
     * @param string|null $netAmount                      Net quotation amount as a decimal string.
     * @param string|null $grossAmount                    Gross quotation amount as a decimal string.
     * @param string|null $netAmountInCompanyCurrency     Net amount in company currency (readOnly).
     * @param string|null $grossAmountInCompanyCurrency   Gross amount in company currency (readOnly).
     * @param string|null $headerDiscount                 Header-level discount percentage.
     * @param string|null $headerSurcharge                Header-level surcharge percentage.
     * @param string|null $nonStandardTaxId               ID of a non-standard tax rate.
     * @param string|null $mergedToQuotationId            ID of the quotation this was merged into (readOnly).
     * @param string|null $opportunityId                  ID of the linked opportunity.
     * @param string|null $salesStageId                   ID of the current sales stage.
     * @param int         $salesProbability               Sales probability as a percentage (0-100).
     * @param int|null    $expectedSignatureDate          Expected signature date in epoch milliseconds.
     * @param int|null    $requestDate                    Date the quotation was requested in epoch milliseconds.
     * @param int|null    $validFrom                      Validity start date in epoch milliseconds.
     * @param int|null    $validTo                        Validity end date in epoch milliseconds.
     * @param int|null    $plannedDeliveryDate            Planned delivery date in epoch milliseconds.
     * @param int|null    $plannedShippingDate            Planned shipping date in epoch milliseconds.
     * @param int|null    $pricingDate                    Pricing date in epoch milliseconds.
     * @param int|null    $servicePeriodFrom              Service period start date in epoch milliseconds.
     * @param int|null    $servicePeriodTo                Service period end date in epoch milliseconds.
     * @param bool        $disableRecordEmailingRule      True if the automatic email rule is disabled.
     * @param bool        $factoring                      True if factoring is enabled.
     * @param bool        $sentToRecipient                True if the document has been sent to the recipient.
     * @param bool        $template                       True if this is a template quotation.
     * @param string|null $invoiceRecipientId             ID of the invoice recipient.
     * @param string|null $defaultShippingCarrierId       ID of the default shipping carrier.
     * @param string|null $paymentMethodId                ID of the payment method.
     * @param string|null $shipmentMethodId               ID of the shipment method.
     * @param string|null $termOfPaymentId                ID of the term of payment.
     * @param string|null $warehouseId                    ID of the warehouse.
     * @param string|null $rejectionReason                Reason for rejection.
     * @param string|null $publicLink                     Public link for the quotation.
     * @param string|null $recordComment                  HTML comment on the record.
     * @param bool        $recordCommentInheritance       True if the comment is inherited.
     * @param string|null $recordFreeText                 HTML free text field on the record.
     * @param bool        $recordFreeTextInheritance      True if the free text is inherited.
     * @param string|null $recordOpening                  HTML opening text on the record.
     * @param bool        $recordOpeningInheritance       True if the opening is inherited.
     * @param RecordAddressDTO|null $deliveryAddress       Delivery address for this quotation.
     * @param RecordAddressDTO|null $invoiceAddress       Invoice address for this quotation.
     * @param RecordAddressDTO|null $recordAddress        Record address for this quotation.
     * @param string|null                     $dispatchCountryCode     Country code used for dispatch (enum: country).
     * @param list<QuotationItemDTO>          $quotationItems          Line items of this quotation.
     * @param list<CommissionSalesPartnerDTO> $commissionSalesPartners Commission assignments.
     * @param list<ShippingCostItemDTO>       $shippingCostItems       Shipping cost items.
     * @param list<StatusHistoryDTO>          $statusHistory           Status change history (readOnly).
     * @param list<CustomAttributeDTO>        $customAttributes        Custom attribute values.
     * @param list<array>                     $salesStageHistory       Sales stage change history (readOnly, raw).
     * @param list<array>                     $tags                    List of tag objects.
     * @param EmailAddressesDTO|null          $deliveryEmailAddresses  Delivery e-mail address overrides.
     * @param EmailAddressesDTO|null          $salesInvoiceEmailAddresses Sales invoice e-mail address overrides.
     * @param EmailAddressesDTO|null          $recordEmailAddresses    Record e-mail address overrides.
     * @param EmailAddressesDTO|null          $salesOrderEmailAddresses Sales order e-mail address overrides.
     * @param string|null $cost Calculated cost of the quotation as a decimal string (readOnly).
     * @param string|null $vatAmount Total VAT amount as a decimal string (readOnly).
     * @param string|null $vatAmountInCompanyCurrency Total VAT amount in company currency (readOnly).
     * @param string|null $netAmountWithoutShippingCosts Net amount excluding shipping costs (readOnly).
     * @param string|null $netAmountWithoutShippingCostsInCompanyCurrency Net amount excluding shipping costs, in company currency (readOnly).
     * @param string|null $grossAmountWithoutShippingCosts Gross amount excluding shipping costs (readOnly).
     * @param string|null $grossAmountWithoutShippingCostsInCompanyCurrency Gross amount excluding shipping costs, in company currency (readOnly).
     * @param string|null $lastStatusChangeUserId ID of the user who last changed the status (readOnly).
     * @param string|null $templateLabel Label of the document template used for this quotation.
     * @param string|null $taskTemplateId ID of the task template linked to the follow-up.
     * @param string|null $followupType Follow-up type: "NO_REMINDER", "FIXED_DATE_REMINDER" or "SCHEDULED_DATE_REMINDER".
     * @param bool        $followupAutomaticInquire Whether the follow-up inquiry is sent automatically.
     * @param bool        $followupCompleted Whether the follow-up is completed (readOnly).
     * @param bool        $internalReminder Whether the reminder is internal only.
     * @param int|null    $dateReminder Reminder date in epoch milliseconds.
     * @param string|null $reminderCalculationType Reminder basis: "AFTER_QUOTATION_START" or "BEFORE_QUOTATION_END".
     * @param int|null    $reminderDateCalculationQuantity Quantity used to calculate the reminder date.
     * @param string|null $reminderDateCalculationUnit Reminder unit: "DAY", "WEEK" or "MONTH".
     * @param string|null $reminderSendType How the reminder is sent: "MAIL" or "NOTIFICATION".
     * @param string|null $ccMailReminder CC mail addresses for the reminder.
     * @param list<array> $ccUserReminder Users in CC of the reminder (raw id references).
     */
    public function __construct(
        // Identity
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        // Core fields
        public readonly string $quotationNumber,
        public readonly ?string $status,
        public readonly string $customerId,
        public readonly int $quotationDate,
        public readonly ?string $description,
        public readonly ?string $responsibleUserId,
        public readonly ?string $creatorId,
        // Versioning
        public readonly bool $activeVersion,
        public readonly int $quotationVersion,
        public readonly ?string $quotationType,
        // Sales & commercial
        public readonly ?string $salesChannel,
        public readonly ?string $commission,
        public readonly ?string $commercialLanguage,
        // Currency
        public readonly ?string $currencyConversionRate,
        public readonly ?int $currencyConversionDate,
        public readonly bool $currencyConversionLocked,
        public readonly ?string $recordCurrencyId,
        // Amounts
        public readonly ?string $netAmount,
        public readonly ?string $grossAmount,
        public readonly ?string $netAmountInCompanyCurrency,
        public readonly ?string $grossAmountInCompanyCurrency,
        public readonly ?string $headerDiscount,
        public readonly ?string $headerSurcharge,
        public readonly ?string $nonStandardTaxId,
        // CRM linkage
        public readonly ?string $mergedToQuotationId,
        public readonly ?string $opportunityId,
        public readonly ?string $salesStageId,
        public readonly int $salesProbability,
        // Dates
        public readonly ?int $expectedSignatureDate,
        public readonly ?int $requestDate,
        public readonly ?int $validFrom,
        public readonly ?int $validTo,
        public readonly ?int $plannedDeliveryDate,
        public readonly ?int $plannedShippingDate,
        public readonly ?int $pricingDate,
        public readonly ?int $servicePeriodFrom,
        public readonly ?int $servicePeriodTo,
        // Flags
        public readonly bool $disableRecordEmailingRule,
        public readonly bool $factoring,
        public readonly bool $sentToRecipient,
        public readonly bool $template,
        // References
        public readonly ?string $invoiceRecipientId,
        public readonly ?string $defaultShippingCarrierId,
        public readonly ?string $paymentMethodId,
        public readonly ?string $shipmentMethodId,
        public readonly ?string $termOfPaymentId,
        public readonly ?string $warehouseId,
        // Other
        public readonly ?string $rejectionReason,
        public readonly ?string $publicLink,
        // Record text fields
        public readonly ?string $recordComment,
        public readonly bool $recordCommentInheritance,
        public readonly ?string $recordFreeText,
        public readonly bool $recordFreeTextInheritance,
        public readonly ?string $recordOpening,
        public readonly bool $recordOpeningInheritance,
        // Addresses
        public readonly ?RecordAddressDTO $deliveryAddress,
        public readonly ?RecordAddressDTO $invoiceAddress,
        public readonly ?RecordAddressDTO $recordAddress,
        // Dispatch
        public readonly ?string $dispatchCountryCode,
        // Nested typed arrays
        public readonly array $quotationItems,
        public readonly array $commissionSalesPartners,
        public readonly array $shippingCostItems,
        public readonly array $statusHistory,
        public readonly array $customAttributes,
        public readonly array $salesStageHistory,
        public readonly array $tags,
        // Typed email address objects
        public readonly ?EmailAddressesDTO $deliveryEmailAddresses,
        public readonly ?EmailAddressesDTO $salesInvoiceEmailAddresses,
        public readonly ?EmailAddressesDTO $recordEmailAddresses,
        public readonly ?EmailAddressesDTO $salesOrderEmailAddresses,
        public readonly ?string $cost = null,
        public readonly ?string $vatAmount = null,
        public readonly ?string $vatAmountInCompanyCurrency = null,
        public readonly ?string $netAmountWithoutShippingCosts = null,
        public readonly ?string $netAmountWithoutShippingCostsInCompanyCurrency = null,
        public readonly ?string $grossAmountWithoutShippingCosts = null,
        public readonly ?string $grossAmountWithoutShippingCostsInCompanyCurrency = null,
        public readonly ?string $lastStatusChangeUserId = null,
        public readonly ?string $templateLabel = null,
        public readonly ?string $taskTemplateId = null,
        public readonly ?string $followupType = null,
        public readonly bool $followupAutomaticInquire = false,
        public readonly bool $followupCompleted = false,
        public readonly bool $internalReminder = false,
        public readonly ?int $dateReminder = null,
        public readonly ?string $reminderCalculationType = null,
        public readonly ?int $reminderDateCalculationQuantity = null,
        public readonly ?string $reminderDateCalculationUnit = null,
        public readonly ?string $reminderSendType = null,
        public readonly ?string $ccMailReminder = null,
        public readonly array $ccUserReminder = [],
    ) {
    }

    /**
     * Create a QuotationDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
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
            id:                          self::str($data, 'id'),
            version:                     self::str($data, 'version'),
            createdDate:                 self::int($data, 'createdDate'),
            lastModifiedDate:            self::int($data, 'lastModifiedDate'),
            quotationNumber:             self::str($data, 'quotationNumber'),
            status:                      self::strOrNull($data, 'status'),
            customerId:                  self::str($data, 'customerId'),
            quotationDate:               self::int($data, 'quotationDate'),
            description:                 self::strOrNull($data, 'description'),
            responsibleUserId:           self::strOrNull($data, 'responsibleUserId'),
            creatorId:                   self::strOrNull($data, 'creatorId'),
            activeVersion:               self::bool($data, 'activeVersion'),
            quotationVersion:            self::int($data, 'quotationVersion'),
            quotationType:               self::strOrNull($data, 'quotationType'),
            salesChannel:                self::strOrNull($data, 'salesChannel'),
            commission:                  self::strOrNull($data, 'commission'),
            commercialLanguage:          self::strOrNull($data, 'commercialLanguage'),
            currencyConversionRate:      self::strOrNull($data, 'currencyConversionRate'),
            currencyConversionDate:      self::intOrNull($data, 'currencyConversionDate'),
            currencyConversionLocked:    self::bool($data, 'currencyConversionLocked'),
            recordCurrencyId:            self::strOrNull($data, 'recordCurrencyId'),
            netAmount:                   self::strOrNull($data, 'netAmount'),
            grossAmount:                 self::strOrNull($data, 'grossAmount'),
            netAmountInCompanyCurrency:  self::strOrNull($data, 'netAmountInCompanyCurrency'),
            grossAmountInCompanyCurrency: self::strOrNull($data, 'grossAmountInCompanyCurrency'),
            headerDiscount:              self::strOrNull($data, 'headerDiscount'),
            headerSurcharge:             self::strOrNull($data, 'headerSurcharge'),
            nonStandardTaxId:            self::strOrNull($data, 'nonStandardTaxId'),
            mergedToQuotationId:         self::strOrNull($data, 'mergedToQuotationId'),
            opportunityId:               self::strOrNull($data, 'opportunityId'),
            salesStageId:                self::strOrNull($data, 'salesStageId'),
            salesProbability:            self::int($data, 'salesProbability'),
            expectedSignatureDate:       self::intOrNull($data, 'expectedSignatureDate'),
            requestDate:                 self::intOrNull($data, 'requestDate'),
            validFrom:                   self::intOrNull($data, 'validFrom'),
            validTo:                     self::intOrNull($data, 'validTo'),
            plannedDeliveryDate:         self::intOrNull($data, 'plannedDeliveryDate'),
            plannedShippingDate:         self::intOrNull($data, 'plannedShippingDate'),
            pricingDate:                 self::intOrNull($data, 'pricingDate'),
            servicePeriodFrom:           self::intOrNull($data, 'servicePeriodFrom'),
            servicePeriodTo:             self::intOrNull($data, 'servicePeriodTo'),
            disableRecordEmailingRule:   self::bool($data, 'disableRecordEmailingRule'),
            factoring:                   self::bool($data, 'factoring'),
            sentToRecipient:             self::bool($data, 'sentToRecipient'),
            template:                    self::bool($data, 'template'),
            invoiceRecipientId:          self::strOrNull($data, 'invoiceRecipientId'),
            defaultShippingCarrierId:    self::strOrNull($data, 'defaultShippingCarrierId'),
            paymentMethodId:             self::strOrNull($data, 'paymentMethodId'),
            shipmentMethodId:            self::strOrNull($data, 'shipmentMethodId'),
            termOfPaymentId:             self::strOrNull($data, 'termOfPaymentId'),
            warehouseId:                 self::strOrNull($data, 'warehouseId'),
            rejectionReason:             self::strOrNull($data, 'rejectionReason'),
            publicLink:                  self::strOrNull($data, 'publicLink'),
            recordComment:               self::strOrNull($data, 'recordComment'),
            recordCommentInheritance:    self::bool($data, 'recordCommentInheritance'),
            recordFreeText:              self::strOrNull($data, 'recordFreeText'),
            recordFreeTextInheritance:   self::bool($data, 'recordFreeTextInheritance'),
            recordOpening:               self::strOrNull($data, 'recordOpening'),
            recordOpeningInheritance:    self::bool($data, 'recordOpeningInheritance'),
            deliveryAddress:             $deliveryAddress,
            invoiceAddress:              $invoiceAddress,
            recordAddress:               $recordAddress,
            quotationItems:              array_map(
                static fn(array $item) => QuotationItemDTO::fromArray($item),
                self::arr($data, 'quotationItems'),
            ),
            commissionSalesPartners:     array_map(
                static fn(array $item) => CommissionSalesPartnerDTO::fromArray($item),
                self::arr($data, 'commissionSalesPartners'),
            ),
            shippingCostItems:           array_map(
                static fn(array $item) => ShippingCostItemDTO::fromArray($item),
                self::arr($data, 'shippingCostItems'),
            ),
            statusHistory:               array_map(
                static fn(array $item) => StatusHistoryDTO::fromArray($item),
                self::arr($data, 'statusHistory'),
            ),
            customAttributes:            array_map(
                static fn(array $item) => CustomAttributeDTO::fromArray($item),
                self::arr($data, 'customAttributes'),
            ),
            salesStageHistory:           self::arr($data, 'salesStageHistory'),
            tags:                        self::arr($data, 'tags'),
            dispatchCountryCode:         self::strOrNull($data, 'dispatchCountryCode'),
            deliveryEmailAddresses:      isset($data['deliveryEmailAddresses']) && is_array($data['deliveryEmailAddresses'])
                                             ? EmailAddressesDTO::fromArray($data['deliveryEmailAddresses'])
                                             : null,
            salesInvoiceEmailAddresses:  isset($data['salesInvoiceEmailAddresses']) && is_array($data['salesInvoiceEmailAddresses'])
                                             ? EmailAddressesDTO::fromArray($data['salesInvoiceEmailAddresses'])
                                             : null,
            recordEmailAddresses:        isset($data['recordEmailAddresses']) && is_array($data['recordEmailAddresses'])
                                             ? EmailAddressesDTO::fromArray($data['recordEmailAddresses'])
                                             : null,
            salesOrderEmailAddresses:    isset($data['salesOrderEmailAddresses']) && is_array($data['salesOrderEmailAddresses'])
                                             ? EmailAddressesDTO::fromArray($data['salesOrderEmailAddresses'])
                                             : null,
            cost:                                              self::strOrNull($data, 'cost'),
            vatAmount:                                         self::strOrNull($data, 'vatAmount'),
            vatAmountInCompanyCurrency:                        self::strOrNull($data, 'vatAmountInCompanyCurrency'),
            netAmountWithoutShippingCosts:                     self::strOrNull($data, 'netAmountWithoutShippingCosts'),
            netAmountWithoutShippingCostsInCompanyCurrency:    self::strOrNull($data, 'netAmountWithoutShippingCostsInCompanyCurrency'),
            grossAmountWithoutShippingCosts:                   self::strOrNull($data, 'grossAmountWithoutShippingCosts'),
            grossAmountWithoutShippingCostsInCompanyCurrency:  self::strOrNull($data, 'grossAmountWithoutShippingCostsInCompanyCurrency'),
            lastStatusChangeUserId:                            self::strOrNull($data, 'lastStatusChangeUserId'),
            templateLabel:                                     self::strOrNull($data, 'templateLabel'),
            taskTemplateId:                                    self::strOrNull($data, 'taskTemplateId'),
            followupType:                                      self::strOrNull($data, 'followupType'),
            followupAutomaticInquire:                          self::bool($data, 'followupAutomaticInquire'),
            followupCompleted:                                 self::bool($data, 'followupCompleted'),
            internalReminder:                                  self::bool($data, 'internalReminder'),
            dateReminder:                                      self::intOrNull($data, 'dateReminder'),
            reminderCalculationType:                           self::strOrNull($data, 'reminderCalculationType'),
            reminderDateCalculationQuantity:                   self::intOrNull($data, 'reminderDateCalculationQuantity'),
            reminderDateCalculationUnit:                       self::strOrNull($data, 'reminderDateCalculationUnit'),
            reminderSendType:                                  self::strOrNull($data, 'reminderSendType'),
            ccMailReminder:                                    self::strOrNull($data, 'ccMailReminder'),
            ccUserReminder:                                    self::arr($data, 'ccUserReminder'),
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
     * Returns the quotation date as a DateTimeImmutable object in UTC.
     */
    public function getQuotationDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['quotationDate' => $this->quotationDate], 'quotationDate');
    }

    /**
     * Returns the validity start date as a DateTimeImmutable object in UTC, or null if not set.
     */
    public function getValidFrom(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validFrom' => $this->validFrom], 'validFrom');
    }

    /**
     * Returns the validity end date as a DateTimeImmutable object in UTC, or null if not set.
     */
    public function getValidTo(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validTo' => $this->validTo], 'validTo');
    }

    /**
     * Returns the planned delivery date as a DateTimeImmutable object in UTC.
     */
    public function getPlannedDeliveryDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['plannedDeliveryDate' => $this->plannedDeliveryDate], 'plannedDeliveryDate');
    }
    /**
     * Returns the follow-up reminder date as a DateTimeImmutable object in UTC, or null if not set.
     *
     * @since 2.1.0
     */
    public function getDateReminder(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['dateReminder' => $this->dateReminder], 'dateReminder');
    }

    /**
     * Returns the net amount as a float, or null if not set.
     */
    public function getNetAmount(): ?float
    {
        return $this->netAmount !== null ? (float) $this->netAmount : null;
    }

    /**
     * Returns the gross amount as a float, or null if not set.
     */
    public function getGrossAmount(): ?float
    {
        return $this->grossAmount !== null ? (float) $this->grossAmount : null;
    }

    /**
     * Returns true if the quotation has expired (validTo date is in the past).
     *
     * Returns false if no expiry date is set.
     */
    public function isExpired(): bool
    {
        $validTo = $this->getValidTo();

        return $validTo !== null && $validTo < new DateTimeImmutable();
    }
}
