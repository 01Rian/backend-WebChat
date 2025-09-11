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
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct(
        private CreateUser $createUser,
        private DeleteUser $deleteUser,
        private GetUserById $getUserById,
        private ListAllUsers $listAllUsers,
        private UpdateUser $updateUser
    ) {}

    /**
     * Listar todos os usuários (exceto o usuário logado).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $users = $this->listAllUsers->execute();

        // Filtrar o usuário logado
        $filteredUsers = array_filter($users, function ($user) {
            return $user->id !== Auth::id();
        });

        return response()->json(array_values($filteredUsers));
    }

    /**
     * Armazenar um novo usuário no banco de dados.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $this->createUser->execute(
            $request->name,
            $request->email,
            $request->password
        );

        // Login automático após registro
        Auth::login(User::find($user->id));

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->createdAt?->toISOString(),
            'updated_at' => $user->updatedAt?->toISOString(),
        ], 201);
    }

    /**
     * Exibir dados do usuário específico.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user)
    {

        if (Auth::id() != (int) $user->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $domainUser = $this->getUserById->execute($user->id);

        if (!$domainUser) {
            abort(404, 'Usuário não encontrado.');
        }

        return response()->json([
            'id' => $domainUser->id,
            'name' => $domainUser->name,
            'email' => $domainUser->email,
            'created_at' => $domainUser->createdAt,
            'updated_at' => $domainUser->updatedAt,
        ]);
    }

    /**
     * Atualizar o usuário especificado no banco de dados.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, string $id)
    {
        if (Auth::id() != (int) $id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'required|string|min:8',
        ]);

        $user = $this->updateUser->execute(
            (int) $id,
            $request->name,
            $request->email,
            Hash::make($request->password)
        );

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->createdAt?->toISOString(),
            'updated_at' => $user->updatedAt?->toISOString(),
        ]);
    }

    /**
     * Remover o usuário especificado do banco de dados.
     *
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string $id)
    {
        if (Auth::id() != (int) $id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $this->deleteUser->execute((int) $id);

        return response()->json(['message' => 'Usuário deletado com sucesso']);
    }

    /**
     * Retornar dados do usuário logado.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $domainUser = $this->getUserById->execute($user->id);

        if (!$domainUser) {
            return response()->json(['message' => 'Usuário não encontrado'], 404);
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
