<?php

namespace App\Http\Requests;

use App\Rules\ValidAbn;
use Illuminate\Foundation\Http\FormRequest;

class ValidateABNRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'abn' => ['required', 'digits:11', new ValidAbn()],
        ];
    }
}
