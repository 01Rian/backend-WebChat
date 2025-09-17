<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['type', 'created_by'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'chat_user')->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Retorna o outro participante em um chat 1-a-1.
     * Requer que a relação 'users' já esteja eager-loaded para evitar N+1.
     */
    public function otherParticipant(int $currentUserId)
    {
        return $this->users->firstWhere('id', '!=', $currentUserId);
    }
}
