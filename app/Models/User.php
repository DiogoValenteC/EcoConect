<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role','bio','avatar_path','slug'];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $u) {
            if (empty($u->slug)) {
                $u->slug = Str::slug($u->name).'-'.Str::random(6);
            }
        });

        static::updating(function (User $u) {
            if ($u->isDirty('name')) {
                $u->slug = Str::slug($u->name).'-'.Str::random(6);
            }
        });
    }

    /**
     * URL pronta do avatar (útil nas views)
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return asset('storage/'.$this->avatar_path);
        }
        return 'https://ui-avatars.com/api/?name='
            .urlencode($this->name).'&background=EEF2FF&color=1E40AF';
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class)
                    ->withPivot(['role','status'])
                    ->withTimestamps();
    }

    // projetos onde ele é dono (owner_id em projects)
    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'owner_id');
    }

    // atalhos úteis por papel
    public function creatorProjects()
    {
        return $this->projects()->wherePivot('role', 'creator');
    }

    public function collaboratorProjects()
    {
        return $this->projects()->wherePivot('role', 'collaborator');
    }

    public function projectsOwned()     { return $this->hasMany(Project::class, 'owner_id'); }
// App\Models\User.php
    public function projectsCollaborate()
    {
        return $this->belongsToMany(Project::class, 'project_user')
            ->withPivot('status','role')
            ->withTimestamps();
    }
    public function projectsAsCreator()  { return $this->hasManyThrough(Project::class, Creator::class, 'user_id', 'id', 'id', 'project_id'); }

    public function conversations()
    {
        return $this->belongsToMany(\App\Models\Conversation::class)
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function messagesSent()
    {
        return $this->hasMany(\App\Models\Message::class, 'sender_id');
    }

    public function memberProjects()
    {
        return $this->belongsToMany(\App\Models\Project::class, 'project_user')
            ->withPivot(['status','role'])
            ->wherePivot('status', 'accepted');
    }

    // app/Models/User.php
    public function resolveRouteBinding($value, $field = null)
    {
        // Se o campo foi explicitado, respeita
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }

        // Tenta pelo slug sempre
        return $this->where('slug', $value)
            // Só adiciona a condição por ID quando o valor for numérico
            ->when(ctype_digit((string) $value), fn ($q) =>
                $q->orWhere('id', (int) $value)
            )
            ->firstOrFail();
    }

    // app/Models/User.php
    public function verificationCodes() {
        return $this->hasMany(\App\Models\VerificationCode::class);
    }



    }
