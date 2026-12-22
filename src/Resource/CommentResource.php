<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CommentDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Util\ResponseParser;

/**
 * Resource class for the weclapp `comment` entity.
 *
 * A comment on a record.
 *
 * Records can only be listed for the entity they belong to: without entityName and entityId the API
 * answers HTTP 400, to list() and count() as well. Use findByEntity().
 *
 * No comment was found on the records sampled in the reference tenant; the mapping comes from the
 * specification alone.
 *
 * Endpoint: /api/v2/comment
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CommentDTO>
 */
class CommentResource extends AbstractResource
{
    protected string $endpoint = 'comment';
    protected string $dtoClass = CommentDTO::class;

    /**
     * Everything attached to one record.
     *
     * @param string $entityId   ID of the record.
     * @param string $entityName Entity name of the record, e.g. "salesInvoice" or "party".
     *
     * @return list<CommentDTO>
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
                $all[] = CommentDTO::fromArray($row);
            }
            $page++;
        } while (count($rows) >= $pageSize);

        return $all;
    }
}
