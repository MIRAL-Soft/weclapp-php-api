<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ShipmentMethodDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `shipmentMethod` entity.
 *
 * A way of shipping.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/shipmentMethod
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ShipmentMethodDTO>
 */
class ShipmentMethodResource extends AbstractResource
{
    protected string $endpoint = 'shipmentMethod';
    protected string $dtoClass = ShipmentMethodDTO::class;

    /**
     * The shipment methods that are marked active.
     *
     * @return list<ShipmentMethodDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<ShipmentMethodDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('active', 'true'));
    }
}
