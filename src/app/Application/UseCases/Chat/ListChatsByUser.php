<?php

namespace App\Application\UseCases\Chat;

use App\Domain\Repositories\ChatRepository;

class ListChatsByUser
{
    public function __construct(
        private ChatRepository $chatRepository
    ) {}

    public function execute(int $userId): array
    {
        return $this->chatRepository->listByUser($userId);
    }
}
