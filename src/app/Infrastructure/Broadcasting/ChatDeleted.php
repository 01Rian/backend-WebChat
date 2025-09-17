<?php

namespace App\Infrastructure\Broadcasting;

use App\Domain\Entities\Chat;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ChatDeleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Chat $chat,
        public array $participantIds = []
    ) {}

    public function broadcastOn(): array
    {
        $channels = [];

        foreach ($this->participantIds as $userId) {
            $channels[] = new PrivateChannel("user.{$userId}");
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'chat.deleted';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->chat->id,
            'type' => $this->chat->type,
            'createdBy' => $this->chat->createdBy,
            'createdAt' => $this->chat->createdAt?->toISOString(),
            'updatedAt' => $this->chat->updatedAt?->toISOString(),
        ];
    }
}
