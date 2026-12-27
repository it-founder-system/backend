<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('api') !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($this->user('api')),
            ],
            'university_id' => ['sometimes', 'nullable', 'integer', 'exists:universities,id'],
            'role' => ['prohibited'],
            'password' => ['prohibited'],
            'email_verified_at' => ['prohibited'],
        ];
    }

    /**
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->hasAny(['name', 'email', 'university_id'])) {
                    $validator->errors()->add('profile', 'Provide at least one profile field to update.');
                }
            },
        ];
    }
}
