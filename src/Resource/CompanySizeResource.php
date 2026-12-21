<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CompanySizeDTO;

/**
 * Resource class for the weclapp `companySize` lookup table.
 *
 * A size bracket an organisation can be classified into, for segmentation.
 *
 * Endpoint: /api/v2/companySize
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\CompanySizeDTO>
 */
class CompanySizeResource extends AbstractLookupResource
{
    protected string $endpoint = 'companySize';
    protected string $dtoClass = CompanySizeDTO::class;
}
