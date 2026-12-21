<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\SalesStageDTO;

/**
 * Resource class for the weclapp `salesStage` entity.
 *
 * The stages of the sales pipeline an opportunity moves through. A short table without the
 * active flag the simple lookup tables carry.
 *
 * Endpoint: /api/v2/salesStage
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\SalesStageDTO>
 */
class SalesStageResource extends AbstractResource
{
    protected string $endpoint = 'salesStage';
    protected string $dtoClass = SalesStageDTO::class;
}
