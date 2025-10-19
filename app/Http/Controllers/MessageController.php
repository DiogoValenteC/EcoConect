<?php


namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    // app/Http/Controllers/MessageController.php

public function inbox(Request $r)
{
    $me = $r->user()->id;

    $conversations = \App\Models\Conversation::query()
        ->whereHas('participants', fn($q) => $q->where('users.id', $me))
        ->with([
            // precisa ser Eloquent para ter as relações abaixo
            'participants:id,name,slug,avatar_path',
            'lastMessage.sender:id,name',
        ])
        ->orderByDesc('updated_at')
        ->paginate(20);

    $conversations->getCollection()->transform(function ($c) use ($me) {
        // contato (a outra ponta)
        $contact = $c->participants->firstWhere('id', '!=', $me) ?? $c->participants->first();
        $c->setRelation('contact', $contact);

        // não lidas
        $lastRead = optional($c->participants->firstWhere('id', $me)->pivot)->last_read_at;
        $c->unread_count = $c->messages()
            ->where('sender_id', '!=', $me)
            ->when($lastRead, fn($q) => $q->where('created_at', '>', $lastRead))
            ->count();

        // opcional: campos “prontos” para a view (evita tocar em relações no Blade)
        $c->last_message_from = optional($c->lastMessage?->sender)->name;
        $c->last_message_body = $c->lastMessage?->body;

        $c->unsetRelation('participants');  // ou simplesmente remova essa linha

        return $c;
    });

    return view('messages.inbox', compact('conversations'));
}


    // app/Http/Controllers/MessageController.php

public function thread(Request $r, string $slug)
{
    $me = $r->user();
    $contact = User::where('slug',$slug)->firstOrFail();
    abort_if($contact->id === $me->id, 404);

    // conversa A↔B
    $conversation = $this->getOrCreateDirectConversation($me->id, $contact->id);
    $this->authorize('view', $conversation);

    // mensagens (mais novas por último no render)
    $messages = $conversation->messages()
        ->with('sender:id,name')
        ->orderBy('created_at')   // já em ordem cronológica
        ->paginate(40);

    // marca como lidas
    $conversation->participants()->updateExistingPivot($me->id, ['last_read_at'=>now()]);

    // === sidebar: mesmas infos do inbox ===
    $conversations = Conversation::query()
        ->whereHas('participants', fn($q)=>$q->where('users.id',$me->id))
        ->with([
            'participants:id,name,slug',
            'lastMessage.sender:id,name',
        ])
        ->orderByDesc('updated_at')
        ->paginate(20);

    // mapeia contato + contador de não lidas
    $conversations->getCollection()->transform(function($c) use ($me){
        $contact = $c->participants->firstWhere('id','!=',$me->id) ?? $c->participants->first();
        $c->setRelation('contact', $contact);

        $lastRead = optional($c->participants->firstWhere('id',$me->id)->pivot)->last_read_at;
        $c->unread_count = $c->messages()
            ->where('sender_id','!=',$me->id)
            ->when($lastRead, fn($q)=>$q->where('created_at','>',$lastRead))
            ->count();

       $c->unsetRelation('participants');  // ou simplesmente remova essa linha

        return $c;
    });

    return view('messages.thread', [
        'contact'       => $contact,
        'conversation'  => $conversation,
        'messages'      => $messages,
        'conversations' => $conversations,
        'activeConvId'  => $conversation->id,
    ]);
}


    public function send(SendMessageRequest $r, User $user)
    {
        $me = $r->user();
        abort_if($user->id === $me->id, 400, 'Não é possível enviar mensagem para si mesmo.');

        $conversation = $this->getOrCreateDirectConversation($me->id, $user->id);
        $this->authorize('view', $conversation);

        DB::transaction(function () use ($r, $me, $conversation) {
            $conversation->messages()->create([
                'sender_id' => $me->id,
                'body'      => $r->validated('body'),
            ]);
            $conversation->touch();
            $conversation->participants()->updateExistingPivot($me->id, ['last_read_at' => now()]);
        });

        return redirect()->route('messages.thread', $user->slug);
    }

    private function getOrCreateDirectConversation(int $a, int $b): Conversation
    {
        if ($a > $b) [$a,$b] = [$b,$a]; // busca determinística

        $conv = Conversation::query()
            ->where('is_direct', true)
            ->whereHas('participants', fn($q)=>$q->where('users.id',$a))
            ->whereHas('participants', fn($q)=>$q->where('users.id',$b))
            ->first();

        if ($conv) return $conv;

        return DB::transaction(function () use ($a,$b) {
            $c = Conversation::create(['is_direct'=>true]);
            $c->participants()->attach([
                $a => ['last_read_at' => now()],
                $b => ['last_read_at' => null],
            ]);
            return $c->fresh();
        });
    }
}
