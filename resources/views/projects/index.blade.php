@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
  <h1 class="text-2xl font-bold mb-4">Projetos</h1>

  @if ($projects->count())
    <ul role="list" class="list-none space-y-4">
      @foreach ($projects as $p)
        @include('projects._card', ['p' => $p]) {{-- _card deve renderizar <li>…</li> --}}
      @endforeach
    </ul>
  @else
    {{-- Empty state --}}
    <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700
                bg-white dark:bg-slate-800 p-8 text-center">
      <div class="mx-auto mb-3 h-10 w-10 rounded-xl grid place-items-center
                  bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">🌿</div>
      <h2 class="font-semibold">Nenhum projeto encontrado</h2>
      <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
        Crie seu primeiro projeto climático para começar.
      </p>
      @auth
        <a href="{{ route('projects.create') }}"
           class="mt-4 inline-flex items-center gap-2 rounded-xl bg-brand text-white px-4 py-2 shadow-soft hover:brightness-110">
          ➕ Novo projeto
        </a>
      @endauth
    </div>
  @endif

  {{-- Paginação --}}
  <div class="mt-4">
    {{ $projects->links() }}
  </div>
</div>
@endsection
