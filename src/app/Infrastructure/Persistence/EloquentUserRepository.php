<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepository;
use App\Models\User as UserModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class EloquentUserRepository implements UserRepository
{
    public function findById(int $id): ?User
    {
        $model = UserModel::find($id);
        return $model ? $this->mapToEntity($model) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $model = UserModel::where('email', $email)->first();
        return $model ? $this->mapToEntity($model) : null;
    }

    public function findAll(): array
    {
        return UserModel::all()
            ->map(fn($model) => $this->mapToEntity($model))
            ->toArray();
    }

    public function save(User $user): User
    {
        $model = $user->id ? UserModel::find($user->id) : new UserModel();
        $model->fill([
            'name' => $user->name,
            'email' => $user->email,
            'password' => Hash::make($user->password),
        ]);
        $model->save();
        return $this->mapToEntity($model);
    }

    public function update(User $user): User
    {
        $model = UserModel::findOrFail($user->id);

        $data = [
            'name' => $user->name,
            'email' => $user->email,
        ];

        if ($user->password !== null) {
            $data['password'] = Hash::make($user->password);
        }

        $model->fill($data);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): void
    {
        UserModel::findOrFail($id)->delete();
    }

    private function mapToEntity(UserModel $model): User
    {
        return new User(
            id: $model->id,
            name: $model->name,
            email: $model->email,
            password: $model->password,
            createdAt: Carbon::parse($model->created_at),
            updatedAt: Carbon::parse($model->updated_at),
        );
    }
}
