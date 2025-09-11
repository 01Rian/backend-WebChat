<?php

namespace App\Application\UseCases\User;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;

class CreateUser
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function execute(string $name, string $email, string $password): User
    {
        if ($this->userRepository->findByEmail($email)) {
            throw new \Exception("Usuário com e-mail $email já existe.");
        }

        $user = new User(
            name: $name,
            email: $email,
            password: $password,
        );

        return $this->userRepository->save($user);
    }
}
