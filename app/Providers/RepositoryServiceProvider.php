<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Repositories\V1\AttemptAnswerRepositoryInterface;
use App\Contracts\Repositories\V1\AttemptRepositoryInterface;
use App\Contracts\Repositories\V1\OptionRepositoryInterface;
use App\Contracts\Repositories\V1\QuestionRepositoryInterface;
use App\Contracts\Repositories\V1\QuizRepositoryInterface;
use App\Contracts\Repositories\V1\QuizResultNotificationRepositoryInterface;
use App\Contracts\Repositories\V1\UserRepositoryInterface;
use App\Repositories\V1\AttemptAnswerRepository;
use App\Repositories\V1\AttemptRepository;
use App\Repositories\V1\OptionRepository;
use App\Repositories\V1\QuestionRepository;
use App\Repositories\V1\QuizRepository;
use App\Repositories\V1\QuizResultNotificationRepository;
use App\Repositories\V1\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /** @var array<class-string,class-string> */
    public array $bindings = [
        QuizRepositoryInterface::class => QuizRepository::class,
        QuestionRepositoryInterface::class => QuestionRepository::class,
        OptionRepositoryInterface::class => OptionRepository::class,
        AttemptAnswerRepositoryInterface::class => AttemptAnswerRepository::class,
        AttemptRepositoryInterface::class => AttemptRepository::class,
        QuizResultNotificationRepositoryInterface::class => QuizResultNotificationRepository::class,
        UserRepositoryInterface::class => UserRepository::class,
    ];
}
