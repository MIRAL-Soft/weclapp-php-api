<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CurrencyDTO;

/**
 * Resource class for the weclapp `currency` entity.
 *
 * A currency the tenant can invoice and purchase in.
 *
 * Endpoint: /api/v2/currency
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CurrencyDTO>
 */
class CurrencyResource extends AbstractResource
{
    protected string $endpoint = 'currency';
    protected string $dtoClass = CurrencyDTO::class;
}
