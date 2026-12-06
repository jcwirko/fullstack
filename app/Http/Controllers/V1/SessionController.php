<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\LoginRequest;
use App\Http\Resources\V1\LoginResource;
use App\Http\Resources\V1\MessageResource;
use App\Services\V1\AuthenticationService;
use App\Swagger\V1\Session\DestroySessionSwagger;
use App\Swagger\V1\Session\StoreSessionSwagger;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function __construct(private readonly AuthenticationService $authentication) {}

    #[StoreSessionSwagger]
    public function store(LoginRequest $request): LoginResource
    {
        return LoginResource::make($this->authentication->login($request->validated('email'), $request->validated('password')));
    }

    #[DestroySessionSwagger]
    public function destroy(Request $request): MessageResource
    {
        $this->authentication->logout($request->user());

        return MessageResource::make('Logged out successfully.');
    }
}
