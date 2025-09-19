<?php

namespace App\Application\UseCases\Message;

use App\Domain\Repositories\MessageRepository;

class ListMessageByChat
{
    public function __construct(
        private MessageRepository $messageRepository
    ) {}

    public function execute(int $chatId): array
    {
        return $this->messageRepository->listByChat($chatId);
    }
}
