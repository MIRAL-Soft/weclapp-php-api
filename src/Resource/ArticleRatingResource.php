<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ArticleRatingDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `articleRating` lookup table.
 *
 * A grade an article can be given, such as an ABC classification.
 *
 * Endpoint: /api/v2/articleRating
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ArticleRatingDTO>
 */
class ArticleRatingResource extends AbstractResource
{
    protected string $endpoint = 'articleRating';
    protected string $dtoClass = ArticleRatingDTO::class;

    /**
     * All grades that can still be chosen, in the order weclapp sorts them.
     *
     * @return list<ArticleRatingDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<ArticleRatingDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('active', 'true')->sort('positionNumber')
        );
    }

    /**
     * The whole table as an id to name map, for resolving the raw IDs articles carry.
     *
     * Deactivated grades are included: a record graded before a grade was retired still
     * points at it, and a map that left it out would resolve to nothing.
     *
     * PHP turns numeric string keys into integers, so the IDs come back as int when the map is
     * iterated. Looking up by the string ID works as usual; cast to string before passing a key on.
     *
     * @return array<int|string, string>
     *
     * @throws WeclappApiException
     */
    public function asMap(): array
    {
        $map = [];
        foreach ($this->listAll() as $entry) {
            /** @var ArticleRatingDTO $entry */
            $map[$entry->id] = $entry->name;
        }

        return $map;
    }
}
