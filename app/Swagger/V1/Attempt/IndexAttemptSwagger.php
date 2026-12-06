<?php

declare(strict_types=1);

namespace App\Swagger\V1\Attempt;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class IndexAttemptSwagger extends OA\Get
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/users/me/attempts',
            operationId: 'v1IndexAttempt',
            summary: 'Browse own attempt history, newest first',
            tags: ['Attempt'],
            security: [['bearerAuth' => []]],
            parameters: [new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)), new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15))],
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/AttemptSummaryPage')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
