<?php

declare(strict_types=1);

namespace App\Swagger\V1\Session;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class StoreSessionSwagger extends OA\Post
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/login',
            operationId: 'v1StoreSession',
            summary: 'Log in with a demo account',
            tags: ['Session'],
            requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/Login')),
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/LoginResultResponse')), new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
