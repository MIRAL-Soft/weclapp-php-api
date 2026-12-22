<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\RemotePrintJobDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `remotePrintJob` entity.
 *
 * A document sent to a printer through weclapp OS.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/remotePrintJob
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\RemotePrintJobDTO>
 */
class RemotePrintJobResource extends AbstractResource
{
    protected string $endpoint = 'remotePrintJob';
    protected string $dtoClass = RemotePrintJobDTO::class;

    /**
     * Every print job in one state, e.g. "NEW" or "PRINTED".
     *
     * @return list<RemotePrintJobDTO>
     *
     * @throws WeclappApiException
     */
    public function findByStatus(string $status): array
    {
        /** @var list<RemotePrintJobDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('printStatus', $status));
    }
}
