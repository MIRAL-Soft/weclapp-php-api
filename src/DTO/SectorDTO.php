<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * The industry sector a party belongs to.
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/sector
 *
 * @see \miralsoft\weclapp\api\Resource\SectorResource
 */
final class SectorDTO extends AbstractLookupDTO
{
}
