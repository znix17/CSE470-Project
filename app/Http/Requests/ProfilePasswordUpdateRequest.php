<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ProfilePasswordUpdateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return auth()->check(); // only logged-in users can update password
    }

    public function rules(): array
    {
        return [
            'password' => [
                'required',
                'confirmed', 
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(), 
            ],
        ];
    }
}

