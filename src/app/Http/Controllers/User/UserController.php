<?php

namespace App\Http\Controllers\User;

use App\Application\UseCases\User\CreateUser;
use App\Http\Controllers\Controller;
use App\Application\UseCases\User\DeleteUser;
use App\Application\UseCases\User\GetUserById;
use App\Application\UseCases\User\ListAllUsers;
use App\Application\UseCases\User\UpdateUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
    public function __construct(
        private CreateUser $createUser,
        private DeleteUser $deleteUser,
        private GetUserById $getUserById,
        private ListAllUsers $listAllUsers,
        private UpdateUser $updateUser
    ) {}

    public function index()
    {
        $users = $this->listAllUsers->execute();
        $filteredUsers = array_filter($users, function ($user) {
            return $user->id !== Auth::id();
        });
        return response()->json(array_values($filteredUsers));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $this->createUser->execute(
            $request->name,
            $request->email,
            $request->password
        );

        Auth::login(User::find($user->id));

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->createdAt?->toISOString(),
            'updated_at' => $user->updatedAt?->toISOString(),
        ], 201);
    }

    public function show(User $user)
    {

        $domainUser = $this->getUserById->execute($user->id);

        if (!$domainUser) {
            throw new ModelNotFoundException('Usuário não encontrado.');
        }

        return response()->json([
            'id' => $domainUser->id,
            'name' => $domainUser->name,
            'email' => $domainUser->email,
            'created_at' => $domainUser->createdAt,
            'updated_at' => $domainUser->updatedAt,
        ]);
    }

    public function update(Request $request, string $id)
    {

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:6',
        ]);

        $domainUser = $this->getUserById->execute((int) $id);
        if (!$domainUser) {
            throw new ModelNotFoundException('Usuário não encontrado.');
        }

        $updated = $this->updateUser->execute(
            (int) $id,
            $request->has('name') ? $request->name : null,
            $request->has('email') ? $request->email : null,
            $request->has('password') ? $request->password : null
        );

        return response()->json([
            'id' => $updated->id,
            'name' => $updated->name,
            'email' => $updated->email,
            'created_at' => $updated->createdAt?->toISOString(),
            'updated_at' => $updated->updatedAt?->toISOString(),
        ]);
    }

    public function destroy(User $user)
    {

        $this->deleteUser->execute((int) $user->id);

        return response()->json(['message' => 'Usuário deletado com sucesso']);
    }

    public function me()
    {
        $user = Auth::user();

        $domainUser = $this->getUserById->execute($user->id);

        if (!$domainUser) {
            throw new ModelNotFoundException('Usuário não encontrado.');;
        }

        return response()->json([
            'id' => $domainUser->id,
            'name' => $domainUser->name,
            'email' => $domainUser->email,
            'created_at' => $domainUser->createdAt?->toISOString(),
            'updated_at' => $domainUser->updatedAt?->toISOString(),
        ]);
    }
}
