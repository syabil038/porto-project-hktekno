<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServerUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('server.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'username' => ['nullable', 'string'],
            'password' => ['nullable', 'string'],
            'root_password' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['online', 'down', 'maintenance', 'discontinued'])],
            'expires_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ];
    }
}
