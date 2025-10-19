<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsToMany, HasMany, HasOne};

class Conversation extends Model
{
    protected $fillable = ['is_direct'];

    public function participants()
    {
        // REMOVA o withTimestamps()
        return $this->belongsToMany(User::class)
            ->withPivot('last_read_at');   // mantém só o last_read_at
    }

    public function messages()   { return $this->hasMany(Message::class); }
    public function lastMessage(){ return $this->hasOne(Message::class)->latestOfMany(); }
}
