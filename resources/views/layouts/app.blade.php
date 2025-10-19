<!doctype html>
<html lang="pt-br" class="scroll-smooth">
<head>
  <meta charset="utf-8" />
  <title>@yield('title', 'EcoConect')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  {{-- 1) Tema escuro/claro antes do primeiro paint --}}
  <script>
    (function () {
      var t = localStorage.getItem('theme');
      if (t === 'dark') document.documentElement.classList.add('dark');
    })();
  </script>

  {{-- 2) Cores base imediatas (evita flash branco) --}}
  <style>
    html { color-scheme: light dark; }
    html:not(.dark) body { background:#f8fafc; color:#0f172a; }
    html.dark        body { background:#0f172a; color:#e5e7eb; }
    body { opacity:0; transition: opacity .08s linear; }
  </style>
  <script>
    (function(){function show(){document.body.style.opacity='1'}
      if(document.readyState!=='loading') show();
      else document.addEventListener('DOMContentLoaded', show);
      setTimeout(show, 400);
    })();
  </script>

  {{-- Tom Select CSS --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css">
  @stack('styles')

  {{-- Vite (carrega app.js + twind.js) --}}
  @vite(['resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100">
  {{-- Navbar --}}
  @include('components._navbar')

  {{-- Conteúdo --}}
  <main class="max-w-[920px] mx-auto my-6 px-4">
    @yield('content')
  </main>

  {{-- Tom Select JS --}}
  <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

  {{-- Alternar tema --}}
  <script>
    document.getElementById('themeToggle')?.addEventListener('click', () => {
      const root = document.documentElement;
      const dark = root.classList.toggle('dark');
      localStorage.setItem('theme', dark ? 'dark' : 'light');
    });
  </script>

  @stack('scripts')
</body>
</html>
