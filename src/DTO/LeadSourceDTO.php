<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * Where a lead came from, such as a trade fair or a web form.
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/leadSource
 *
 * @see \miralsoft\weclapp\api\Resource\LeadSourceResource
 */
final class LeadSourceDTO extends AbstractLookupDTO
{
}
