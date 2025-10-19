<?php

// app/Http/Controllers/Auth/VerifyCodeController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegistrationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class VerifyCodeController extends Controller
{
    public function show(Request $r)
    {
        abort_unless($r->session()->has('pending_user_id'), 404);
        $user = User::findOrFail($r->session()->get('pending_user_id'));

        return view('auth.verify-code', ['email' => $user->email]);
    }

    public function verify(Request $r)
    {
        $r->validate(['code' => ['required','digits:4']]);

        $userId = $r->session()->get('pending_user_id');
        abort_unless($userId, 404);

        $code = VerificationCode::where('user_id',$userId)->latest()->first();

        if (!$code || $code->expires_at->isPast()) {
            return back()->withErrors(['code' => 'Código expirado. Peça um novo.']);
        }

        if ($code->attempts >= 5) {
            return back()->withErrors(['code' => 'Muitas tentativas. Solicite um novo código.']);
        }

        $code->increment('attempts');

        if (! Hash::check($r->code, $code->code_hash)) {
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        // sucesso: verifica o e-mail, limpa sessão e códigos
        $user = User::findOrFail($userId);
        $user->forceFill(['email_verified_at' => now()])->save();
        VerificationCode::where('user_id',$userId)->delete();
        $r->session()->forget('pending_user_id');

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Cadastro verificado com sucesso!');
    }

    public function resend(Request $r)
    {
        $userId = $r->session()->get('pending_user_id');
        abort_unless($userId, 404);

        $user = User::findOrFail($userId);

        $existing = VerificationCode::where('user_id',$userId)->latest()->first();
        if ($existing && $existing->last_sent_at && $existing->last_sent_at->gt(now()->subMinute())) {
            return back()->withErrors(['code' => 'Aguarde um pouco antes de reenviar.']);
        }

        $code    = (string) random_int(1000, 9999);
        $minutes = 10;

        VerificationCode::where('user_id',$userId)->delete();
        VerificationCode::create([
            'user_id'     => $userId,
            'code_hash'   => Hash::make($code),
            'expires_at'  => now()->addMinutes($minutes),
            'attempts'    => 0,
            'last_sent_at'=> now(),
        ]);

        Mail::to($user->email)->send(new RegistrationCodeMail($code, $minutes));

        return back()->with('status', 'Código reenviado para seu e-mail.');
    }
}
