<?php

use Illuminate\Support\Facades\Route;
// Importa o nosso controller de registro
use App\Http\Controllers\Auth\RegisteredUserController;
// Importa os controllers que o Laravel precisa para a verificação de e-mail
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aqui é onde pode registar as rotas web para a sua aplicação.
|
*/

// A sua rota para a página de perfil (página inicial) foi mantida
Route::get('/', function () {
    return view('users.perfil');
});

// Rota para MOSTRAR o formulário de cadastro
Route::get('/cadastro', [RegisteredUserController::class, 'create'])->name('register');

// Rota para PROCESSAR os dados do formulário
Route::post('/cadastro', [RegisteredUserController::class, 'store']);

// Rota do painel de controlo, para onde o utilizador vai após o registo
Route::get('/dashboard', function () {
    return '<h1>Login bem-sucedido!</h1><p>Está no seu painel de controlo. Esta página só pode ser vista por utilizadores com login feito e e-mail verificado.</p>';
})->middleware(['auth', 'verified'])->name('dashboard');


// --- ROTAS DE VERIFICAÇÃO DE E-MAIL ---

// Rota que mostra a página "Por favor, verifique o seu e-mail"
Route::get('/verify-email', EmailVerificationPromptController::class)
    ->middleware('auth')
    ->name('verification.notice');

// Rota que o link do e-mail acede para de facto verificar o utilizador
Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['auth', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

// Rota para reenviar o e-mail de verificação
Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

