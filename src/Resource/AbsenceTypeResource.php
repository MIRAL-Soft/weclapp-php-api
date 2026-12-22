<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\AbsenceTypeDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `absenceType` entity.
 *
 * A kind of absence, such as leave or sickness, and how it counts.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/absenceType
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\AbsenceTypeDTO>
 */
class AbsenceTypeResource extends AbstractResource
{
    protected string $endpoint = 'absenceType';
    protected string $dtoClass = AbsenceTypeDTO::class;

    /**
     * The absence types that are marked active.
     *
     * @return list<AbsenceTypeDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<AbsenceTypeDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('active', 'true'));
    }
}
