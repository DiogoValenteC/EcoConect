<x-guest-layout>
  <x-auth-session-status class="mb-4" :status="session('status')" />

  <div class="mx-auto w-full max-w-md rounded-2xl border border-slate-300/80 bg-white p-6 shadow-soft
              dark:bg-slate-800 dark:border-slate-700">
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
      @csrf

      {{-- Email --}}
      <div>
        <x-input-label for="email" :value="__('Email')" class="text-slate-900 dark:text-slate-100"/>
        <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
          autocomplete="username"
          class="mt-1 block w-full rounded-xl border-2 border-slate-400/90 bg-white text-slate-900
                 placeholder-slate-500 focus:border-emerald-600 focus:ring-emerald-600
                 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" />
        <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-700 dark:text-rose-400"/>
      </div>

      {{-- Password --}}
      <div>
        <x-input-label for="password" :value="__('Password')" class="text-slate-900 dark:text-slate-100"/>
        <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
          class="mt-1 block w-full rounded-xl border-2 border-slate-400/90 bg-white text-slate-900
                 placeholder-slate-500 focus:border-emerald-600 focus:ring-emerald-600
                 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" />
        <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-700 dark:text-rose-400"/>
      </div>

      {{-- Remember --}}
      <label for="remember_me" class="inline-flex items-center gap-2">
        <input id="remember_me" name="remember" type="checkbox"
               class="h-4 w-4 rounded border-slate-500 text-emerald-700 focus:ring-emerald-700
                      dark:border-slate-400" />
        <span class="text-sm text-slate-800 dark:text-slate-200">Remember me</span>
      </label>

      <div class="flex items-center justify-between">
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}"
             class="text-sm font-medium text-emerald-800 underline underline-offset-2
                    hover:text-emerald-900 dark:text-emerald-300 dark:hover:text-emerald-200">
            Forgot your password?
          </a>
        @endif>

        {{-- Botão com alto contraste --}}
        <x-primary-button
          class="ms-3 bg-emerald-700 hover:bg-emerald-800 text-white tracking-wide
                 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:ring-offset-white
                 dark:focus:ring-offset-slate-800">
          {{ __('LOG IN') }}
        </x-primary-button>
      </div>
    </form>

    @if (Route::has('register'))
      <p class="mt-4 text-sm text-slate-700 dark:text-slate-300">
        Não tem conta?
        <a href="{{ route('register') }}"
           class="font-semibold text-emerald-800 underline underline-offset-2
                  hover:text-emerald-900 dark:text-emerald-300 dark:hover:text-emerald-200">
          Cadastre-se
        </a>
      </p>
    @endif
  </div>
</x-guest-layout>
