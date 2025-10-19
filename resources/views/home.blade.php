{{-- resources/views/projects/index.blade.php --}}
@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Projetos</h1>

<div class="mb-4 flex gap-2">
  <div class="relative flex-1">
    <input id="projectsSearchInput" type="search" name="q"
           value="{{ $q ?? '' }}"
           placeholder="Buscar por nome do projeto…"
           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2
                  focus:outline-none focus:ring-2 focus:ring-emerald-400" />
    <button id="projectsSearchClear" type="button"
            class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
            aria-label="Limpar">×</button>
  </div>

  <button id="projectsSearchBtn" type="button"
          class="rounded-xl bg-brand text-white px-4 py-2 hover:brightness-110">
    Buscar
  </button>
</div>

<div id="projectsList">
  @include('projects._list', ['projects' => $projects, 'q' => $q ?? ''])
</div>

@push('scripts')
<script>
(function () {
  const input = document.getElementById('projectsSearchInput');
  const btn   = document.getElementById('projectsSearchBtn');
  const clear = document.getElementById('projectsSearchClear');
  const list  = document.getElementById('projectsList');

  const base  = "{{ route('projects.index') }}";

  // Torna a região anunciável por leitores de tela
  list.setAttribute('aria-live', 'polite');
  list.setAttribute('aria-busy', 'false');

  function buildUrl(q, pageUrl = null) {
    // Se recebemos uma URL da paginação, preserva e só injeta fragment=1
    if (pageUrl) {
      const u = new URL(pageUrl, window.location.origin);
      if (q) u.searchParams.set('q', q); else u.searchParams.delete('q');
      u.searchParams.set('fragment', '1');
      return u.toString();
    }
    const u = new URL(base, window.location.origin);
    if (q) u.searchParams.set('q', q);
    u.searchParams.set('fragment', '1');
    return u.toString();
  }

  function showLoading() {
    list.dataset.prevHtml = list.innerHTML;
    list.innerHTML = `
      <div class="rounded-xl border border-slate-200 dark:border-slate-700 p-4">
        <div class="animate-pulse space-y-3">
          <div class="h-4 rounded bg-slate-200 dark:bg-slate-700"></div>
          <div class="h-4 rounded bg-slate-200 dark:bg-slate-700 w-5/6"></div>
          <div class="h-4 rounded bg-slate-200 dark:bg-slate-700 w-2/3"></div>
        </div>
      </div>`;
  }

  function render(html) {
    // Se vier a página inteira, extrai apenas #projectsList
    if (html.includes('<html')) {
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const inner = doc.querySelector('#projectsList');
      list.innerHTML = inner ? inner.innerHTML : html;
    } else {
      list.innerHTML = html;
    }
  }

  function runSearch({ fromPagination = false, pageUrl = null } = {}) {
    const q = input.value.trim();
    const url = buildUrl(q, pageUrl);
    list.setAttribute('aria-busy', 'true');
    showLoading();

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
      .then(r => r.text())
      .then(html => {
        render(html);
        // Atualiza a URL da barra (sem fragment)
        const newUrl = q ? `${base}?q=${encodeURIComponent(q)}` : base;
        // Se foi a partir da paginação, empurra histórico; senão substitui
        if (fromPagination) history.pushState({ q }, '', newUrl + (pageUrl && !q ? '' : ''));
        else history.replaceState({ q }, '', newUrl);
      })
      .catch(() => {
        // Em caso de erro, restaura conteúdo anterior se houver
        if (list.dataset.prevHtml) list.innerHTML = list.dataset.prevHtml;
      })
      .finally(() => list.removeAttribute('aria-busy'));
  }

  // Debounce na digitação
  let timer = null;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => runSearch(), 250);
  });

  // Enter no campo dispara busca
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      runSearch();
    }
  });

  // Botões
  btn.addEventListener('click', runSearch);
  clear.addEventListener('click', () => {
    input.value = '';
    runSearch();
    input.focus();
  });

  // Delegação para paginação dentro do #projectsList
  list.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a) return;

    // Intercepta links de paginação (Laravel/Paginator)
    if (a.closest('.pagination') || a.rel === 'next' || a.rel === 'prev' || a.classList.contains('page-link')) {
      e.preventDefault();
      const q = input.value.trim();
      runSearch({ fromPagination: true, pageUrl: a.href, q });
    }
  });

  // Navegação do histórico
  window.addEventListener('popstate', (e) => {
    const q = (e.state && e.state.q) ? e.state.q : (new URL(location.href)).searchParams.get('q') || '';
    input.value = q;
    runSearch();
  });
})();
</script>

@endpush
@endsection
