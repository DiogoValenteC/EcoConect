<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // importe o User

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id','title','slug','summary','description','website_url',
        'status',        // <- novo
        'views_count',   // <- opcional, já deixo liberado
    ];


    public function media()
    {
        return $this->hasMany(Media::class);
    }

    public function creators()
    {
        return $this->hasMany(Creator::class);
    }

    // membros com permissões (pivot project_user)
    public function members()
    {
        return $this->collaborators();
    }

    public function owners()
    {
        return $this->members()->wherePivot('role', 'owner');
    }

    public function owner(): BelongsTo
{
    return $this->belongsTo(User::class, 'owner_id');
}

    public function creatorsUsers() // criadores que têm conta
    {
        return $this->members()->wherePivot('role', 'creator');
    }

    public function collaborators()
    {
        // se sua pivot chama project_user
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot(['status','role'])
            ->withTimestamps();
    }

    // atalhos úteis
    public function scopeOwnedBy($q, int $userId) {
        return $q->where('owner_id', $userId);
    }

    public function scopeWithCollaborator($q, int $userId, ?string $status = null) {
        return $q->whereHas('collaborators', function ($qq) use ($userId, $status) {
            $qq->whereKey($userId);
            if ($status) $qq->wherePivot('status', $status);
        });
    }


}
