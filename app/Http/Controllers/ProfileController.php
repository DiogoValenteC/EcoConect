<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Project;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        // campos simples
        $user->name = $request->string('name');
        $user->bio  = $request->input('bio');

        if ($request->hasFile('avatar')) {
            // salva em storage/app/public/avatars/{id} e acessa por /storage
            $path = $request->file('avatar')->store("avatars/{$user->id}", 'public');
            $user->avatar_path = $path;
        }

        // (só mantenha isto se a coluna role existir)
        // $user->role = $request->boolean('be_collaborator') ? 'collaborator' : 'researcher';

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Perfil atualizado!');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    public function show(User $user, Request $request): View
{
    $viewer = $request->user();

    // capa (1a imagem) e contadores para os cards
    $with = [
        'media' => fn ($m) => $m->where('type','image')
                                ->orderBy('position')
                                ->limit(1),
    ];
    $withCount = [
        'media as images_count'    => fn ($m) => $m->where('type','image'),
        'media as documents_count' => fn ($m) => $m->where('type','document'),
        'media as videos_count'    => fn ($m) => $m->where('type','video'),
    ];

    // Projetos criados por ele
    $owned = Project::query()
        ->where('owner_id', $user->id)
        ->with($with)->withCount($withCount)
        ->orderByDesc('created_at')
        ->paginate(8, ['*'], 'owned_page');   // paginação

    // Projetos em que ele participa (e não é dono)
    $member = Project::query()
        ->where('owner_id', '!=', $user->id)
        ->whereHas('collaborators', fn ($q) => $q
            ->where('users.id', $user->id)
            ->where('project_user.status', 'accepted')
        )
        ->with($with)->withCount($withCount)
        ->orderByDesc('created_at')
        ->paginate(8, ['*'], 'member_page');

    $isMe = $viewer && $viewer->id === $user->id;

    return view('profile.show', compact('user','owned','member','isMe'));
}
}
