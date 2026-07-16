<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('report.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['pending', 'in_progress', 'rejected', 'resolved'])],
        ];
    }
}
