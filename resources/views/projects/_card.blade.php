@php
  $thumbPath = optional($p->media->first())->path ?? null;
  $thumbUrl  = $thumbPath ? asset('storage/'.$thumbPath) : null;
@endphp

<li class="w-full">
  <article
    class="relative w-full overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700
           bg-white dark:bg-slate-800 p-4 hover:shadow-soft transition
           hover:border-emerald-300/70 focus-within:ring-2 focus-within:ring-emerald-400">

    {{-- Editar (topo direito) --}}
    @auth
      @if ($p->owner_id === auth()->id())
        <a href="{{ route('projects.edit', $p->slug) }}"
           class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-lg text-xs px-2.5 py-1.5
                  bg-slate-900 text-white dark:bg-emerald-700 hover:bg-emerald-700 dark:hover:bg-emerald-600
                  focus:outline-none focus:ring-2 focus:ring-emerald-400"
           aria-label="Editar projeto {{ $p->title }}">
          ✏️ <span class="hidden sm:inline">Editar</span>
        </a>
      @endif
    @endauth

    <div class="flex items-start gap-4">
      {{-- Thumb (link) --}}
      <a href="{{ route('projects.show', $p->slug) }}"
         class="w-[120px] h-[80px] rounded-lg overflow-hidden flex-shrink-0 ring-1
                ring-slate-200/70 dark:ring-slate-600/60 bg-slate-100 dark:bg-slate-700
                focus:outline-none focus:ring-2 focus:ring-emerald-400">
        @if ($thumbUrl)
          <img
            src="{{ $thumbUrl }}"
            alt="thumb {{ $p->title }}"
            width="240" height="160"
            loading="lazy" decoding="async"
            sizes="(max-width: 640px) 120px, 120px"
            class="w-full h-full object-cover transition-transform duration-300 hover:scale-[1.03]" />
        @else
          <div class="w-full h-full grid place-items-center text-slate-400 text-xs">
            sem imagem
          </div>
        @endif
      </a>

      {{-- Conteúdo --}}
      <div class="min-w-0 flex-1">
        <a href="{{ route('projects.show', $p->slug) }}"
           class="text-base font-semibold text-slate-900 dark:text-slate-100 hover:text-emerald-700
                  truncate focus:outline-none focus:ring-2 focus:ring-emerald-400">
          {{ $p->title }}
        </a>

        <div class="mt-1 text-[12px] text-slate-500 dark:text-slate-400">
          por {{ $p->owner->name ?? '—' }} •
          <time datetime="{{ $p->created_at?->toDateString() }}">
            {{ $p->created_at?->format('d/m/Y') }}
          </time>
        </div>

        @if($p->summary)
          <p class="mt-2 text-sm text-slate-700 dark:text-slate-300 break-words">
            {{ $p->summary }}
          </p>
        @endif

        <div class="mt-2 flex items-center justify-between">
          <div class="flex items-center gap-4 text-[12px] text-slate-600 dark:text-slate-300">
            <span class="inline-flex items-center gap-1" aria-label="Imagens: {{ $p->images_count ?? 0 }}">📷 {{ $p->images_count ?? 0 }}</span>
            <span class="inline-flex items-center gap-1" aria-label="Documentos: {{ $p->documents_count ?? 0 }}">📄 {{ $p->documents_count ?? 0 }}</span>
            <span class="inline-flex items-center gap-1" aria-label="Vídeos: {{ $p->videos_count ?? 0 }}">🎬 {{ $p->videos_count ?? 0 }}</span>
          </div>


        </div>
      </div>
    </div>
  </article>
</li>
