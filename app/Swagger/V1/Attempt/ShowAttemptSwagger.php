<?php

declare(strict_types=1);

namespace App\Swagger\V1\Attempt;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class ShowAttemptSwagger extends OA\Get
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/attempts/{attempt}',
            operationId: 'v1ShowAttempt',
            summary: 'View own attempt; answer key appears only after completion',
            tags: ['Attempt'],
            security: [['bearerAuth' => []]],
            parameters: [new OA\Parameter(name: 'attempt', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/AttemptResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 404, description: 'Resource not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
