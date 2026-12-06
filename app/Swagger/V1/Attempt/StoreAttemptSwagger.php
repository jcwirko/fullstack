<?php

declare(strict_types=1);

namespace App\Swagger\V1\Attempt;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class StoreAttemptSwagger extends OA\Post
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/quizzes/{quiz}/attempts',
            operationId: 'v1StoreAttempt',
            summary: 'Start a new attempt; retakes preserve history',
            tags: ['Attempt'],
            security: [['bearerAuth' => []]],
            parameters: [new OA\Parameter(name: 'quiz', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
            responses: [new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/AttemptResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 404, description: 'Resource not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
