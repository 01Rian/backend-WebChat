<?php

namespace App\Domain\Entities;

use Carbon\Carbon;

class Chat
{
    public function __construct(
        public readonly string $type = 'private',
        public readonly int $createdBy,
        public ?int $id = null,
        public readonly ?Carbon $createdAt = null,
        public readonly ?Carbon $updatedAt = null,
    ) {}
}
