<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // app/Http/Controllers/UserController.php

public function search(Request $request): \Illuminate\Http\JsonResponse
{
    $q      = trim($request->get('q',''));
    $except = (int) $request->get('except', 0);

    $users = User::query()
        ->when($q !== '', fn($w) => $w->where('name','ILIKE',"%{$q}%")
                                     ->orWhere('email','ILIKE',"%{$q}%"))
        ->when($except > 0, fn($w) => $w->where('id','!=',$except))
        ->limit(20)
        ->get(['id','name','email','slug']);     // << inclui slug

    return response()->json([
        'data' => $users->map(fn($u) => [
            'value' => $u->id,
            'text'  => "{$u->name} — {$u->email}",
            'slug'  => $u->slug,                 // << devolve slug
        ]),
    ]);
}


    // app/Http/Controllers/UserController.php


}
