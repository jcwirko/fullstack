<?php

declare(strict_types=1);

namespace App\Contracts\Repositories\V1;

use App\Models\Option;

interface OptionRepositoryInterface
{
    public function save(Option $model): Option;
}
