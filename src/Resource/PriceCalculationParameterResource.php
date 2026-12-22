<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PriceCalculationParameterDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `priceCalculationParameter` entity.
 *
 * The surcharges and margins a sales price is calculated with.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/priceCalculationParameter
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PriceCalculationParameterDTO>
 */
class PriceCalculationParameterResource extends AbstractResource
{
    protected string $endpoint = 'priceCalculationParameter';
    protected string $dtoClass = PriceCalculationParameterDTO::class;

    /**
     * Every parameter set of one article.
     *
     * @return list<PriceCalculationParameterDTO>
     *
     * @throws WeclappApiException
     */
    public function findByArticleId(string $articleId): array
    {
        /** @var list<PriceCalculationParameterDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('articleId', $articleId));
    }
}
