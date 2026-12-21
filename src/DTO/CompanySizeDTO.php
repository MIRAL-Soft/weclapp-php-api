<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * A size bracket an organisation can be classified into, for segmentation.
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/companySize
 *
 * @see \miralsoft\weclapp\api\Resource\CompanySizeResource
 */
final class CompanySizeDTO extends AbstractLookupDTO
{
}
