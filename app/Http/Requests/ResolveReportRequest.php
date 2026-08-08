<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResolveReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('resolve', $this->route('report'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:reviewed,dismissed'],
            'resolution_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}