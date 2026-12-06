<?php

declare(strict_types=1);

namespace App\Swagger\V1\Quiz;

use OpenApi\Attributes as OA;

#[\Attribute(\Attribute::TARGET_METHOD)]
class StoreQuizSwagger extends OA\Post
{
    public function __construct()
    {
        parent::__construct(
            path: '/api/v1/quizzes',
            operationId: 'v1StoreQuiz',
            summary: 'Create an immutable quiz (administrator only)',
            tags: ['Quiz'],
            security: [['bearerAuth' => []]],
            requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/CreateQuiz', example: ['title' => 'AI fundamentals', 'questions' => [['text' => 'What reduces overfitting?', 'explanation' => 'Regularization limits model complexity.', 'options' => [['text' => 'Regularization', 'is_correct' => true], ['text' => 'Memorizing training data', 'is_correct' => false]]]]])),
            responses: [new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/QuizResponse')), new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/Error')), new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')), new OA\Response(response: 429, description: 'Too many requests', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]);
    }
}
