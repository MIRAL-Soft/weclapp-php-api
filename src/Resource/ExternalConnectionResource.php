<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ExternalConnectionDTO;

/**
 * Resource class for the weclapp `externalConnection` entity.
 *
 * A connection to an outside system, such as a web shop.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/externalConnection
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ExternalConnectionDTO>
 */
class ExternalConnectionResource extends AbstractResource
{
    protected string $endpoint = 'externalConnection';
    protected string $dtoClass = ExternalConnectionDTO::class;
}
