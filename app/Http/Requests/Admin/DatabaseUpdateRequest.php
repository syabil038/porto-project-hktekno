<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DatabaseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('database.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'server_id' => ['nullable', 'exists:servers,id'],
            'website_id' => ['nullable', 'exists:websites,id'],
            'username' => ['nullable', 'string'],
            'password' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['online', 'down', 'maintenance', 'discontinued'])],
            'description' => ['nullable', 'string'],
        ];
    }
}
