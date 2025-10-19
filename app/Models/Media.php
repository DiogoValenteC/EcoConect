<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    // LIBERA os campos que vamos preencher via create()
    protected $fillable = [
        'project_id',
        'type',
        'path',
        'original_name',
        'mime',
        'size',
        'position',
        'is_external',
    ];

    protected $casts = [
        'is_external' => 'boolean',
        'size'        => 'integer',
        'position'    => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
