<?php

namespace App\Http\Controllers\Message;

use App\Application\UseCases\Message\CreateMessage;
use App\Application\UseCases\Message\DeleteMessage;
use App\Application\UseCases\Message\ListMessageByChat;
use App\Infrastructure\Broadcasting\MessageCreated;
use App\Infrastructure\Broadcasting\MessageDeleted;
use App\Models\Chat;
use App\Models\Message;
use Carbon\Carbon;
use App\Domain\Entities\Message as DomainMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MessageController extends Controller
{
    public function __construct(
        private CreateMessage $createMessage,
        private DeleteMessage $deleteMessage,
        private ListMessageByChat $listMessagesByChat,
    ) {}

    public function index(Chat $chat)
    {
        $this->authorizeUserInChat($chat);

        $messages = $this->listMessagesByChat->execute($chat->id);

        return response()->json($messages);
    }

    public function store(Request $request, Chat $chat)
    {
        $this->authorizeUserInChat($chat);

        $request->validate([
            'content' => 'required|string'
        ]);

        $message = $this->createMessage->execute(
            userId: Auth::id(),
            chatId: $chat->id,
            content: $request->content
        );

        MessageCreated::dispatch($message);

        return response()->json($message);
    }

    public function destroy(Chat $chat, Message $message)
    {
        if ($message->chat_id !== $chat->id) {
            throw new ModelNotFoundException('Mensagem não encontrada neste chat.');
        }

        $this->authorizeUserInChat($chat);

        if ($message->user_id !== Auth::id()) {
            throw new AuthorizationException('Você não pode deletar mensagens de outros usuários.');
        }

        $domainMessage = new DomainMessage(
            id: $message->id,
            userId: $message->user_id,
            chatId: $message->chat_id,
            content: $message->content,
            createdAt: $message->created_at ? new Carbon($message->created_at) : null,
            updatedAt: $message->updated_at ? new Carbon($message->updated_at) : null,
        );

        $this->deleteMessage->execute($message->id);

        MessageDeleted::dispatch($domainMessage);

        return response()->json(['message' => 'Mensagem deletada com sucesso.']);
    }

    private function authorizeUserInChat(Chat $chat)
    {
        if (!$chat->users->contains(Auth::id())) {
            throw new AuthorizationException('Você não pertence a este chat.');
        }
    }
}
