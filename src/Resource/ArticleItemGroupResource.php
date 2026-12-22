<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ArticleItemGroupDTO;

/**
 * Resource class for the weclapp `articleItemGroup` entity.
 *
 * A named set of articles with quantities.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * Endpoint: /api/v2/articleItemGroup
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ArticleItemGroupDTO>
 */
class ArticleItemGroupResource extends AbstractResource
{
    protected string $endpoint = 'articleItemGroup';
    protected string $dtoClass = ArticleItemGroupDTO::class;
}
