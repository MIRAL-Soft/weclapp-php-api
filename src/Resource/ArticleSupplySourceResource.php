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
     * The supply source carrying one supplier article number, or null when there is none.
     *
     * Nothing in the API says the number is unique. Where several supply sources carry the same
     * one, this returns whichever weclapp lists first.
     *
     * @throws WeclappApiException
     */
    public function findByArticleNumber(string $articleNumber): ?ArticleSupplySourceDTO
    {
        $result = $this->list(
            QueryBuilder::new()->filterEq('articleNumber', $articleNumber)->pageSize(1)
        );

        /** @var ArticleSupplySourceDTO|null */
        return $result->items[0] ?? null;
    }
}
