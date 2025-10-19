@extends('layouts.app')

@section('content')
@php
  // passe $activeConvId da rota/controller quando uma conversa for selecionada
  $hasActive = !empty($activeConvId ?? null);
@endphp

<h1 class="text-2xl font-bold mb-4">Mensagens</h1>

<div class="{{ $hasActive
    ? 'grid gap-4 lg:grid-cols-[320px_minmax(0,1fr)_320px]'
    : 'grid gap-4 lg:grid-cols-[1fr_320px]' }}">

  {{-- Coluna esquerda: conversas --}}
  <aside class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/40 overflow-hidden">
    <header class="sticky top-0 z-10 px-3 py-2 border-b border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/80 backdrop-blur">
      <h2 class="text-sm font-semibold">Conversas</h2>
    </header>
    @include('messages._conversations', [
      'conversations' => $conversations,
      'activeConvId'  => $activeConvId ?? null
    ])
  </aside>

  {{-- Coluna central: thread ou estado vazio (só aparece quando $hasActive) --}}
  @if($hasActive)
    <section class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/40 overflow-hidden">
      @include('messages._thread', [
        'contact'  => $contact,
        'messages' => $messages
      ])
    </section>
  @else
    {{-- Empty state "selecione uma conversa" (só quando não há conversa ativa) --}}
    <section class="hidden lg:flex items-center justify-center rounded-xl border border-dashed
                    border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900/40 p-8">
      <div class="text-center max-w-sm">
        <div class="mx-auto mb-3 h-10 w-10 rounded-xl grid place-items-center
                    bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">💬</div>
        <h3 class="font-semibold">Selecione uma conversa</h3>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
          Escolha alguém na lista ao lado ou inicie uma nova conversa.
        </p>
      </div>
    </section>
  @endif

  {{-- Coluna direita: iniciar nova conversa --}}
  <aside class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/40 overflow-hidden">
    <header class="sticky top-0 z-10 px-3 py-2 border-b border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/80 backdrop-blur">
      <h2 class="text-sm font-semibold">Nova conversa</h2>
    </header>
    @include('messages._new')
  </aside>
</div>
@endsection

