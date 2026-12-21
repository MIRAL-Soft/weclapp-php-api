<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\FulfillmentProviderDTO;

/**
 * Resource class for the weclapp `fulfillmentProvider` entity.
 *
 * Who picks, packs and ships: the tenant's own warehouse or an outside service.
 *
 * Endpoint: /api/v2/fulfillmentProvider
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\FulfillmentProviderDTO>
 */
class FulfillmentProviderResource extends AbstractResource
{
    protected string $endpoint = 'fulfillmentProvider';
    protected string $dtoClass = FulfillmentProviderDTO::class;
}
