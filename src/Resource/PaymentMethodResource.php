<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PaymentMethodDTO;

/**
 * Resource class for the weclapp `paymentMethod` entity.
 *
 * A way a document can be paid, with its discount and posting rules.
 *
 * Endpoint: /api/v2/paymentMethod
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PaymentMethodDTO>
 */
class PaymentMethodResource extends AbstractResource
{
    protected string $endpoint = 'paymentMethod';
    protected string $dtoClass = PaymentMethodDTO::class;
}
