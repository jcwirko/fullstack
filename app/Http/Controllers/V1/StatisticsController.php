<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Contracts\Repositories\V1\AttemptRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\StatisticsResource;
use App\Swagger\V1\Statistics\ShowStatisticsSwagger;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    #[ShowStatisticsSwagger]
    public function show(Request $request, AttemptRepositoryInterface $attempts): StatisticsResource
    {
        return StatisticsResource::make($attempts->statistics($request->user()));
    }
}
