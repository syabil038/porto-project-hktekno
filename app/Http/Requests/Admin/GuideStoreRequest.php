<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuideStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('guide.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
