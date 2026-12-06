<?php

declare(strict_types=1);

namespace App\Swagger\V1\Quiz;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class ShowQuizSwagger extends OA\Get
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/quizzes/{quiz}',
            operationId: 'v1ShowQuiz',
            summary: 'Retrieve safe questions and options',
            tags: ['Quiz'],
            security: [['bearerAuth' => []]],
            parameters: [new OA\Parameter(name: 'quiz', in: 'path', required: true, schema: new OA\Schema(type: 'integer', minimum: 1))],
            responses: [new OA\Response(response: 200, description: 'Success', content: new OA\JsonContent(ref: '#/components/schemas/QuizResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 404, description: 'Resource not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
