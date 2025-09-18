<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\Chat;

interface ChatRepository
{
    public function save(Chat $chat): Chat;

    public function delete(int $id): void;

    public function listByUser(int $userId): array;

    public function findOrCreateBetweenUsers(array $userIds): Chat;
}
