@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
  <h1 class="text-2xl font-bold mb-4">Editar projeto</h1>

  {{-- Sucesso --}}
  @if(session('success'))
    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
      {{ session('success') }}
    </div>
  @endif

  {{-- Erros --}}
  @if($errors->any())
    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
      <strong>Corrija os campos:</strong>
      <ul class="mt-2 list-disc pl-5 text-sm">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('projects.update',$project->slug) }}" enctype="multipart/form-data"
        class="space-y-6 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5">
    @csrf
    @method('PUT')

    {{-- Título --}}
    <div>
      <label class="block font-semibold mb-1" for="title">Título</label>
      <input id="title" type="text" name="title" required
             value="{{ old('title',$project->title) }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                    focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @error('title')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Resumo --}}
    <div>
      <label class="block font-semibold mb-1" for="summary">Resumo (até 280)</label>
      <input id="summary" type="text" name="summary" required
             value="{{ old('summary',$project->summary) }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                    focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @error('summary')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Descrição --}}
    <div>
      <label class="block font-semibold mb-1" for="description">Descrição</label>
      <textarea id="description" name="description" rows="8" required
                class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                       focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                       dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">{{ old('description',$project->description) }}</textarea>
      @error('description')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Site --}}
    <div>
      <label class="block font-semibold mb-1" for="website_url">Site oficial (opcional)</label>
      <input id="website_url" type="url" name="website_url"
             value="{{ old('website_url',$project->website_url) }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                    focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @error('website_url')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- === EQUIPE (Tom Select) === --}}
    <div>
      <label for="collaborators" class="block font-semibold mb-1">Equipe (usuários existentes)</label>
      <select id="collaborators" name="collaborators[]" multiple
              class="w-full rounded-xl border-2 border-slate-300 bg-white px-2 py-2
                     dark:bg-slate-900 dark:border-slate-600">
        @foreach($project->collaborators as $m)
          <option value="{{ $m->id }}" selected>{{ $m->name }} — {{ $m->email }}</option>
        @endforeach
      </select>
      <p class="mt-1 text-xs text-slate-500">Comece a digitar para buscar. Use Backspace/“x” para remover.</p>
      @error('collaborators')   <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
      @error('collaborators.*') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror>

      {{-- Somente exibição: criadores (derivado da equipe) --}}
      <h3 class="mt-4 mb-2 font-semibold">Criadores (exibidos a partir da equipe)</h3>
      <ul id="teamList" class="list-none p-0 m-0 space-y-2"></ul>
    </div>

    {{-- Vídeos --}}
    <div>
      <h3 class="font-semibold mb-2">Vídeos por link</h3>
      @php $oldVideos = old('video_links', $videos->pluck('path')->all()); @endphp
      @for($i=0; $i<max(3,count($oldVideos)); $i++)
        <input type="url" name="video_links[{{ $i }}]" placeholder="https://…"
               value="{{ $oldVideos[$i] ?? '' }}"
               class="mb-2 w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                      focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                      dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @endfor
      @error('video_links.*')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Uploads --}}
    <div>
      <h3 class="font-semibold mb-1">Uploads</h3>
      <p class="text-sm text-slate-600 dark:text-slate-400 mb-3">
        Imagens: JPG/PNG/WEBP ≤ 5MB (várias) • Documentos: PDF ≤ 20MB (vários)
      </p>
      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-semibold mb-1">Imagens</label>
          <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp"
                 class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2
                        file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2
                        hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-400
                        dark:bg-slate-900 dark:border-slate-600" />
          @error('images.*')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block font-semibold mb-1">PDFs</label>
          <input type="file" name="documents[]" multiple accept="application/pdf"
                 class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2
                        file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2
                        hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-400
                        dark:bg-slate-900 dark:border-slate-600" />
          @error('documents.*')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
      </div>
    </div>

    {{-- Status --}}
    <div>
      <label class="block font-semibold mb-1" for="status">Status</label>
      <select id="status" name="status" required
              class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                     focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                     dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
        <option value="draft"     {{ old('status',$project->status) === 'draft' ? 'selected' : '' }}>Rascunho</option>
        <option value="published" {{ old('status',$project->status) === 'published' ? 'selected' : '' }}>Publicado</option>
      </select>
      @error('status')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Ações --}}
    <div class="flex items-center gap-3 pt-2">
      <button type="submit"
              class="inline-flex items-center gap-2 rounded-xl bg-slate-900 text-white px-4 py-2
                     shadow-soft hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500">
        Salvar
      </button>
      <a href="{{ route('projects.show',$project->slug) }}"
         class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2
                text-slate-700 hover:bg-slate-100">
        Cancelar
      </a>
    </div>
  </form>

  {{-- Mídias atuais --}}
  <div class="mt-6">
    <h3 class="font-semibold mb-3">Mídias atuais</h3>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($images as $m)
        <figure class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-3">
          <img src="{{ asset('storage/'.$m->path) }}" alt="Imagem"
               class="w-full h-40 object-cover rounded-lg">
          <form method="POST" action="{{ route('projects.media.destroy', [$project->slug, $m->id]) }}" class="mt-3">
            @csrf @method('DELETE')
            <button type="submit"
                    class="text-xs rounded-lg bg-rose-600 text-white px-3 py-2 hover:bg-rose-700">
              Remover
            </button>
          </form>
        </figure>
      @endforeach

      @foreach($documents as $m)
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-3">
          <p class="mb-2">📄 {{ $m->original_name ?? 'documento.pdf' }}</p>
          <a class="text-emerald-700 underline underline-offset-2 hover:text-emerald-900"
             href="{{ route('projects.download', [$project->slug, $m->id]) }}" target="_blank">Abrir</a>
          <form method="POST" action="{{ route('projects.media.destroy', [$project->slug, $m->id]) }}" class="mt-3">
            @csrf @method('DELETE')
            <button type="submit"
                    class="text-xs rounded-lg bg-rose-600 text-white px-3 py-2 hover:bg-rose-700">
              Remover
            </button>
          </form>
        </div>
      @endforeach

      @foreach($videos as $m)
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-3">
          <p class="mb-2">🎬 Vídeo</p>
          <a class="text-emerald-700 underline underline-offset-2 hover:text-emerald-900"
             href="{{ $m->path }}" target="_blank" rel="noopener">Abrir</a>
          <form method="POST" action="{{ route('projects.media.destroy', [$project->slug, $m->id]) }}" class="mt-3">
            @csrf @method('DELETE')
            <button type="submit"
                    class="text-xs rounded-lg bg-rose-600 text-white px-3 py-2 hover:bg-rose-700">
              Remover
            </button>
          </form>
        </div>
      @endforeach
    </div>
  </div>

  @can('delete', $project)
    <div class="mt-6">
      <form method="POST" action="{{ route('projects.destroy',$project->slug) }}"
            onsubmit="return confirm('Tem certeza que deseja excluir este projeto?');">
        @csrf @method('DELETE')
        <button type="submit"
                class="rounded-xl bg-rose-700 text-white px-4 py-2 hover:bg-rose-800">
          Excluir projeto
        </button>
      </form>
    </div>
  @endcan
</div>

{{-- ==== Tom Select (CDN) ==== --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('collaborators');
  if (!el) return;

  function renderTeam(ts) {
    const ul = document.getElementById('teamList');
    ul.innerHTML = '';

    const names = ts.items.map(id => {
      const opt = el.querySelector(`option[value="${CSS.escape(id)}"]`);
      const label = (opt?.textContent || '').trim();
      return (label.split(' — ')[0] || label).trim();
    });

    if (!names.length) {
      const li = document.createElement('li');
      li.textContent = 'Nenhum membro selecionado ainda.';
      li.className = 'text-slate-500';
      ul.appendChild(li);
      return;
    }

    names.forEach(name => {
      const li = document.createElement('li');
      li.textContent = name;
      li.className = 'px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800';
      ul.appendChild(li);
    });
  }

  const ts = new TomSelect(el, {
    plugins: ['remove_button'],
    persist: false,
    valueField: 'value',
    labelField: 'text',
    searchField: 'text',
    closeAfterSelect: false,
    render: {
      option: d => `<div class="px-2 py-1">${d.text}</div>`,
      item:   d => `<div class="px-2 py-1">${d.text}</div>`,
      no_results: () => '<div class="px-2 py-1 text-sm text-slate-500">Nenhum usuário encontrado</div>',
    },
    load: (query, cb) => {
      if (!query.length) return cb();
      fetch(`{{ route('api.users.search') }}?q=${encodeURIComponent(query)}&except={{ $project->owner_id ?? auth()->id() }}`,
        { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
      ).then(r => r.json()).then(cb).catch(() => cb());
    },
    onInitialize() { renderTeam(this); },
    onChange()      { renderTeam(this); },
  });
});
</script>
@endpush
@endsection
