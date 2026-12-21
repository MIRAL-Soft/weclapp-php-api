<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\LeadSourceDTO;

/**
 * Resource class for the weclapp `leadSource` lookup table.
 *
 * Where a lead came from, such as a trade fair or a web form.
 *
 * Endpoint: /api/v2/leadSource
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\LeadSourceDTO>
 */
class LeadSourceResource extends AbstractLookupResource
{
    protected string $endpoint = 'leadSource';
    protected string $dtoClass = LeadSourceDTO::class;
}
