<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Message;

interface MessageRepository
{
    public function listByChat(int $id): array;

    public function save(Message $message): Message;

    public function delete(int $id): void;
}
