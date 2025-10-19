<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Http\UploadedFile;

class MediaService
{
    public function storeImage(Project $project, UploadedFile $file, int $position): void
    {
        $path = $file->store("projects/{$project->id}/images", 'public');

        $project->media()->create([
            'type'          => 'image',
            'path'          => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime'          => $file->getMimeType(),
            'size'          => $file->getSize(),
            'position'      => $position,
        ]);
    }

    public function storeDocument(Project $project, UploadedFile $file, int $position): void
    {
        $path = $file->store("projects/{$project->id}/documents", 'public');

        $project->media()->create([
            'type'          => 'document',
            'path'          => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime'          => $file->getMimeType(),
            'size'          => $file->getSize(),
            'position'      => $position,
        ]);
    }

    public function attachVideoLink(Project $project, string $url, int $position): void
    {
        $project->media()->create([
            'type'       => 'video',
            'path'       => $url,
            'is_external'=> true,
            'mime'       => 'text/url',
            'size'       => 0,
            'position'   => $position,
        ]);
    }
}
