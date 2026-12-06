<?php

declare(strict_types=1);

namespace App\Repositories\V1;

use App\Contracts\Repositories\V1\OptionRepositoryInterface;
use App\Models\Option;

class OptionRepository implements OptionRepositoryInterface
{
    public function save(Option $model): Option
    {
        $model->save();

        return $model;
    }
}
