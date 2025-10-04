<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Exibe o formulário de registro.
     */
    public function create()
    {
        return view('users.cadastro');
    }

    /**
     * Lida com uma requisição de registro.
     */
    public function store(Request $request)
    {
        // Validação alinhada com a User Story
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:researcher,collaborator'],
            'terms' => ['accepted'], // 'accepted' garante que o checkbox foi marcado
            'collab_intention' => ['nullable', 'string', 'max:255'], // Opcional
        ]);

        // Lógica para lidar com a intenção de colaboração
        $collab_intention = null;
        if ($request->role === 'collaborator') {
            // Se for colaborador e não marcou nada, o padrão é 'general'
            $collab_intention = $request->collab_intention ?? 'general';
            // Log para auditoria, como solicitado
            Log::info('Intenção de colaboração registrada para o e-mail: ' . $request->email . ' - Intenção: ' . $collab_intention);
        }

        // Cria o usuário com os dados validados
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'collab_intention' => $collab_intention,
            'terms_accepted_at' => now(), // Registra o timestamp do aceite
        ]);

        // Dispara o evento que envia o e-mail de verificação
        event(new Registered($user));

        // Faz o login do novo usuário
        Auth::login($user);

        // Lógica para lidar com o redirecionamento 'returnTo'
        if ($request->filled('returnTo')) {
            return redirect()->to($request->returnTo);
        }

        // Redireciona para um "dashboard" ou página inicial padrão
        return redirect('/dashboard')->with('status', 'Conta criada com sucesso! Por favor, verifique seu e-mail.');
    }
}
