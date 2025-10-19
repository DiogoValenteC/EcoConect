<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Auth\RegistrationCodeController;
use App\Http\Controllers\Auth\VerifyCodeController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::middleware('auth')->get('/projetos/me', [ProjectController::class, 'mine'])
    ->name('projects.mine');

    // routes/web.php


// routes/web.php



Route::get('/registrar/codigo', [VerifyCodeController::class, 'show'])->name('register.code.form');
Route::post('/registrar/codigo', [VerifyCodeController::class, 'verify'])->name('register.code.verify');


Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    // fluxo do código por e-mail
    Route::get('registrar/verificar', [VerifyCodeController::class, 'show'])->name('register.code.form');
    Route::post('registrar/verificar', [VerifyCodeController::class, 'verify'])->name('register.code.verify');
    Route::post('registrar/verificar/reenviar', [VerifyCodeController::class, 'resend'])->name('register.code.resend');
});



Route::get('/projetos/buscar', [ProjectController::class, 'search'])
    ->name('projects.search');
    
// Home
Route::get('/', [ProjectController::class, 'home'])->name('home');

Route::get ('/projetos/criar', [ProjectController::class, 'create'])->name('projects.create');

// Lista pública de projetos e detalhe público por slug
Route::get('/projetos',        [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projetos/{slug}', [ProjectController::class, 'show'])->name('projects.show');

// (Opcional) download controlado de PDFs — implemente ProjectController@download
Route::get('/projetos/{slug}/docs/{media}', [ProjectController::class, 'download'])
    ->whereNumber('media')
    ->name('projects.download');

// Dashboard (só exemplo do Breeze)
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Perfil público por slug (apenas uma vez)
Route::get('/perfil/{user}', [ProfileController::class, 'show'])

    ->name('profile.show');

// ===== Rotas autenticadas =====
Route::middleware('auth')->group(function () {

    // Perfil (Breeze)
    Route::get   ('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch ('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mensagens',          [MessageController::class, 'inbox'])->name('messages.inbox');
    Route::get('/mensagens/@{slug}',  [MessageController::class, 'thread'])->name('messages.thread'); // slug do destinatário
    Route::post('/mensagens/@{user}', [MessageController::class, 'send'])->name('messages.send');     // {user} = id (model binding)
    
     Route::get('/api/users/search', [\App\Http\Controllers\UserController::class, 'search'])
        ->name('api.users.search');


    // Criar projeto
    
    Route::post('/projetos',       [ProjectController::class, 'store'])->name('projects.store');

    // (Opcional) visualização interna/admin por binding em inglês — não conflita com /projetos
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.admin.show');

    // Editar/Atualizar/Apagar projeto (somente quem tem permissão via Policy)
    Route::get   ('/projetos/{slug}/editar',           [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put   ('/projetos/{slug}',                  [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projetos/{slug}/media/{media}',    [ProjectController::class, 'destroyMedia'])
        ->whereNumber('media')
        ->name('projects.media.destroy');
    Route::delete('/projetos/{slug}',                  [ProjectController::class, 'destroy'])->name('projects.destroy');
});

require __DIR__.'/auth.php';
