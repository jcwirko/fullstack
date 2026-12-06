<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Factories\V1\QuizFactory;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\PaginationRequest;
use App\Http\Requests\V1\StoreQuizRequest;
use App\Http\Resources\V1\QuizResource;
use App\Models\Quiz;
use App\Services\V1\QuizService;
use App\Swagger\V1\Quiz\IndexQuizSwagger;
use App\Swagger\V1\Quiz\ShowQuizSwagger;
use App\Swagger\V1\Quiz\StoreQuizSwagger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class QuizController extends Controller
{
    public function __construct(private readonly QuizRepositoryInterface $quizzes) {}

    #[IndexQuizSwagger]
    public function index(PaginationRequest $request): AnonymousResourceCollection
    {
        return QuizResource::collection($this->quizzes->paginate((int) $request->validated('per_page', 15), (int) $request->validated('page', 1)));
    }

    #[ShowQuizSwagger]
    public function show(Quiz $quiz): QuizResource
    {
        return QuizResource::make($this->quizzes->detail($quiz));
    }

    #[StoreQuizSwagger]
    public function store(StoreQuizRequest $request, QuizFactory $factory, QuizService $service): JsonResponse
    {
        return QuizResource::make($service->create($factory->make($request->quizData())))->response()->setStatusCode(201);
    }
}
