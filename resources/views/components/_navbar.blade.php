@php
  $linkBase = 'text-sm font-medium px-3 py-2 rounded-lg transition
               text-slate-700 dark:text-slate-200
               hover:text-emerald-800 hover:bg-emerald-50
               dark:hover:text-emerald-200 dark:hover:bg-emerald-900/40';

  $active   = 'bg-emerald-100/80 text-emerald-900 ring-1 ring-emerald-300/60
               dark:bg-emerald-900/40 dark:text-emerald-200 dark:ring-emerald-700/60';
@endphp

<nav class="sticky top-0 z-40 bg-white/80 dark:bg-slate-900/70 backdrop-blur
            border-b border-slate-200 dark:border-slate-700">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex h-14 items-center gap-3">
      {{-- Marca/Logo simples com “eco vibe” --}}
      <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
        <span class="inline-grid place-items-center w-8 h-8 rounded-xl
                     bg-emerald-600 text-white shadow-soft">EC</span>
        <span class="font-semibold">EcoConect</span>
      </a>

      

      {{-- links (desktop) --}}
      <div class="hidden md:flex items-center gap-1 ml-4">
        <a href="{{ route('home') }}"
           class="{{ request()->routeIs('home') ? $linkBase.' '.$active : $linkBase }}">
          Home
        </a>

        <a href="{{ route('projects.mine') }}"
           class="{{ request()->routeIs('projects.mine') ? $linkBase.' '.$active : $linkBase }}">
          Meus projetos
        </a>
      </div>

      <div class="flex-1"></div>

      {{-- selo/propósito (climate) --}}
      <span class="hidden sm:inline-flex items-center gap-1 text-xs
                   px-2 py-1 rounded-full
                   bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200
                   dark:bg-emerald-900/30 dark:text-emerald-200 dark:ring-emerald-800">
        🌿 Impacto Climático
      </span>

      <a href="{{ route('messages.inbox') }}"
        class="inline-flex items-center gap-2 rounded-xl px-3 py-2 border border-slate-200 dark:border-slate-700
                hover:bg-emerald-50 dark:hover:bg-emerald-900/30 text-slate-700 dark:text-slate-200">
        Mensagens
      </a>


      {{-- auth / ações (desktop) --}}
      <div class="hidden md:flex items-center gap-1 ml-3">
        @auth
          <a href="{{ route('profile.edit') }}"
             class="{{ request()->routeIs('profile.edit') ? $linkBase.' '.$active : $linkBase }}">
            Meu perfil
          </a>
          <form class="inline" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="{{ $linkBase }}">Sair</button>
          </form>
        @else
          <a href="{{ route('login') }}"
             class="{{ request()->routeIs('login') ? $linkBase.' '.$active : $linkBase }}">
            Entrar
          </a>
        @endauth

        {{-- botão de tema --}}
        <button id="themeToggle"
                class="ml-2 rounded-lg border border-slate-300 dark:border-slate-700
                       px-2 py-1 text-sm hover:bg-slate-100 dark:hover:bg-slate-800">
          Tema
        </button>
      </div>

      {{-- botão hamburguer (mobile) --}}
      <button id="menuBtn"
              class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg
                     border border-slate-300 dark:border-slate-700
                     hover:bg-slate-100 dark:hover:bg-slate-800"
              aria-label="Abrir menu">
        ☰
      </button>
    </div>
  </div>

  {{-- menu mobile --}}
  <div id="mobileMenu" class="md:hidden hidden border-t border-slate-200 dark:border-slate-700">
    <div class="px-4 py-3 flex flex-col gap-1">
      <a href="{{ route('home') }}"
         class="{{ request()->routeIs('home') ? $linkBase.' '.$active : $linkBase }}"
         aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">
        Home
      </a>

      <a href="{{ route('projects.mine') }}"
         class="{{ request()->routeIs('projects.mine') ? $linkBase.' '.$active : $linkBase }}"
         aria-current="{{ request()->routeIs('projects.mine') ? 'page' : 'false' }}">
        Meus projetos
      </a>

      

      @auth
        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.edit') ? $linkBase.' '.$active : $linkBase }}">
          Meu perfil
        </a>
        <form class="inline" method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="{{ $linkBase }}">Sair</button>
        </form>
      @else
        <a href="{{ route('login') }}"
           class="{{ request()->routeIs('login') ? $linkBase.' '.$active : $linkBase }}">
          Entrar
        </a>
      @endauth

      <button id="themeToggleMobile"
              class="mt-1 rounded-lg border border-slate-300 dark:border-slate-700
                     px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800">
        Tema
      </button>
    </div>
  </div>
</nav>
