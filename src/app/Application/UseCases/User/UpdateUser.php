<?php

namespace App\Application\UseCases\User;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;

class UpdateUser
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(int $id, string $name, string $email, string $password): User
    {
        if (!$this->userRepository->findById($id)) {
            throw new \Exception("Usuário com ID $id não encontrado.");
        }

        $user = new User(
            id: $id,
            name: $name,
            email: $email,
            password: $password,
        );

        return $this->userRepository->update($user);
    }
}
