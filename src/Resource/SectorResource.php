<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\SectorDTO;

/**
 * Resource class for the weclapp `sector` lookup table.
 *
 * The industry sector a party belongs to.
 *
 * Endpoint: /api/v2/sector
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\SectorDTO>
 */
class SectorResource extends AbstractLookupResource
{
    protected string $endpoint = 'sector';
    protected string $dtoClass = SectorDTO::class;
}
