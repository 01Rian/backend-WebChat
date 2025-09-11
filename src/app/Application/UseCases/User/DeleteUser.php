<?php

namespace App\Application\UseCases\User;

use App\Domain\Repositories\UserRepository;

class DeleteUser
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(int $id): void
    {
        if (!$this->userRepository->findById($id)) {
            throw new \Exception("Usuário com ID $id não encontrado.");
        }

        $this->userRepository->delete($id);
    }
}
