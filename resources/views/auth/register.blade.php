<x-guest-layout>
  <div class="mx-auto w-full max-w-md rounded-2xl border border-slate-300/80 bg-white p-6 shadow-soft
              dark:bg-slate-800 dark:border-slate-700">
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
      @csrf

      {{-- Name --}}
      <div>
        <x-input-label for="name" :value="__('Name')" class="text-slate-900 dark:text-slate-100"/>
        <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus autocomplete="name"
          class="mt-1 block w-full rounded-xl border-2 border-slate-400/90 bg-white text-slate-900
                 placeholder-slate-500 focus:border-emerald-600 focus:ring-emerald-600
                 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" />
        <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-700 dark:text-rose-400"/>
      </div>

      {{-- Email --}}
      <div>
        <x-input-label for="email" :value="__('Email')" class="text-slate-900 dark:text-slate-100"/>
        <x-text-input id="email" name="email" type="email" :value="old('email')" required autocomplete="username"
          class="mt-1 block w-full rounded-xl border-2 border-slate-400/90 bg-white text-slate-900
                 placeholder-slate-500 focus:border-emerald-600 focus:ring-emerald-600
                 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" />
        <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-700 dark:text-rose-400"/>
      </div>

      {{-- Password --}}
      <div>
        <x-input-label for="password" :value="__('Password')" class="text-slate-900 dark:text-slate-100"/>
        <x-text-input id="password" name="password" type="password" required autocomplete="new-password"
          class="mt-1 block w-full rounded-xl border-2 border-slate-400/90 bg-white text-slate-900
                 placeholder-slate-500 focus:border-emerald-600 focus:ring-emerald-600
                 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" />
        <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-700 dark:text-rose-400"/>
        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
          Use pelo menos 8 caracteres, combinando letras e números.
        </p>
      </div>

      {{-- Confirm Password --}}
      <div>
        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-900 dark:text-slate-100"/>
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
          class="mt-1 block w-full rounded-xl border-2 border-slate-400/90 bg-white text-slate-900
                 placeholder-slate-500 focus:border-emerald-600 focus:ring-emerald-600
                 dark:bg-slate-900 dark:text-slate-100 dark:border-slate-600" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-700 dark:text-rose-400"/>
      </div>

      {{-- Ações --}}
      <div class="flex items-center justify-between">
        <a href="{{ route('login') }}"
           class="text-sm font-medium text-emerald-800 underline underline-offset-2
                  hover:text-emerald-900 dark:text-emerald-300 dark:hover:text-emerald-200">
          {{ __('Already registered?') }}
        </a>

        <x-primary-button
          class="ms-3 bg-emerald-700 hover:bg-emerald-800 text-white tracking-wide
                 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:ring-offset-white
                 dark:focus:ring-offset-slate-800">
          {{ __('Register') }}
        </x-primary-button>
      </div>
    </form>
  </div>
</x-guest-layout>
