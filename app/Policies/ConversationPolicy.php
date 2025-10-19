<?php


namespace App\Policies;

use App\Models\{Conversation, User};

class ConversationPolicy
{
    public function view(User $u, Conversation $c): bool
    {
        // só participa quem está na conversa
        return $c->participants()->where('users.id', $u->id)->exists();
    }
}
