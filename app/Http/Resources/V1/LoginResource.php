<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    /** @var array{token:string,user:User} */
    public $resource;

    /** @return array<string,mixed> */
    public function toArray(Request $request): array
    {
        return ['token' => $this->resource['token'], 'token_type' => 'Bearer', 'user' => ['id' => $this->resource['user']->id, 'name' => $this->resource['user']->name, 'email' => $this->resource['user']->email, 'is_admin' => $this->resource['user']->is_admin]];
    }
}
