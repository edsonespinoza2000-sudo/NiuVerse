<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\BlacklistedWord;
use Illuminate\Validation\Rule;


class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:1000', function ($attribute, $value, $fail) {
                $blacklisted = BlacklistedWord::where('type', 'word')->pluck('word');
                foreach ($blacklisted as $word) {
                    if (stripos($value, $word) !== false) {
                        $fail('El contenido incluye una palabra no permitida.');
                    }
                }
            }],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ];
    }
}