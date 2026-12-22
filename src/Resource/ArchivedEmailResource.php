<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ArchivedEmailDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Util\ResponseParser;

/**
 * Resource class for the weclapp `archivedEmail` entity.
 *
 * An email weclapp has archived against a record.
 *
 * Records can only be listed for the entity they belong to: without entityName and entityId the API
 * answers HTTP 400, to list() and count() as well. Use findByEntity().
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/archivedEmail
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ArchivedEmailDTO>
 */
class ArchivedEmailResource extends AbstractResource
{
    protected string $endpoint = 'archivedEmail';
    protected string $dtoClass = ArchivedEmailDTO::class;

    /**
     * Everything attached to one record.
     *
     * @param string $entityId   ID of the record.
     * @param string $entityName Entity name of the record, e.g. "salesInvoice" or "party".
     *
     * @return list<ArchivedEmailDTO>
     *
     * @throws WeclappApiException
     */
    public function findByEntity(string $entityId, string $entityName): array
    {
        $all      = [];
        $page     = 1;
        $pageSize = 100;

        do {
            $query = '?' . http_build_query([
                'entityId'   => $entityId,
                'entityName' => $entityName,
                'page'       => $page,
                'pageSize'   => $pageSize,
            ]);
            $rows  = ResponseParser::extractList(
                $this->rateLimiter->execute(fn () => $this->http->get($this->endpoint, $query))
            );

            foreach ($rows as $row) {
                $all[] = ArchivedEmailDTO::fromArray($row);
            }
            $page++;
        } while (count($rows) >= $pageSize);

        return $all;
    }
}
