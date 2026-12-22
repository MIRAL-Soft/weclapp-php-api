<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CampaignParticipantDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `campaignParticipant` entity.
 *
 * The link between a campaign and one party.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/campaignParticipant
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CampaignParticipantDTO>
 */
class CampaignParticipantResource extends AbstractResource
{
    protected string $endpoint = 'campaignParticipant';
    protected string $dtoClass = CampaignParticipantDTO::class;

    /**
     * Every participant of one campaign.
     *
     * @return list<CampaignParticipantDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCampaignId(string $campaignId): array
    {
        /** @var list<CampaignParticipantDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('campaignId', $campaignId));
    }
}
