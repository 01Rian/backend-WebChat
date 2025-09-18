<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entities\Chat;
use App\Domain\Repositories\ChatRepository;
use App\Models\Chat as ChatModel;
use Carbon\Carbon;

class EloquentChatRepository implements ChatRepository
{
    public function save(Chat $chat): Chat
    {
        $model = $chat->id ? ChatModel::find($chat->id) : new ChatModel();
        $model->fill([
            'type' => $chat->type,
            'created_by' => $chat->createdBy,
        ]);
        $model->save();
        return $this->mapToEntity($model);
    }

    public function delete(int $id): void
    {
        ChatModel::findOrFail($id)->delete();
    }

    public function listByUser(int $userId): array
    {
        $models = ChatModel::query()
            ->where('type', 'private')
            ->whereHas('users', function ($q) use ($userId) {
                $q->where('users.id', $userId);
            })
            ->with(['users'])
            ->orderByDesc('updated_at')
            ->get();

        return $models->map(function (ChatModel $model) use ($userId) {
            $chatEntity = $this->mapToEntity($model);

            $participants = $model->users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ];
            })->all();

            $other = $model->otherParticipant($userId) ?? null;
            $otherParticipant = $other ? [
                'id' => $other->id,
                'name' => $other->name,
                'email' => $other->email,
            ] : null;

            return [
                'chat' => $chatEntity,
                'participants' => $participants,
                'other' => $otherParticipant,
            ];
        })->all();
    }

    public function findOrCreateBetweenUsers(array $userIds): Chat
    {
        sort($userIds);
        $models = ChatModel::where('type', 'private')
            ->whereHas('users', function ($q) use ($userIds) {
                $q->whereIn('users.id', $userIds);
            }, '=', count($userIds))
            ->get();

        foreach ($models as $m) {
            $ids = $m->users->pluck('id')->sort()->values()->all();
            if ($ids === $userIds) {
                return $this->mapToEntity($m);
            }
        }

        $model = ChatModel::create([
            'type' => 'private',
            'created_by' => $userIds[0],
        ]);
        $model->users()->attach($userIds);

        return $this->mapToEntity($model);
    }

    private function mapToEntity(ChatModel $model): Chat
    {
        return new Chat(
            id: $model->id,
            type: $model->type,
            createdBy: $model->created_by,
            createdAt: Carbon::parse($model->created_at),
            updatedAt: Carbon::parse($model->updated_at),
        );
    }
}
