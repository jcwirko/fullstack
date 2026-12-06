<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\SubmitAttemptRequest;
use App\Http\Resources\V1\AttemptResource;
use App\Models\Attempt;
use App\Services\V1\AttemptService;
use App\Services\V1\ResultNotificationService;
use App\Swagger\V1\AttemptSubmission\StoreAttemptSubmissionSwagger;

class AttemptSubmissionController extends Controller
{
    #[StoreAttemptSubmissionSwagger]
    public function store(SubmitAttemptRequest $request, Attempt $attempt, AttemptService $service, ResultNotificationService $notifications): AttemptResource
    {
        $completed = $service->submit($attempt, $request->validated('answers'));
        $notifications->dispatch($completed->notification->id);

        return AttemptResource::make($completed);
    }
}
