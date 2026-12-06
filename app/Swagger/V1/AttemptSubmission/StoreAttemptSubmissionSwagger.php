<?php

declare(strict_types=1);

namespace App\Swagger\V1\AttemptSubmission;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class StoreAttemptSubmissionSwagger extends OA\Post
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/attempts/{attempt}/submit',
            operationId: 'v1StoreAttemptSubmission',
            summary: 'Complete and score an attempt atomically',
            tags: ['Attempts'],
            security: [['bearerAuth' => []]],
            parameters: [new OA\Parameter(name: 'attempt', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
            requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/SubmitAttempt')),
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/AttemptResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 404, description: 'Resource not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 409, description: 'Attempt already submitted', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
