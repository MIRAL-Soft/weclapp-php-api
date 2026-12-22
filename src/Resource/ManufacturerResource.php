<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ManufacturerDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `manufacturer` entity.
 *
 * A manufacturer of articles.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * The specification lists no delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/manufacturer
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ManufacturerDTO>
 */
class ManufacturerResource extends AbstractResource
{
    protected string $endpoint = 'manufacturer';
    protected string $dtoClass = ManufacturerDTO::class;

    /**
     * The manufacturers that are marked active.
     *
     * @return list<ManufacturerDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<ManufacturerDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('active', 'true'));
    }

    /**
     * The manufacturer of one name, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByName(string $name): ?ManufacturerDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('name', $name)->pageSize(1));

        /** @var ManufacturerDTO|null */
        return $result->items[0] ?? null;
    }
}
