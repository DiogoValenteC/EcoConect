@extends('layouts.app')

@section('content')
@php
    $avatar = $user->avatar_path
        ? asset('storage/'.$user->avatar_path)
        : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=EEF2FF&color=1E40AF';
@endphp

<div class="max-w-2xl mx-auto">
  <h1 class="text-2xl font-bold mb-4">Editar perfil</h1>

  {{-- Sucesso --}}
  @if(session('success'))
    <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
      {{ session('success') }}
    </div>
  @endif

  {{-- Erros --}}
  @if ($errors->any())
    <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
      <strong>Corrija os campos:</strong>
      <ul class="mt-2 list-disc pl-5 text-sm">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @method('PATCH')

    {{-- Avatar --}}
    <div class="flex items-start gap-4">
      <img id="avatarPreview"
           class="w-28 h-28 rounded-full object-cover border border-slate-200 bg-white"
           src="{{ $avatar }}" alt="Avatar de {{ $user->name }}" />

      <div class="flex-1 min-w-0">
        <label for="avatar" class="block font-semibold mb-1">Avatar</label>
        <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"
               class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm
                      file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2
                      hover:file:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500" />
        <p id="avatarHelp" class="mt-1 text-xs text-slate-500">JPG/PNG/WEBP até 5 MB.</p>
        @error('avatar')<div class="mt-1 text-sm text-rose-600">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Nome --}}
    <div>
      <label for="name" class="block font-semibold mb-1">Nome</label>
      <input id="name" name="name" type="text" required minlength="2" maxlength="100"
             aria-describedby="nameHelp"
             value="{{ old('name',$user->name) }}"
             class="w-full rounded-xl border-2 border-slate-300 bg-white
                    text-slate-900 placeholder-slate-400 px-3 py-2
                    focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                    dark:bg-slate-900 dark:border-slate-700 dark:text-slate-100 dark:placeholder-slate-500" />
      <div id="nameHelp" class="mt-1 text-xs text-slate-500">Entre 2 e 100 caracteres.</div>
      @error('name')<div class="mt-1 text-sm text-rose-600">{{ $message }}</div>@enderror
    </div>

    {{-- Bio --}}
    <div>
      <label for="bio" class="block font-semibold mb-1">Bio</label>
      <textarea id="bio" name="bio" rows="4" maxlength="500"
                aria-describedby="bioHelp"
                class="w-full rounded-xl border-2 border-slate-300 bg-white
                       text-slate-900 placeholder-slate-400 px-3 py-2
                       focus:outline-none focus:border-emerald-600 focus:ring-emerald-600
                       dark:bg-slate-900 dark:border-slate-700 dark:text-slate-100 dark:placeholder-slate-500">{{ old('bio',$user->bio) }}</textarea>
      <div id="bioHelp" class="mt-1 text-xs text-slate-500">Máx. 500 caracteres. (Sem HTML)</div>
      @error('bio')<div class="mt-1 text-sm text-rose-600">{{ $message }}</div>@enderror
    </div>

    {{-- Colaborador --}}
    <div class="flex items-start gap-3">
      <input id="be_collaborator" name="be_collaborator" type="checkbox" value="1"
             class="mt-1 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-600"
             {{ old('be_collaborator', $user->role === 'collaborator') ? 'checked' : '' }}>
      <label for="be_collaborator" class="text-sm text-slate-700">
        Quero colaborar em projetos (define meu papel como “colaborador(a)”).
      </label>
    </div>

    {{-- Ações --}}
    <div class="flex items-center gap-3 pt-2">
      <button type="submit"
              class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2 text-white
                     shadow-soft hover:brightness-110 focus:ring-2 focus:ring-emerald-500">
        Salvar
      </button>
      <a href="{{ route('profile.show', $user->slug) }}"
         class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2
                text-slate-700 hover:bg-slate-100">
        Cancelar
      </a>
    </div>
  </form>
</div>

{{-- Preview do avatar (com revoke do URL pra evitar leak) --}}
<script>
  (function() {
    const input = document.getElementById('avatar');
    const img   = document.getElementById('avatarPreview');
    let lastURL = null;

    input?.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      if (lastURL) URL.revokeObjectURL(lastURL);
      lastURL = URL.createObjectURL(file);
      img.src = lastURL;
    });

    window.addEventListener('beforeunload', () => {
      if (lastURL) URL.revokeObjectURL(lastURL);
    });
  })();
</script>
@endsection
