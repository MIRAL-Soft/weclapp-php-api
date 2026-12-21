<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\RegionDTO;

/**
 * Resource class for the weclapp `region` entity.
 *
 * A sales region a party can be assigned to.
 *
 * Endpoint: /api/v2/region
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\RegionDTO>
 */
class RegionResource extends AbstractResource
{
    protected string $endpoint = 'region';
    protected string $dtoClass = RegionDTO::class;
}
