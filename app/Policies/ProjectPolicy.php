<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;


class ProjectPolicy
{
    // Dono OU membro aceito da equipe OU criador vinculado podem EDITAR
    public function update(User $user, Project $project): bool
    {
        if ($project->owner_id === $user->id) return true;

        $isCollab = $project->collaborators()
            ->where('users.id', $user->id)
            ->wherePivot('status', 'accepted')
            ->exists();

        $isCreator = $project->creators()
            ->where('user_id', $user->id) // precisa creators.user_id
            ->exists();

        return $isCollab || $isCreator;
    }

    // Apagar: SOMENTE o criador (owner)
    public function delete(User $user, Project $project): bool
    {
        return $project->owner_id === $user->id;
    }

    // Remover mídia: quem pode editar também pode remover
    public function deleteMedia(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }
}
