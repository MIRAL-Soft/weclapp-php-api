<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ArticleSupplySourceDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `articleSupplySource` entity.
 *
 * What a supplier offers: their own number for an article, their purchase prices and how
 * long they take to deliver.
 *
 * Endpoint: /api/v2/articleSupplySource
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ArticleSupplySourceDTO>
 */
class ArticleSupplySourceResource extends AbstractResource
{
    protected string $endpoint = 'articleSupplySource';
    protected string $dtoClass = ArticleSupplySourceDTO::class;

    /**
     * Everything one supplier offers.
     *
     * @return list<ArticleSupplySourceDTO>
     *
     * @throws WeclappApiException
     */
    public function findBySupplierId(string $supplierId): array
    {
        /** @var list<ArticleSupplySourceDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('supplierId', $supplierId));
    }

    /**
     * Every supply source carrying one supplier article number.
     *
     * A list, because the number is not unique: several suppliers may use the same one. Compare
     * $supplierId to pick the right entry.
     *
     * @return list<ArticleSupplySourceDTO>
     *
     * @throws WeclappApiException
     */
    public function findByArticleNumber(string $articleNumber): array
    {
        /** @var list<ArticleSupplySourceDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('articleNumber', $articleNumber));
    }
}
