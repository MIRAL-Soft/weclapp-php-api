<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CustomerCategoryDTO;

/**
 * Resource class for the weclapp `customerCategory` lookup table.
 *
 * A category a customer can be assigned to, for segmentation and reporting.
 *
 * Endpoint: /api/v2/customerCategory
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\CustomerCategoryDTO>
 */
class CustomerCategoryResource extends AbstractLookupResource
{
    protected string $endpoint = 'customerCategory';
    protected string $dtoClass = CustomerCategoryDTO::class;
}
