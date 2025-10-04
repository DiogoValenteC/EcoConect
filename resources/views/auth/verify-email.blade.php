@extends('layouts.app')

@section('title', 'Verificar E-mail')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-gray-800">Verifique seu endereço de e-mail</h2>

        <p class="text-sm text-center text-gray-600">
            Obrigado por se inscrever! Antes de começar, você poderia verificar seu endereço de e-mail clicando no link que acabamos de enviar para você? Se você não recebeu o e-mail, teremos o prazer de lhe enviar outro.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 font-medium text-sm text-center text-green-600">
                Um novo link de verificação foi enviado para o endereço de e-mail que você forneceu durante o registro.
            </div>
        @endif

        <div class="flex items-center justify-between mt-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Reenviar E-mail de Verificação
                </button>
            </form>

            {{-- Adicione uma rota de logout se não tiver uma --}}
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="text-sm text-gray-600 underline hover:text-gray-900">
                    Sair
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

