<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\LeadRatingDTO;

/**
 * Resource class for the weclapp `leadRating` lookup table.
 *
 * A rating that expresses how promising a lead is.
 *
 * Endpoint: /api/v2/leadRating
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\LeadRatingDTO>
 */
class LeadRatingResource extends AbstractLookupResource
{
    protected string $endpoint = 'leadRating';
    protected string $dtoClass = LeadRatingDTO::class;
}
