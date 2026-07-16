<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class ReportReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('my-report.view') ?? false;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }
}
