<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CashAccountTransactionDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `cashAccountTransaction` entity.
 *
 * The movements booked on a cash register sheet.
 *
 * The specification lists no update operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/cashAccountTransaction
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CashAccountTransactionDTO>
 */
class CashAccountTransactionResource extends AbstractResource
{
    protected string $endpoint = 'cashAccountTransaction';
    protected string $dtoClass = CashAccountTransactionDTO::class;

    /**
     * Every movement booked on one sheet, newest first.
     *
     * @return list<CashAccountTransactionDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCashAccountSheetId(string $cashAccountSheetId): array
    {
        /** @var list<CashAccountTransactionDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('cashAccountSheetId', $cashAccountSheetId)->sort('effectiveDate', 'desc')
        );
    }
}
