<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $media = $this->route('media');
        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('media', 'title')->ignore($media)],
            'type' => ['required', Rule::in(['anime', 'manga'])],
            'genre' => ['required', 'string', 'max:100'],
            'episodes' => ['nullable', 'integer', 'min:1', 'required_if:type,anime'],
            'chapters' => ['nullable', 'integer', 'min:1', 'required_if:type,manga'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }
}
