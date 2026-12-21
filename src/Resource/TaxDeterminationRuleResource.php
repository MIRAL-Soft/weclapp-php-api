<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TaxDeterminationRuleDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `taxDeterminationRule` entity.
 *
 * The rules that decide which tax rate a record gets. Every rule belongs to one side of the
 * business, and the two sets are read separately far more often than together.
 *
 * Endpoint: /api/v2/taxDeterminationRule
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TaxDeterminationRuleDTO>
 */
class TaxDeterminationRuleResource extends AbstractResource
{
    protected string $endpoint = 'taxDeterminationRule';
    protected string $dtoClass = TaxDeterminationRuleDTO::class;

    /**
     * The rules that apply on the sales side.
     *
     * @return list<TaxDeterminationRuleDTO>
     *
     * @throws WeclappApiException
     */
    public function findForSales(): array
    {
        /** @var list<TaxDeterminationRuleDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('sales', 'true'));
    }

    /**
     * The rules that apply on the purchasing side.
     *
     * @return list<TaxDeterminationRuleDTO>
     *
     * @throws WeclappApiException
     */
    public function findForPurchasing(): array
    {
        /** @var list<TaxDeterminationRuleDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('sales', 'false'));
    }
}
