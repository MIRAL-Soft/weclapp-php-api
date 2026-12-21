<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * A rating that expresses how promising a lead is.
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/leadRating
 *
 * @see \miralsoft\weclapp\api\Resource\LeadRatingResource
 */
final class LeadRatingDTO extends AbstractLookupDTO
{
}
