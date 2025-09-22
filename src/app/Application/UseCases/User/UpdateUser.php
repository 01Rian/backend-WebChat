<?php

namespace App\Application\UseCases\User;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;

class UpdateUser
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(int $id, ?string $name = null, ?string $email = null, ?string $password = null): User
    {
        $existing = $this->userRepository->findById($id);
        if (!$existing) {
            throw new \Exception("Usuário com ID $id não encontrado.");
        }

        $user = new User(
            id: $id,
            name: $name ?? $existing->name,
            email: $email ?? $existing->email,
            password: $password ?? null
        );

        return $this->userRepository->update($user);
    }
}
