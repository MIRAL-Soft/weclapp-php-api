<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * Why a lead was given up, for example "Price".
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/customerLeadLossReason
 *
 * @see \miralsoft\weclapp\api\Resource\CustomerLeadLossReasonResource
 */
final class CustomerLeadLossReasonDTO extends AbstractLookupDTO
{
}
