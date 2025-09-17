<?php

namespace App\Application\UseCases\Chat;

use App\Domain\Repositories\ChatRepository;

class DeleteChat
{
    public function __construct(
        private ChatRepository $chatRepository
    ) {}

    public function execute(int $chatId): void
    {
        $this->chatRepository->delete($chatId);
    }
}
