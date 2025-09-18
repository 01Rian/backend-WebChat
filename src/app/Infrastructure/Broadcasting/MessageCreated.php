<?php

namespace App\Infrastructure\Broadcasting;

use App\Domain\Entities\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Message $message
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("chat.room.{$this->message->chatId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.created';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'userId' => $this->message->userId,
            'chatId' => $this->message->chatId,
            'content' => $this->message->content,
            'createdAt' => $this->message->createdAt?->toISOString(),
            'updatedAt' => $this->message->updatedAt?->toISOString(),
        ];
    }
}
