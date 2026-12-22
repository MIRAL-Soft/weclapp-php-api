<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ArticlePriceDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `articlePrice` entity.
 *
 * The sales prices of articles, reachable on their own rather than only inside the article
 * they belong to. An article carries the same records in ArticleDTO::$articlePrices; reading
 * them here is what makes a price list across articles, or a single price, cheap to fetch.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/articlePrice
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ArticlePriceDTO>
 */
class ArticlePriceResource extends AbstractResource
{
    protected string $endpoint = 'articlePrice';
    protected string $dtoClass = ArticlePriceDTO::class;

    /**
     * Every price entry of one article.
     *
     * An article usually has several: one per currency, per sales channel, per quantity scale
     * and per validity period. They come back in the order weclapp returns them.
     *
     * @return list<ArticlePriceDTO>
     *
     * @throws WeclappApiException
     */
    public function findByArticleId(string $articleId): array
    {
        /** @var list<ArticlePriceDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('articleId', $articleId));
    }
}
