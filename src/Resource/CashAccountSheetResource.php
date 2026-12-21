<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CashAccountSheetDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `cashAccountSheet` entity.
 *
 * One sheet of a cash register, carrying the cash count that closed it.
 *
 * Endpoint: /api/v2/cashAccountSheet
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CashAccountSheetDTO>
 */
class CashAccountSheetResource extends AbstractResource
{
    protected string $endpoint = 'cashAccountSheet';
    protected string $dtoClass = CashAccountSheetDTO::class;

    /**
     * Every sheet of one register, newest first.
     *
     * @return list<CashAccountSheetDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCashAccountId(string $cashAccountId): array
    {
        /** @var list<CashAccountSheetDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('cashAccountId', $cashAccountId)->sort('sheetNumber', 'desc')
        );
    }

    /**
     * The sheets that are still open, which in a tidy register is one.
     *
     * @return list<CashAccountSheetDTO>
     *
     * @throws WeclappApiException
     */
    public function findOpen(): array
    {
        /** @var list<CashAccountSheetDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('closed', 'false'));
    }
}
