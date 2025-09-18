<?php

namespace App\Domain\Entities;

use Carbon\Carbon;

class Message
{
    public function __construct(
        public readonly int $userId,
        public readonly int $chatId,
        public readonly string $content,
        public ?int $id = null,
        public readonly ?Carbon $createdAt = null,
        public readonly ?Carbon $updatedAt = null,
    ) {}
}
