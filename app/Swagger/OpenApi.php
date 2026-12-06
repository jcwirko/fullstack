<?php

declare(strict_types=1);

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(version: '1.0.0', description: 'Quiz API. Log in with admin@example.com or user@example.com and password: password. Copy data.token into Authorize. All application endpoints use /api/v1. Result emails are simulated in the application log.', title: 'AI Quiz API')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer')]
class OpenApi {}
