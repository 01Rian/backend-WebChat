<?php

namespace App\Application\UseCases\User;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;

class ListAllUsers
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(): array
    {
        return $this->userRepository->findAll();
    }
}
