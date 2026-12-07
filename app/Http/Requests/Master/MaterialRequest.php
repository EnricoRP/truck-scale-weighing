<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'MaterialName' => ['required', 'string'],
            'Type' => ['nullable', 'string', 'max:191'],
            'Category' => ['nullable', 'string', 'max:191'],
            'Remark' => ['nullable', 'string'],
            'is_edit' => ['nullable'],
            'id_key' => ['nullable', 'string'],
        ];
    }
}
