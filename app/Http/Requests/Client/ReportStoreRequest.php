<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->can('my-report.create') || $this->user()?->can('report.create')) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['website', 'server', 'database', 'guide', 'other'])],
            'urgency' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'description' => ['required', 'string'],
        ];
    }
}
