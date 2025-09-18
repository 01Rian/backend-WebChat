<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entities\Message;
use App\Domain\Repositories\MessageRepository;
use App\Models\Message as MessageModel;
use Carbon\Carbon;

class EloquentMessageRepository implements MessageRepository
{
    public function save(Message $message): Message
    {
        $model = MessageModel::create([
            'user_id' => $message->userId,
            'chat_id' => $message->chatId,
            'content' => $message->content,
        ]);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): void
    {
        MessageModel::findOrFail($id)->delete();
    }

    public function listByChat(int $chatId): array
    {
        $models = MessageModel::where('chat_id', $chatId)->get();
        $messages = [];
        foreach ($models as $model) {
            $messages[] = $this->mapToEntity($model);
        }
        return $messages;
    }

    private function mapToEntity(MessageModel $model): Message
    {
        return new Message(
            id: $model->id,
            userId: $model->user_id,
            chatId: $model->chat_id,
            content: $model->content,
            createdAt: $model->created_at ? Carbon::parse($model->created_at) : null,
            updatedAt: $model->updated_at ? Carbon::parse($model->updated_at) : null,
        );
    }
}
