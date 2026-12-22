<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PaymentRunDTO;

/**
 * Resource class for the weclapp `paymentRun` entity.
 *
 * A payment run with the payments it is made of.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * The specification lists no create operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/paymentRun
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PaymentRunDTO>
 */
class PaymentRunResource extends AbstractResource
{
    protected string $endpoint = 'paymentRun';
    protected string $dtoClass = PaymentRunDTO::class;
}
