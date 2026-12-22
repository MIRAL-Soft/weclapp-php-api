<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;
use miralsoft\weclapp\api\Util\ResponseParser;

/**
 * findByEntity() for entities the API lists only for the record they belong to.
 *
 * Without entityName and entityId these endpoints answer HTTP 400. The two are plain parameters
 * rather than filters, so they cannot be set through a QueryBuilder.
 *
 * To be used in a subclass of {@see AbstractResource}.
 *
 * @template T of \miralsoft\weclapp\api\DTO\AbstractDTO
 */
trait FindsByEntity
{
    /**
     * Everything attached to one record. All pages are read.
     *
     * @param string            $entityId   ID of the record.
     * @param string            $entityName Entity name of the record, e.g. "salesInvoice" or "party".
     * @param QueryBuilder|null $extra      Optional further filters and sort order. Page and pageSize
     *                                      are managed internally.
     *
     * @return list<T>
     *
     * @throws WeclappApiException
     */
    public function findByEntity(string $entityId, string $entityName, ?QueryBuilder $extra = null): array
    {
        $all      = [];
        $page     = 1;
        $pageSize = 100;
        $entity   = http_build_query(['entityId' => $entityId, 'entityName' => $entityName]);
        $query    = clone ($extra ?? QueryBuilder::new());
        $query->pageSize($pageSize);

        do {
            $queryString = '?' . $entity . '&' . ltrim($query->page($page)->build(), '?');
            $rows        = ResponseParser::extractList(
                $this->rateLimiter->execute(fn () => $this->http->get($this->endpoint, $queryString))
            );

            foreach ($rows as $row) {
                $all[] = ($this->dtoClass)::fromArray($row);
            }
            $page++;
        } while (count($rows) >= $pageSize);

        return $all;
    }
}
