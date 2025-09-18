<?php

namespace App\Application\UseCases\Message;

use App\Domain\Repositories\MessageRepository;

class DeleteMessage
{
    public function __construct(
        private MessageRepository $messageRepository
    ) {}

    public function execute(int $messageId): void
    {
        $this->messageRepository->delete($messageId);
    }
}
