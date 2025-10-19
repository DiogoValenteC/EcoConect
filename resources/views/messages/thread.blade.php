@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Mensagens</h1>

{{-- 12 colunas → 3 / 6 / 3 = 25% / 50% / 25% --}}
<div class="grid gap-6 lg:grid-cols-12">
  {{-- Esquerda: conversas (25%) --}}
  <aside class="lg:col-span-3">
    @include('messages._conversations', [
      'conversations' => $conversations,
      'activeConvId'  => $activeConvId
    ])
  </aside>

  {{-- Centro: thread (50%) --}}
  {{-- Centro: thread (50%) --}}
<section class="lg:col-span-6 rounded-xl border border-slate-200 dark:border-slate-700 flex flex-col bg-white dark:bg-slate-900/40 overflow-hidden">
  {{-- Header fixo --}}
  <header class="sticky top-0 z-10 p-3 bg-white/90 dark:bg-slate-900/80 backdrop-blur
                  border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
    <a href="{{ route('profile.show', $contact->slug) }}" class="font-semibold hover:underline truncate">
      {{ $contact->name }}
    </a>
    {{-- status/ação extra opcional --}}
    <span class="text-xs text-slate-500">conversa privada</span>
  </header>

  {{-- Thread (rolagem) --}}
  <div id="thread" class="flex-1 overflow-y-auto p-4 space-y-3 h-[70vh] scroll-smooth scroll-pb-20">
    @php
      $prevDay = null;
    @endphp

    @foreach($messages as $m)
      @php
        $mine = $m->sender_id === auth()->id();
        $day  = $m->created_at->format('Y-m-d');
      @endphp

      {{-- separador de dia --}}
      @if($prevDay !== $day)
        <div class="text-center my-2">
          <span class="inline-block text-[11px] px-2 py-0.5 rounded-full
                       bg-slate-100 text-slate-600 ring-1 ring-slate-200
                       dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">
            {{ \Carbon\Carbon::parse($day)->translatedFormat('d M Y') }}
          </span>
        </div>
        @php $prevDay = $day; @endphp
      @endif

      <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }} items-end gap-2">
        @unless($mine)
          {{-- avatar do outro lado --}}
          <img class="w-7 h-7 rounded-full border border-slate-200 dark:border-slate-700"
               src="{{ $m->sender->avatar_path ? asset('storage/'.$m->sender->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($m->sender->name).'&background=E5E7EB&color=334155' }}"
               alt="{{ $m->sender->name }}">
        @endunless

        <div class="max-w-[75%]">
          <div class="relative rounded-2xl px-3 py-2
                      {{ $mine
                          ? 'bg-emerald-600 text-white'
                          : 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-slate-100' }}">
            {{-- cauda da bolha --}}
            <span class="absolute -bottom-1 {{ $mine ? 'right-2' : 'left-2' }} w-2 h-2 rotate-45
                        {{ $mine
                          ? 'bg-emerald-600'
                          : 'bg-slate-100 dark:bg-slate-800' }}"></span>

            <div class="text-sm whitespace-pre-line break-words">{{ $m->body }}</div>
            <div class="text-[11px] opacity-75 mt-1 {{ $mine ? 'text-white/80' : 'text-slate-500 dark:text-slate-400' }}
                        text-right">
              {{ $m->created_at->format('d/m H:i') }}
            </div>
          </div>
        </div>

        @if($mine)
          {{-- avatar meu (opcional; remova se não quiser) --}}
          <img class="w-7 h-7 rounded-full border border-slate-200 dark:border-slate-700"
               src="{{ auth()->user()->avatar_path ? asset('storage/'.auth()->user()->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=10B981&color=FFFFFF' }}"
               alt="Você">
        @endif
      </div>
    @endforeach

    @if(method_exists($messages,'links'))
      <div class="mt-2">{{ $messages->links() }}</div>
    @endif
  </div>

  {{-- Composer --}}
  <form id="composer" action="{{ route('messages.send', $contact->id) }}" method="POST"
        class="p-3 border-t border-slate-200 dark:border-slate-700 flex gap-2">
    @csrf
    <textarea id="msgBody" name="body" required minlength="1" maxlength="2000" autocomplete="off"
              placeholder="Escreva uma mensagem… (Enter para enviar • Shift+Enter para nova linha)"
              class="flex-1 rounded-xl border border-slate-300 bg-white text-slate-900
                     placeholder-slate-500 caret-emerald-600 px-3 py-2
                     focus:outline-none focus:ring-2 focus:ring-emerald-400 shadow-sm
                     max-h-36 min-h-10 resize-none"></textarea>
    <button id="sendBtn"
            class="rounded-xl bg-brand text-white px-4 py-2 font-medium shadow-soft
                   hover:brightness-110 disabled:opacity-50 disabled:cursor-not-allowed">
      Enviar
    </button>
  </form>
</section>


  {{-- Direita: busca (25%) --}}
  <aside class="lg:col-span-3">
    @include('messages._new')
  </aside>
</div>

<script>
  const thread  = document.getElementById('thread')
  const bodyEl  = document.getElementById('msgBody')
  const sendBtn = document.getElementById('sendBtn')

  // autoscroll ao abrir
  const scrollToBottom = () => { if (thread) thread.scrollTop = thread.scrollHeight }
  scrollToBottom()

  // Enter envia, Shift+Enter nova linha
  bodyEl?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault()
      // evita submit vazio
      if (bodyEl.value.trim().length === 0) return
      sendBtn?.closest('form')?.requestSubmit()
    }
  })

  // autosize simples
  const autoSize = () => {
    bodyEl.style.height = 'auto'
    bodyEl.style.height = Math.min(bodyEl.scrollHeight, 160) + 'px'
  }
  bodyEl?.addEventListener('input', autoSize)
  autoSize()

  // após submit, desabilita botão para evitar duplo envio
  document.getElementById('composer')?.addEventListener('submit', () => {
    sendBtn?.setAttribute('disabled', 'true')
  })
</script>

@endsection
