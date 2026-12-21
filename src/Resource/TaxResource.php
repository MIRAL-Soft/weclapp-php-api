<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TaxDTO;

/**
 * Resource class for the weclapp `tax` entity.
 *
 * A tax rate with the ledger accounts it posts to.
 *
 * Endpoint: /api/v2/tax
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TaxDTO>
 */
class TaxResource extends AbstractResource
{
    protected string $endpoint = 'tax';
    protected string $dtoClass = TaxDTO::class;
}
