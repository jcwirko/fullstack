<?php

declare(strict_types=1);

namespace App\Swagger\V1\Session;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class DestroySessionSwagger extends OA\Post
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/logout',
            operationId: 'v1DestroySession',
            summary: 'Revoke the current Bearer token',
            tags: ['Session'],
            security: [['bearerAuth' => []]],
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
