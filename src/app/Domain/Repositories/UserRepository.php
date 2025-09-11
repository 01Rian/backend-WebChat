<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\User;

interface UserRepository
{
    public function findByEmail(string $email): ?User;

    public function findById(int $id): ?User;

    public function findAll(): array;

    public function save(User $user): User;

    public function update(User $user): User;

    public function delete(int $id): void;
}
