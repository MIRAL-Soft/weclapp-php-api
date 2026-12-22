<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A carrier with its parcel defaults and tracking configuration.
 *
 * Endpoint: /api/v2/shippingCarrier
 *
 * Fields marked as not populated in the reference tenant exist in the specification but were
 * absent from every record read while this DTO was written. They are mapped all the same.
 *
 * @see \miralsoft\weclapp\api\Resource\ShippingCarrierResource
 */
final class ShippingCarrierDTO extends AbstractDTO
{
    /**
     * @param string      $id                                Internal weclapp ID (readOnly).
     * @param string      $version                           Optimistic locking version string (readOnly).
     * @param int         $createdDate                       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate                  Last modification timestamp in epoch milliseconds
                                                             (readOnly).
     * @param string      $name                              The carrier as it is shown in the user interface.
     * @param bool        $active                            Whether the carrier can still be chosen.
     * @param int         $positionNumber                    Sort position within the list, ascending.
     * @param string|null $trackingUrl                       URL template for tracking a consignment.
     * @param string|null $shippingServiceProviderType       "STANDARD", "DHL", "SENDCLOUD" or "SHIPCLOUD".
     * @param string|null $ecommerceShippingCarrier          Carrier as named by the e-commerce integration, e.g. "DHL".
                                                             19 values in the schema.
     * @param string|null $internalShippingCarrier           Carrier and service as weclapp names it internally. 80
                                                             values in the schema.
     * @param string|null $shippingCarrierAddition           Addition to the carrier name. Not populated in the
                                                             reference tenant.
     * @param int|null    $shippingLabelsCount               Number of labels printed per consignment.
     * @param int|null    $length                            Default parcel length.
     * @param int|null    $width                             Default parcel width.
     * @param int|null    $height                            Default parcel height.
     * @param string|null $packagingWeight                   Packaging weight as a decimal string. Not populated in the
                                                             reference tenant.
     * @param bool        $saturdayDelivery                  Whether Saturday delivery is booked.
     * @param bool        $dhlGoGreenPlusService             DHL GoGreen Plus service.
     * @param bool        $dhlPostalDeliveredDutyPaidService DHL Postal Delivered Duty Paid service.
     * @param bool        $dhlPremiumInternationalService    DHL Premium International service.
     * @param string|null $cashOnDeliveryBankAccountId       Bank account for cash on delivery. Not populated in the
                                                             reference tenant.
     * @param string|null $cashOnDeliveryCurrencyId          Currency for cash on delivery. Not populated in the
                                                             reference tenant.
     * @param string|null $declaredValueAmount               Declared value as a decimal string. Not populated in the
                                                             reference tenant.
     * @param string|null $declaredValueCurrencyId           Currency of the declared value. Not populated in the
                                                             reference tenant.
     * @param string|null $sendcloudContractId               Sendcloud contract ID. Not populated in the reference
                                                             tenant.
     * @param string|null $sendcloudContractName             Sendcloud contract name. Not populated in the reference
                                                             tenant.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly bool $active,
        public readonly int $positionNumber,
        public readonly ?string $trackingUrl,
        public readonly ?string $shippingServiceProviderType,
        public readonly ?string $ecommerceShippingCarrier,
        public readonly ?string $internalShippingCarrier,
        public readonly ?string $shippingCarrierAddition,
        public readonly ?int $shippingLabelsCount,
        public readonly ?int $length,
        public readonly ?int $width,
        public readonly ?int $height,
        public readonly ?string $packagingWeight,
        public readonly bool $saturdayDelivery,
        public readonly bool $dhlGoGreenPlusService,
        public readonly bool $dhlPostalDeliveredDutyPaidService,
        public readonly bool $dhlPremiumInternationalService,
        public readonly ?string $cashOnDeliveryBankAccountId,
        public readonly ?string $cashOnDeliveryCurrencyId,
        public readonly ?string $declaredValueAmount,
        public readonly ?string $declaredValueCurrencyId,
        public readonly ?string $sendcloudContractId,
        public readonly ?string $sendcloudContractName,
    ) {
    }

    /**
     * Create a ShippingCarrierDTO from a raw weclapp API response array.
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
            name:                              self::str($data, 'name'),
            active:                            self::bool($data, 'active'),
            positionNumber:                    self::int($data, 'positionNumber'),
            trackingUrl:                       self::strOrNull($data, 'trackingUrl'),
            shippingServiceProviderType:       self::strOrNull($data, 'shippingServiceProviderType'),
            ecommerceShippingCarrier:          self::strOrNull($data, 'ecommerceShippingCarrier'),
            internalShippingCarrier:           self::strOrNull($data, 'internalShippingCarrier'),
            shippingCarrierAddition:           self::strOrNull($data, 'shippingCarrierAddition'),
            shippingLabelsCount:               self::intOrNull($data, 'shippingLabelsCount'),
            length:                            self::intOrNull($data, 'length'),
            width:                             self::intOrNull($data, 'width'),
            height:                            self::intOrNull($data, 'height'),
            packagingWeight:                   self::strOrNull($data, 'packagingWeight'),
            saturdayDelivery:                  self::bool($data, 'saturdayDelivery'),
            dhlGoGreenPlusService:             self::bool($data, 'dhlGoGreenPlusService'),
            dhlPostalDeliveredDutyPaidService: self::bool($data, 'dhlPostalDeliveredDutyPaidService'),
            dhlPremiumInternationalService:    self::bool($data, 'dhlPremiumInternationalService'),
            cashOnDeliveryBankAccountId:       self::strOrNull($data, 'cashOnDeliveryBankAccountId'),
            cashOnDeliveryCurrencyId:          self::strOrNull($data, 'cashOnDeliveryCurrencyId'),
            declaredValueAmount:               self::strOrNull($data, 'declaredValueAmount'),
            declaredValueCurrencyId:           self::strOrNull($data, 'declaredValueCurrencyId'),
            sendcloudContractId:               self::strOrNull($data, 'sendcloudContractId'),
            sendcloudContractName:             self::strOrNull($data, 'sendcloudContractName'),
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
