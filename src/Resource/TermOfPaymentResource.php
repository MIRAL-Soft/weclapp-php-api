<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TermOfPaymentDTO;

/**
 * Resource class for the weclapp `termOfPayment` entity.
 *
 * A payment term: when a document falls due and what discount applies.
 *
 * Endpoint: /api/v2/termOfPayment
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TermOfPaymentDTO>
 */
class TermOfPaymentResource extends AbstractResource
{
    protected string $endpoint = 'termOfPayment';
    protected string $dtoClass = TermOfPaymentDTO::class;
}
