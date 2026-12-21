<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ShippingCarrierDTO;

/**
 * Resource class for the weclapp `shippingCarrier` entity.
 *
 * A carrier with its parcel defaults and tracking configuration.
 *
 * Endpoint: /api/v2/shippingCarrier
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ShippingCarrierDTO>
 */
class ShippingCarrierResource extends AbstractResource
{
    protected string $endpoint = 'shippingCarrier';
    protected string $dtoClass = ShippingCarrierDTO::class;
}
