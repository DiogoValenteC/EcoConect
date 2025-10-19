@extends('layouts.app')

@section('title', 'Novo Projeto')

@section('content')
<div class="max-w-3xl mx-auto">
  <h1 class="text-2xl font-bold mb-4">Novo Projeto</h1>

  {{-- Erros globais --}}
  @if ($errors->any())
    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
      <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data"
        class="space-y-5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-5">
    @csrf

    {{-- Título --}}
    <div>
      <label for="title" class="block font-semibold mb-1">Título <span class="text-rose-600">*</span></label>
      <input id="title" name="title" required
             value="{{ old('title') }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2 text-slate-900
                    placeholder-slate-500 focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @error('title')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Resumo --}}
    <div>
      <label for="summary" class="block font-semibold mb-1">Resumo <span class="text-rose-600">*</span></label>
      <input id="summary" name="summary" required
             value="{{ old('summary') }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2 text-slate-900
                    focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @error('summary')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Descrição --}}
    <div>
      <label for="description" class="block font-semibold mb-1">Descrição <span class="text-rose-600">*</span></label>
      <textarea id="description" name="description" rows="6" required
                class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2 text-slate-900
                       focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                       dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">{{ old('description') }}</textarea>
      @error('description')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Website --}}
    <div>
      <label for="website_url" class="block font-semibold mb-1">Site</label>
      <input id="website_url" name="website_url" placeholder="https://"
             value="{{ old('website_url') }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2 text-slate-900
                    focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
      @error('website_url')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    {{-- Equipe (Tom Select) --}}
    <div>
      <label for="collaborators" class="block font-semibold mb-1">Equipe (usuários existentes)</label>
      <select id="collaborators" name="collaborators[]" multiple
              class="w-full rounded-xl border-2 border-slate-300 bg-white px-2 py-2
                     dark:bg-slate-900 dark:border-slate-600">
        {{-- opções serão carregadas via fetch --}}
      </select>
      <p class="mt-1 text-xs text-slate-500">Comece a digitar para buscar. Use Backspace/“x” para remover.</p>
      @error('collaborators')   <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
      @error('collaborators.*') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    {{-- Mídias (imagem/doc/vídeo) --}}
    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <label for="image0" class="block font-semibold mb-1">Imagem</label>
        <input id="image0" type="file" name="images[0]" accept="image/*"
               class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2
                      file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2
                      hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-400
                      dark:bg-slate-900 dark:border-slate-600" />
        @error('images.0')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="document0" class="block font-semibold mb-1">Documento (PDF)</label>
        <input id="document0" type="file" name="documents[0]" accept="application/pdf"
               class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2
                      file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2
                      hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-400
                      dark:bg-slate-900 dark:border-slate-600" />
        @error('documents.0')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
      </div>

      <div class="sm:col-span-2">
        <label for="video0" class="block font-semibold mb-1">Vídeo (URL)</label>
        <input id="video0" name="video_links[0]" value="{{ old('video_links.0') }}"
               placeholder="https://www.youtube.com/watch?v=…"
               class="w-full rounded-xl border-2 border-slate-300 bg-white px-3 py-2
                      focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                      dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600">
        @error('video_links.0')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
      </div>
    </div>

    {{-- Ações --}}
    <div class="flex items-center gap-3 pt-2">
      <button type="submit"
              class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2 text-white
                     shadow-soft hover:brightness-110">
        Criar
      </button>
      <a href="{{ url()->previous() }}"
         class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2
                text-slate-700 hover:bg-slate-100">
        Cancelar
      </a>
    </div>
  </form>
</div>

{{-- Tom Select CSS/JS (CDN) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('collaborators');
  if (!el) return;

  const ts = new TomSelect(el, {
    plugins: ['remove_button'],
    persist: false,
    valueField: 'value',
    labelField: 'text',
    searchField: 'text',
    maxOptions: 20,
    closeAfterSelect: false,
    load: function (query, callback) {
      if (!query.length) return callback();
      const url = `{{ route('api.users.search') }}?q=${encodeURIComponent(query)}&except={{ auth()->id() }}`;
      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(json => callback(json))
        .catch(() => callback());
    },
    render: {
      option: (data) => `<div class="ts-opt">${data.text}</div>`,
      item:   (data) => `<div class="ts-item">${data.text}</div>`,
      no_results: () => '<div class="px-2 py-1 text-sm text-slate-500">Nenhum usuário encontrado</div>',
    },
    onInitialize() {
      @php $prev = collect(old('collaborators', []))->filter()->values(); @endphp
      @foreach($prev as $id)
        this.addOption({ value: '{{ $id }}', text: 'ID {{ $id }}' });
        this.addItem('{{ $id }}', true);
      @endforeach
    }
  });
});
</script>
@endsection
