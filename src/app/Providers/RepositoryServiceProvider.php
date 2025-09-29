<?php

namespace App\Providers;

use App\Domain\Repositories\ChatRepository;
use App\Domain\Repositories\MessageRepository;
use App\Domain\Repositories\TestimonialRepository;
use App\Domain\Repositories\UserRepository;
use App\Infrastructure\Persistence\EloquentChatRepository;
use App\Infrastructure\Persistence\EloquentMessageRepository;
use App\Infrastructure\Persistence\EloquentTestimonialRepository;
use App\Infrastructure\Persistence\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(MessageRepository::class, EloquentMessageRepository::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(ChatRepository::class, EloquentChatRepository::class);
        $this->app->bind(TestimonialRepository::class, EloquentTestimonialRepository::class);
    }
}
