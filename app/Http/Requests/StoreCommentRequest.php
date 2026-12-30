<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guest_name' => $this->user()
                ? ['nullable', 'string', 'max:100']
                : ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:2000'],
        ];
    }
}
