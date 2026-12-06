<?php

declare(strict_types=1);

namespace App\Console\Commands\V1;

use App\Services\V1\ResultNotificationService;
use Illuminate\Console\Command;

class RedispatchQuizResults extends Command
{
    protected $signature = 'quiz:redispatch-results';

    protected $description = 'Redispatch pending, failed or stale quiz result notifications';

    public function handle(ResultNotificationService $notifications): int
    {
        $this->info('Dispatched '.$notifications->recover().' result notifications.');

        return self::SUCCESS;
    }
}
