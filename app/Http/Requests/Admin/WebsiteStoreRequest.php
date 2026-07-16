<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WebsiteStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('website.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255', Rule::unique('websites', 'address')],
            'server_id' => ['nullable', 'exists:servers,id'],
            'database_connection_id' => ['nullable', 'exists:database_connections,id', Rule::unique('websites', 'database_connection_id')->whereNull('deleted_at')],
            'status' => ['required', Rule::in(['online', 'down', 'maintenance', 'discontinued'])],
            'expires_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
