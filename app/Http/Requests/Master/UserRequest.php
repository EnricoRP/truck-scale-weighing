<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isEdit = $this->input('is_edit') === 'true' || $this->boolean('is_edit');
        $userId = $this->input('id_key');

        $rules = [
            'name' => ['required', 'string', 'max:191'],
            'user_level' => ['required', 'integer', Rule::in([1, 2, 3])],
            'email' => [
                'required',
                'string',
                'max:191',
                $isEdit ? Rule::unique('users', 'email')->ignore($userId) : 'unique:users,email',
            ],
        ];

        if (!$isEdit) {
            $rules['password'] = ['required', 'string', 'min:6', 'confirmed'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Username wajib diisi.',
            'email.unique' => 'Username sudah terdaftar.',
        ];
    }
}
