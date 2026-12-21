<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CashAccountDTO;

/**
 * Resource class for the weclapp `cashAccount` entity.
 *
 * The tenant's cash registers. A register is divided into sheets, and the movements
 * hang off the sheets.
 *
 * Endpoint: /api/v2/cashAccount
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CashAccountDTO>
 */
class CashAccountResource extends AbstractResource
{
    protected string $endpoint = 'cashAccount';
    protected string $dtoClass = CashAccountDTO::class;
}
