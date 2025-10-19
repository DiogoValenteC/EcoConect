<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // vamos controlar permissão por middleware/policy
    }

    public function rules(): array
    {
        return [
            'title'        => 'required|string|min:3|max:120',
            'summary'      => 'required|string|max:280',
            'description'  => 'required|string|min:20',
            'website_url'  => 'nullable|url|max:255',

            // criadores (crédito público, sem permissão)
            'creators'                 => 'nullable|array|max:10',
            'creators.*.name'          => 'required_with:creators|string|min:2|max:100',
            'creators.*.url'           => 'nullable|url|max:255',

            // mídias
            'images'                   => 'nullable|array|max:10',
            'images.*'                 => 'file|mimes:jpg,jpeg,png,webp|max:5120',   // 5MB
            'documents'                => 'nullable|array|max:10',
            'documents.*'              => 'file|mimes:pdf|max:20480',                // 20MB

            // vídeos (links externos)
            'video_links'              => 'nullable|array|max:5',
            'video_links.*'            => 'nullable|url|max:500',

            // permissões (usuários que podem editar/colaborar)
            'creators_user_ids'        => 'nullable|array|max:10',
            'creators_user_ids.*'      => 'integer|exists:users,id',

            'collaborators'            => 'nullable|array',
            'collaborators.*'          => 'integer|exists:users,id',
        ];
    }

    /**
     * Normalizações leves antes da validação:
     * - garante arrays vazios como []
     * - remove strings vazias de video_links
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'creators'          => $this->input('creators', []) ?: [],
            'images'            => $this->file('images', []) ?: [],
            'documents'         => $this->file('documents', []) ?: [],
            'video_links'       => array_values(array_filter((array) $this->input('video_links', []), fn ($v) => filled($v))),
            'creators_user_ids' => array_values((array) $this->input('creators_user_ids', [])),
            'collaborators'     => array_values((array) $this->input('collaborators', [])),
        ]);
    }

    // (opcional) rótulos mais amigáveis
    public function attributes(): array
    {
        return [
            'title' => 'título',
            'summary' => 'resumo',
            'description' => 'descrição',
            'website_url' => 'site do projeto',
            'creators.*.name' => 'nome do criador',
            'creators.*.url' => 'link do criador',
            'images.*' => 'imagem',
            'documents.*' => 'documento',
            'video_links.*' => 'link de vídeo',
        ];
    }
}
