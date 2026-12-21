<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * A category a customer can be assigned to, for segmentation and reporting.
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/customerCategory
 *
 * @see \miralsoft\weclapp\api\Resource\CustomerCategoryResource
 */
final class CustomerCategoryDTO extends AbstractLookupDTO
{
}
