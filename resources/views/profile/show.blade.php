@extends('layouts.app')

@section('content')
@php
  $avatar = $user->avatar_path
      ? asset('storage/'.$user->avatar_path)
      : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=EEF2FF&color=1E40AF';
@endphp

<div class="max-w-4xl mx-auto">
  {{-- Header do perfil --}}
  <div class="grid grid-cols-[112px_minmax(0,1fr)] gap-4 items-center my-2 mb-5">
    <img
      src="{{ $avatar }}"
      alt="Avatar de {{ $user->name }}"
      width="112" height="112"
      loading="lazy" decoding="async"
      class="w-28 h-28 rounded-full object-cover border border-slate-200 bg-white" />

    <div class="min-w-0">
      <div class="flex flex-wrap items-center gap-2">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100 truncate m-0">
          {{ $user->name }}
        </h1>

        @auth
          @if(!$isMe)
            <a href="{{ route('messages.thread', $user->slug) }}"
               class="inline-flex items-center gap-1 rounded-full border border-indigo-200
                      bg-indigo-50 px-3 py-1.5 text-[13px] text-indigo-900
                      hover:bg-indigo-100 dark:border-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-200">
              ✉️ Enviar mensagem
            </a>
          @else
            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center gap-1 rounded-full border border-emerald-200
                      bg-emerald-50 px-3 py-1.5 text-[13px] text-emerald-900
                      hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-200">
              ✏️ Editar perfil
            </a>
          @endif
        @endauth
      </div>

      @if($user->bio)
        <p class="mt-2 text-slate-600 dark:text-slate-300 break-words">
          {{ $user->bio }}
        </p>
      @endif
    </div>
  </div>

  {{-- Projetos criados --}}
  <h2 class="text-lg font-semibold mt-6 mb-2">Projetos criados</h2>
  @if($owned->isEmpty())
    <p class="text-slate-500 dark:text-slate-400">Ainda não criou projetos.</p>
  @else
    <ul role="list" class="list-none space-y-4 p-0">
      @foreach($owned as $p)
        @include('projects._card', ['p' => $p]) {{-- _card já renderiza <li> --}}
      @endforeach
    </ul>
  @endif

  {{-- Participações --}}
  <h2 class="text-lg font-semibold mt-8 mb-2">Participa da equipe</h2>
  @if($member->isEmpty())
    <p class="text-slate-500 dark:text-slate-400">Sem participações ainda.</p>
  @else
    <ul role="list" class="list-none space-y-4 p-0">
      @foreach($member as $p)
        @include('projects._card', ['p' => $p])
      @endforeach
    </ul>
  @endif
</div>
@endsection
