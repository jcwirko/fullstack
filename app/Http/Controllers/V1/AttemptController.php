<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Contracts\Repositories\V1\AttemptRepositoryInterface;
use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Factories\V1\AttemptFactory;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\PaginationRequest;
use App\Http\Requests\V1\ShowAttemptRequest;
use App\Http\Resources\V1\AttemptResource;
use App\Http\Resources\V1\AttemptSummaryResource;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Swagger\V1\Attempt\IndexAttemptSwagger;
use App\Swagger\V1\Attempt\ShowAttemptSwagger;
use App\Swagger\V1\Attempt\StoreAttemptSwagger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttemptController extends Controller
{
    public function __construct(private readonly AttemptRepositoryInterface $attempts) {}

    #[IndexAttemptSwagger]
    public function index(PaginationRequest $request): AnonymousResourceCollection
    {
        return AttemptSummaryResource::collection($this->attempts->history($request->user(), (int) $request->validated('per_page', 15), (int) $request->validated('page', 1)));
    }

    #[ShowAttemptSwagger]
    public function show(ShowAttemptRequest $request, Attempt $attempt): AttemptResource
    {
        return AttemptResource::make($this->attempts->detail($attempt));
    }

    #[StoreAttemptSwagger]
    public function store(Request $request, Quiz $quiz, AttemptFactory $factory, QuizRepositoryInterface $quizzes): JsonResponse
    {
        return AttemptResource::make($this->attempts->detail($this->attempts->save($factory->make($quizzes->detail($quiz), $request->user()))))->response()->setStatusCode(201);
    }
}
