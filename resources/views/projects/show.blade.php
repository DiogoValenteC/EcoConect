@extends('layouts.app')

@section('content')
@php
  $owner = $project->owner;
@endphp

<div class="max-w-4xl mx-auto">
  {{-- Header do projeto --}}
  <header class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $project->title }}</h1>

    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
      por
      @if($owner)
        <a href="{{ route('profile.show', $owner) }}" class="font-medium text-emerald-700 dark:text-emerald-300 hover:underline">
          {{ $owner->name }}
        </a>
      @else
        —
      @endif

      @if($project->website_url)
        <span class="mx-1">·</span>
        <a href="{{ $project->website_url }}" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-1 text-emerald-700 dark:text-emerald-300 hover:underline">
          <span>site oficial</span> <span aria-hidden>↗</span>
        </a>
      @endif
    </p>

    @if($project->summary)
      <p class="mt-3 text-slate-700 dark:text-slate-300">{{ $project->summary }}</p>
    @endif
  </header>

  {{-- Descrição --}}
@if(filled($project->description))
  <section class="mb-6">
    <h2 class="text-lg font-semibold mb-2">Descrição</h2>
    <div class="prose prose-slate dark:prose-invert max-w-none">
      {!! $project->description !!}
    </div>
  </section>
@endif


  {{-- Galeria de imagens --}}
  @if($images->isNotEmpty())
    <section class="mb-6">
      <h2 class="text-lg font-semibold mb-2">Imagens <span class="text-slate-500 text-sm">({{ $images->count() }})</span></h2>

      <div class="grid gap-3 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($images as $img)
          @php
            $url = $img->is_external ? $img->path : asset('storage/'.$img->path);
          @endphp
          <figure class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-2">
            <img src="{{ $url }}" alt="{{ $project->title }}"
                 loading="lazy" decoding="async"
                 class="w-full h-40 object-cover rounded-lg">
            @if($img->original_name)
              <figcaption class="text-xs text-slate-600 dark:text-slate-400 mt-2">
                {{ $img->original_name }}
              </figcaption>
            @endif
          </figure>
        @endforeach
      </div>
    </section>
  @endif

  {{-- Documentos (PDFs) --}}
  <section class="mb-6">
    <h2 class="text-lg font-semibold mb-2">Documentos <span class="text-slate-500 text-sm">({{ $documents->count() }})</span></h2>

    @if($documents->isEmpty())
      <p class="text-sm text-slate-500">Nenhum documento.</p>
    @else
      <ul class="space-y-2">
        @foreach($documents as $doc)
          @php
            // link público direto (ou use a rota controlada abaixo)
            $publicUrl = $doc->is_external ? $doc->path : asset('storage/'.$doc->path);
          @endphp
          <li class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2">
            <div class="min-w-0">
              <p class="text-sm text-slate-800 dark:text-slate-200 truncate">
                📄 {{ $doc->original_name ?? 'documento.pdf' }}
                <span class="text-xs text-slate-500 ml-1">(pos. {{ $doc->position }})</span>
              </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <a href="{{ $publicUrl }}" target="_blank" rel="noopener"
                 class="text-sm text-emerald-700 dark:text-emerald-300 hover:underline">Abrir PDF</a>
              {{-- Alternativa controlada:
              <a href="{{ route('projects.download', [$project->slug, $doc->id]) }}"
                 class="text-sm text-emerald-700 dark:text-emerald-300 hover:underline">Baixar</a>
              --}}
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </section>

  {{-- Vídeos (links) --}}
  <section class="mb-6">
    <h2 class="text-lg font-semibold mb-2">Vídeos <span class="text-slate-500 text-sm">({{ $videos->count() }})</span></h2>

    @if($videos->isEmpty())
      <p class="text-sm text-slate-500">Nenhum vídeo.</p>
    @else
      <ul class="space-y-2">
        @foreach($videos as $v)
          <li class="flex items-center justify-between rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2">
            <p class="text-sm text-slate-800 dark:text-slate-200 truncate">
              🎬 {{ $v->original_name ?? 'Vídeo' }}
            </p>
            <a href="{{ $v->path }}" target="_blank" rel="noopener"
               class="text-sm text-emerald-700 dark:text-emerald-300 hover:underline">Assistir</a>
          </li>
        @endforeach
      </ul>
    @endif
  </section>

  {{-- Equipe --}}
  <section class="mb-6">
    <h2 class="text-lg font-semibold mb-2">Equipe</h2>

    @if($project->collaborators->isNotEmpty())
      <ul class="flex flex-wrap gap-2">
        @foreach($project->collaborators as $m)
          @if(optional($m->pivot)->status === 'accepted')
            <li>
              <a href="{{ route('profile.show', $m) }}"
                 class="inline-flex items-center gap-2 rounded-full border border-slate-200 dark:border-slate-700
                        bg-white dark:bg-slate-800 px-3 py-1.5 text-sm text-slate-700 dark:text-slate-200 hover:border-emerald-300/70">
                <span class="inline-grid place-items-center w-6 h-6 rounded-full bg-emerald-600 text-white text-[11px]">
                  {{ mb_substr($m->name,0,1) }}
                </span>
                <span class="truncate max-w-[180px]">{{ $m->name }}</span>
              </a>
            </li>
          @endif
        @endforeach
      </ul>
    @else
      <p class="text-sm text-slate-500">Nenhum criador informado.</p>
    @endif
  </section>

  <a href="{{ route('home') }}"
     class="inline-flex items-center gap-2 text-emerald-700 dark:text-emerald-300 hover:underline">
    ← Voltar
  </a>
</div>
@endsection
