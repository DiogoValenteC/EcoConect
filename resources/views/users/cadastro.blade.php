@extends('layouts.app')

@section('title', 'Criar Conta')

{{-- Removi as seções de NavBar e Footer para focar no conteúdo, 
   mas você pode mantê-las se o seu layout 'app' não as incluir. --}}

@section('content')
<div class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-2xl mx-auto">
        <div x-data="unifiedRegisterForm" class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-8 md:p-12">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Criar sua Conta</h1>
                <p class="text-gray-600 mb-8">Escolha seu perfil e comece a colaborar.</p>
                
                {{-- Exibição de Erros de Validação do Laravel --}}
                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6">
                        <p class="font-bold">Ocorreram alguns erros:</p>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="registerForm" method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="returnTo" x-model="returnTo">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Qual é o seu objetivo na plataforma?</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label @click="role = 'researcher'" :class="{ 'ring-2 ring-indigo-500 border-indigo-500 bg-indigo-50': role === 'researcher' }" class="relative flex p-4 border rounded-lg cursor-pointer transition-all">
                                <input type="radio" name="role" value="researcher" x-model="role" class="h-4 w-4 mt-1 text-indigo-600">
                                <div class="ml-3 text-sm">
                                    <span class="font-medium text-gray-900">Pesquisador(a)</span>
                                    <p class="text-gray-500">Quero criar e gerenciar projetos.</p>
                                </div>
                            </label>
                            <label @click="role = 'collaborator'" :class="{ 'ring-2 ring-indigo-500 border-indigo-500 bg-indigo-50': role === 'collaborator' }" class="relative flex p-4 border rounded-lg cursor-pointer transition-all">
                                <input type="radio" name="role" value="collaborator" x-model="role" class="h-4 w-4 mt-1 text-indigo-600">
                                <div class="ml-3 text-sm">
                                    <span class="font-medium text-gray-900">Colaborador(a)</span>
                                    <p class="text-gray-500">Quero participar de projetos.</p>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                            <input type="password" id="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Senha</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                    </div>
                    
                    <div x-show="role === 'collaborator'" x-transition x-cloak>
                        <label class="block text-sm font-medium text-gray-700">Como pretende colaborar? (Opcional)</label>
                        <select name="collab_intention" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="">Selecione uma opção...</option>
                            <option value="apoio_tecnico">Apoio Técnico</option>
                            <option value="mentoria">Mentoria</option>
                            <option value="divulgacao">Divulgação</option>
                            <option value="outros">Outros</option>
                        </select>
                    </div>

                    <div class="flex items-start">
                        <input id="terms" name="terms" type="checkbox" required class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700">Eu li e aceito os <a href="#" class="text-indigo-600 hover:underline">Termos de Uso e LGPD</a>.</label>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                            Criar Conta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('unifiedRegisterForm', () => ({
        // O old('role') do Laravel define o valor inicial. Se não houver, padrão é 'researcher'
        role: '{{ old('role', 'researcher') }}',
        returnTo: '',
        init() {
            const urlParams = new URLSearchParams(window.location.search);
            this.returnTo = urlParams.get('returnTo') || '';
            
            // Pré-seleciona o role se vier na URL
            const roleFromUrl = urlParams.get('role');
            if(roleFromUrl === 'collaborator' || roleFromUrl === 'researcher') {
                this.role = roleFromUrl;
            }
        }
    }))
})
</script>
@endsection
