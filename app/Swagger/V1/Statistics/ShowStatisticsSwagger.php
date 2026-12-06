<?php

declare(strict_types=1);

namespace App\Swagger\V1\Statistics;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class ShowStatisticsSwagger extends OA\Get
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/users/me/statistics',
            operationId: 'v1ShowStatistics',
            summary: 'Aggregate progress for the authenticated user',
            tags: ['Statistics'],
            security: [['bearerAuth' => []]],
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/StatisticsResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
