<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\FinancialYearDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `financialYear` entity.
 *
 * The tenant's financial years, each carrying its accounting periods.
 *
 * Endpoint: /api/v2/financialYear
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\FinancialYearDTO>
 */
class FinancialYearResource extends AbstractResource
{
    protected string $endpoint = 'financialYear';
    protected string $dtoClass = FinancialYearDTO::class;

    /**
     * The year weclapp currently posts into, or null when no year is marked current.
     *
     * @throws WeclappApiException
     */
    public function findCurrent(): ?FinancialYearDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('status', 'CURRENT')->pageSize(1));

        /** @var FinancialYearDTO|null */
        return $result->items[0] ?? null;
    }
}
