<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class StoreArtistApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'social_link' => $this->filled('social_link') ? $this->input('social_link') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'surname' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'collaboration_area' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:50'],
            'social_link' => ['nullable', 'url', 'max:500'],
            'message' => ['nullable', 'string', 'max:10000'],
            'portfolio' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp'],
        ];
    }
}
