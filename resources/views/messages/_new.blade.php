<div class="rounded-xl border border-slate-200 dark:border-slate-700 p-4">
  <h3 class="font-semibold mb-2">Nova conversa</h3>
  <label class="text-sm text-slate-600 mb-1 block">Buscar usuário</label>
  <select id="userSearch" placeholder="Digite um nome ou e-mail"></select>
  <p class="text-xs text-slate-500 mt-2">Selecione um usuário para abrir uma conversa.</p>
</div>

@once
  @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css">
  @endpush

  @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
      const el = document.getElementById('userSearch');
      if (!el) return;

      const ts = new TomSelect(el, {
        valueField: 'slug',      // vem do seu endpoint
        labelField: 'text',
        searchField: ['text'],
        create: false,
        maxOptions: 20,
        loadThrottle: 300,
        placeholder: 'Buscar por nome ou e-mail…',
        load: function(query, callback) {
          if (!query.length) return callback();
          fetch(`{{ route('api.users.search') }}?q=${encodeURIComponent(query)}&except={{ auth()->id() }}`, {
            headers: {'X-Requested-With':'XMLHttpRequest'}
          })
          .then(r => r.json())
          .then(res => callback(res.data || []))
          .catch(() => callback());
        },
        onChange: function(slug) {
          if (!slug) return;
          window.location.href = `{{ route('messages.thread', ':slug') }}`.replace(':slug', slug);
        },
        render: {
          option: (data) => `<div>${data.text}</div>`,
          item:   (data) => `<div>${data.text}</div>`,
          no_results: () => '<div class="px-2 py-1 text-sm">Nenhum usuário encontrado</div>',
        }
      });
    });
    </script>
  @endpush
@endonce
