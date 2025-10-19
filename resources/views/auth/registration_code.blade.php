@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-3">Confirmar e-mail</h1>

@if(session('status'))
  <div class="mb-3 rounded border border-emerald-200 bg-emerald-50 px-3 py-2 text-emerald-900">
    {{ session('status') }}
  </div>
@endif

<form method="POST" action="{{ route('register.code.verify') }}" class="space-y-3 max-w-sm">
  @csrf
  <label class="block text-sm">Código de 4 dígitos
    <input name="code" inputmode="numeric" pattern="[0-9]*" maxlength="4" required
           class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2">
  </label>
  @error('code') <div class="text-sm text-rose-600">{{ $message }}</div> @enderror

  <div class="flex gap-2">
    <button class="rounded-xl bg-brand text-white px-4 py-2">Verificar</button>
    <form method="POST" action="{{ route('register.code.resend') }}">
      @csrf
      <button type="submit" class="rounded-xl border px-4 py-2">Reenviar código</button>
    </form>
  </div>
</form>
@endsection
