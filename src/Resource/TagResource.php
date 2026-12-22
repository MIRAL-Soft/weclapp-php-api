<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TagDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `tag` entity.
 *
 * A tag that can be put on records.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/tag
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TagDTO>
 */
class TagResource extends AbstractResource
{
    protected string $endpoint = 'tag';
    protected string $dtoClass = TagDTO::class;

    /**
     * The tag of one name, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByName(string $name): ?TagDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('name', $name)->pageSize(1));

        /** @var TagDTO|null */
        return $result->items[0] ?? null;
    }
}
