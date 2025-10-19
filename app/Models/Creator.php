<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Creator extends Model
{
    protected $fillable = ['project_id','name','url','position'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
