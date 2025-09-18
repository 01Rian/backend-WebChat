<?php

namespace App\Application\UseCases\Message;

use App\Domain\Entities\Message;
use App\Domain\Repositories\MessageRepository;

class CreateMessage
{
    public function __construct(
        private MessageRepository $messageRepository
    ) {}

    public function execute(
        int $userId,
        int $chatId,
        string $content,
    ): Message {
        $message = new Message(
            userId: $userId,
            chatId: $chatId,
            content: $content
        );

        return $this->messageRepository->save($message);
    }
}
