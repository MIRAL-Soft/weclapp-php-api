<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\SalesTeamDTO;

/**
 * Resource class for the weclapp `salesTeam` entity.
 *
 * A named team of users in sales.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * Endpoint: /api/v2/salesTeam
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\SalesTeamDTO>
 */
class SalesTeamResource extends AbstractResource
{
    protected string $endpoint = 'salesTeam';
    protected string $dtoClass = SalesTeamDTO::class;
}
