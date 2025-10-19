<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    // app/Http/Requests/UpdateProjectRequest.php
public function rules(): array
{
    return [
        'title'       => ['required','string','min:3','max:120'],
        'summary'     => ['required','string','max:280'],
        'description' => ['required','string','min:20'],
        'website_url' => ['nullable','url','max:255'],

        

        'images'       => ['nullable','array','max:10'],
        'images.*'     => ['file','mimes:jpg,jpeg,png,webp','max:5120'],
        'documents'    => ['nullable','array','max:10'],
        'documents.*'  => ['file','mimes:pdf','max:20480'],

        'video_links'   => ['nullable','array','max:5'],
        'video_links.*' => ['nullable','url','max:500'],

        'collaborators'   => ['nullable','array'],
        'collaborators.*' => ['integer','exists:users,id'],

        'status' => ['required','in:draft,published'],
    ];
}


    public function messages(): array
    {
        return [
            'video_links.*.url' => 'Informe URLs válidas para vídeos.',
        ];
    }
}
