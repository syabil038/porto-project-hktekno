<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WebsiteUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('website.update') ?? false;
    }

    public function rules(): array
    {
        $websiteId = $this->route('website')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255', Rule::unique('websites', 'address')->ignore($websiteId)],
            'server_id' => ['nullable', 'exists:servers,id'],
            'database_connection_id' => ['nullable', 'exists:database_connections,id', Rule::unique('websites', 'database_connection_id')->ignore($websiteId)->whereNull('deleted_at')],
            'status' => ['required', Rule::in(['online', 'down', 'maintenance', 'discontinued'])],
            'expires_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
