<?php

namespace App\Application\UseCases\User;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;

class GetUserById
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(int $id): ?User
    {
        if (!$this->userRepository->findById($id)) {
            throw new \Exception("Usuário com ID $id não encontrado.");
        }

        return $this->userRepository->findById($id);
    }
}
