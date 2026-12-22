<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CampaignDTO;

/**
 * Resource class for the weclapp `campaign` entity.
 *
 * A marketing campaign, with what it is expected to cost and bring in.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * Endpoint: /api/v2/campaign
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CampaignDTO>
 */
class CampaignResource extends AbstractResource
{
    protected string $endpoint = 'campaign';
    protected string $dtoClass = CampaignDTO::class;
}
