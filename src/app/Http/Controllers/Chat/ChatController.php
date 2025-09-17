<?php

namespace App\Http\Controllers\Chat;

use App\Application\UseCases\Chat\CreateChat;
use App\Application\UseCases\Chat\DeleteChat;
use App\Application\UseCases\Chat\ListChatsByUser;
use App\Infrastructure\Broadcasting\ChatCreated;
use App\Infrastructure\Broadcasting\ChatDeleted;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Domain\Entities\Chat as DomainChat;

class ChatController extends Controller
{
    public function __construct(
        private CreateChat $createChat,
        private ListChatsByUser $listChatsByUser,
        private DeleteChat $deleteChat
    ) {}

    /**
     * Listar todos os chats do usuário logado
     *  @var \App\Models\User $user
     */
    public function index()
    {

        $user = Auth::user();

        $chats = $this->listChatsByUser->execute($user->id);

        return response()->json($chats);
    }

    /**
     * Criar um novo chat privado com outro usuário
     * @var \App\Models\User $user
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|different:' . Auth::id(),
        ]);


        $user = Auth::user();
        $otherUserId = $request->user_id;
        $participantIds = [$user->id, $otherUserId];

        $domainChat = $this->createChat->execute(
            createdBy: $user->id,
            type: 'private',
            userIds: $participantIds
        );

        $chat = Chat::find($domainChat->id);
        $chatLoaded = $chat->load('users:id,name,email');

        ChatCreated::dispatch($domainChat, $participantIds);

        return response()->json($chatLoaded);
    }

    /**
     * Exibir o chat especificado.
     */
    public function show(Chat $chat)
    {
        $this->authorizeUserInChat($chat);

        $chat->load(['users:id,name,email', 'messages.user:id,name']);

        return response()->json($chat);
    }

    /**
     * Remover o recurso especificado do armazenamento.
     */
    public function destroy(Chat $chat)
    {
        $chat->load('users:id');

        $this->authorizeUserInChat($chat);

        $participantIds = $chat->users->pluck('id')->toArray();

        $domainChat = new DomainChat(
            id: $chat->id,
            type: $chat->type,
            createdBy: $chat->created_by,
            createdAt: $chat->created_at ? Carbon::parse($chat->created_at) : null,
            updatedAt: $chat->updated_at ? Carbon::parse($chat->updated_at) : null,
        );

        $this->deleteChat->execute($chat->id);

        ChatDeleted::dispatch($domainChat, $participantIds);

        return response()->noContent();
    }

    private function authorizeUserInChat(Chat $chat)
    {
        if (!$chat->users->contains(Auth::id())) {
            abort(403, 'Você não pertence a este chat.');
        }
    }
}
