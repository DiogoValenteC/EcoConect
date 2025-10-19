<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'            => ['required','string','min:2','max:100'],
            'bio'             => ['nullable','string','max:500'],
            'avatar'          => ['nullable','file','mimes:jpg,jpeg,png,webp','max:5120'],
            'be_collaborator' => ['nullable','boolean'],
        ];
    }
}
