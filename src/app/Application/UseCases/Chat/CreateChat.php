<?php

namespace App\Application\UseCases\Chat;

use App\Domain\Entities\Chat;
use App\Domain\Repositories\ChatRepository;

class CreateChat
{
    public function __construct(
        private ChatRepository $chatRepository
    ) {}

    public function execute(
        int $createdBy,
        string $type = 'private',
        ?array $userIds = null
    ): Chat {
        if ($userIds && $type === 'private') {
            return $this->chatRepository->findOrCreateBetweenUsers($userIds);
        }

        $chat = new Chat(
            createdBy: $createdBy,
            type: $type,
        );

        return $this->chatRepository->save($chat);
    }
}
