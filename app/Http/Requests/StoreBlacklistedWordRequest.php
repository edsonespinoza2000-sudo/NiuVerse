<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlacklistedWordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'word' => ['required', 'string', 'max:100', 'unique:blacklisted_words,word'],
            'type' => ['required', 'in:word,tag'],
        ];
    }
}
