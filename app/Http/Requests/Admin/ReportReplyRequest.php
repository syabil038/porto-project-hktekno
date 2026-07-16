<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReportReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('report.reply') ?? false;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }
}
