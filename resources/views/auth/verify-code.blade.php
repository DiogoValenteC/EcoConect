{{-- resources/views/auth/verify-code.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-3">Verificação do cadastro</h1>

  @if(session('status'))
    <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
      {{ session('status') }}
    </div>
  @endif

  <p class="text-slate-600 mb-4">
    Enviamos um código de 4 dígitos para <strong>{{ $email }}</strong>.
    Digite abaixo para concluir seu cadastro.
  </p>

  <form method="POST" action="{{ route('register.verify') }}" class="space-y-3">
    @csrf
    <input name="code" inputmode="numeric" pattern="[0-9]*" maxlength="4"
           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-center text-2xl tracking-widest"
           placeholder="0000" required autofocus>
    @error('code')<div class="text-rose-600 text-sm">{{ $message }}</div>@enderror

    <button class="w-full rounded-xl bg-brand text-white px-4 py-2 hover:brightness-110">
      Verificar
    </button>
  </form>

  <form method="POST" action="{{ route('register.verify.resend') }}" class="mt-3 text-center">
    @csrf
    <button class="text-emerald-700 hover:underline">Reenviar código</button>
  </form>
</div>
@endsection
