<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CustomerLeadLossReasonDTO;

/**
 * Resource class for the weclapp `customerLeadLossReason` lookup table.
 *
 * Why a lead was given up, for example "Price".
 *
 * Endpoint: /api/v2/customerLeadLossReason
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\CustomerLeadLossReasonDTO>
 */
class CustomerLeadLossReasonResource extends AbstractLookupResource
{
    protected string $endpoint = 'customerLeadLossReason';
    protected string $dtoClass = CustomerLeadLossReasonDTO::class;
}
