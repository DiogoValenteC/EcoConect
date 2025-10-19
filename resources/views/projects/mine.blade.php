@extends('layouts.app')

@section('content')
@php
  $tab = $tab ?? request('tab', 'owned'); // 'owned' | 'member'

  $tabBase = 'inline-flex items-center gap-2 text-sm px-3 py-2 rounded-xl
              border border-slate-200 dark:border-slate-700
              hover:bg-emerald-50 dark:hover:bg-emerald-900/30
              text-slate-700 dark:text-slate-200 transition';
  $tabActive = 'bg-emerald-100/80 text-emerald-900 ring-1 ring-emerald-300/60
                dark:bg-emerald-900/40 dark:text-emerald-200 dark:ring-emerald-700/60';

  // tenta usar totals de paginação; cai para count() se vier coleção simples
  $currentCount = method_exists($projects, 'total') ? $projects->total() : ($projects->count() ?? 0);

  // se o controller já fornecer, usa; senão mostra só o da aba atual
  $ownedCount  = $ownedCount  ?? ($tab === 'owned'  ? $currentCount : null);
  $memberCount = $memberCount ?? ($tab === 'member' ? $currentCount : null);

  $badge = fn($n) => $n === null ? '' :
    "<span class=\"ml-1 inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full
                     text-[11px] bg-slate-100 text-slate-700 ring-1 ring-slate-200
                     dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700\">$n</span>";
@endphp

<h1 class="text-2xl font-bold mb-4">Meus projetos</h1>

<nav class="flex gap-2 mb-4" role="tablist" aria-label="Trocar visualização">
  <a href="{{ route('projects.mine', ['tab'=>'owned']) }}"
     role="tab"
     aria-current="{{ $tab==='owned' ? 'page' : 'false' }}"
     class="{{ $tab==='owned' ? $tabBase.' '.$tabActive : $tabBase }}">
     Criados por mim {!! $badge($ownedCount) !!}
  </a>

  <a href="{{ route('projects.mine', ['tab'=>'member']) }}"
     role="tab"
     aria-current="{{ $tab==='member' ? 'page' : 'false' }}"
     class="{{ $tab==='member' ? $tabBase.' '.$tabActive : $tabBase }}">
     Participo {!! $badge($memberCount) !!}
  </a>
</nav>

@if(($projects->count() ?? 0) > 0)
  {{-- Lista de cards --}}
  <ul role="list" class="list-none space-y-4">
    @foreach ($projects as $p)
      @include('projects._card', ['p' => $p])  {{-- cada include renderiza um <li> --}}
    @endforeach
  </ul>

  {{-- Paginação --}}
  <div class="mt-4">
    {{ $projects->links() }}
  </div>
@else
  {{-- Empty state --}}
  <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700
              bg-white dark:bg-slate-800 p-8 text-center">
    <div class="mx-auto mb-3 h-10 w-10 rounded-xl grid place-items-center
                bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">🌿</div>
    <h2 class="font-semibold">Nenhum projeto encontrado</h2>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
      {{ $tab === 'owned'
          ? 'Crie seu primeiro projeto climático para começar.'
          : 'Você ainda não participa de nenhum projeto.' }}
    </p>
    @if($tab==='owned')
      <a href="{{ route('projects.create') }}"
         class="mt-4 inline-flex items-center gap-2 rounded-xl bg-brand text-white px-4 py-2 shadow-soft hover:brightness-110">
        ➕ Novo projeto
      </a>
    @endif
  </div>
@endif
@endsection
