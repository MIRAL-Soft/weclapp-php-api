<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\Client\HttpClient;
use miralsoft\weclapp\api\Client\RateLimiter;
use miralsoft\weclapp\api\DTO\SalesChannelDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Util\ResponseParser;

/**
 * Resource class for the weclapp `salesChannel` entity.
 *
 * Deliberately not an AbstractResource: the API offers no list, no count and no access by ID here,
 * only the channels that are switched on, so the inherited methods would all fail.
 *
 * Endpoint: /api/v2/salesChannel/activeSalesChannels
 */
class SalesChannelResource
{
    public function __construct(
        private readonly HttpClient $http,
        private readonly RateLimiter $rateLimiter,
    ) {
    }

    /**
     * The sales channels the tenant has switched on.
     *
     * @return list<SalesChannelDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        $rows = ResponseParser::extractList(
            $this->rateLimiter->execute(fn () => $this->http->get('salesChannel/activeSalesChannels'))
        );

        return array_values(array_map(
            static fn(array $row): SalesChannelDTO => SalesChannelDTO::fromArray($row),
            $rows,
        ));
    }

    /**
     * The active channels as a key to name map, for resolving the salesChannel other records carry.
     *
     * @return array<string, string>
     *
     * @throws WeclappApiException
     */
    public function asMap(): array
    {
        $map = [];
        foreach ($this->findActive() as $channel) {
            $map[$channel->key] = $channel->name ?? $channel->key;
        }

        return $map;
    }
}
