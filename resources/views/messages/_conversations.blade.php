<div class="space-y-2">
  @forelse($conversations as $c)
    <a href="{{ route('messages.thread', $c->contact->slug) }}"
       class="block rounded-xl border border-slate-200 dark:border-slate-700 p-3 hover:bg-slate-50 dark:hover:bg-slate-800/60 {{ (isset($activeConvId) && $activeConvId === $c->id) ? 'ring-1 ring-emerald-400/60 bg-emerald-50 dark:bg-emerald-900/20' : '' }}">
      <div class="flex items-center justify-between gap-3">
        <div class="font-semibold">{{ $c->contact->name }}</div>
        @if(!empty($c->unread_count))
          <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-600 text-white">{{ $c->unread_count }}</span>
        @endif
      </div>
      @php
  // Usa a relação já carregada 'lastMessage' sem provocar N+1.
        $last   = method_exists($c, 'getRelation') ? $c->getRelation('lastMessage') : null;
        $from   = optional(optional($last)->sender)->name;
        $body   = optional($last)->body;
        @endphp
        <div class="text-xs text-slate-500 mt-1 truncate">
        {{ $from ? $from.': ' : '' }}{{ \Illuminate\Support\Str::limit($body, 80) }}
        </div>

    </a>
  @empty
    <p class="text-slate-500 text-sm">Você ainda não tem conversas.</p>
  @endforelse

  @if(method_exists($conversations,'links'))
    <div class="mt-2">{{ $conversations->links() }}</div>
  @endif
</div>
