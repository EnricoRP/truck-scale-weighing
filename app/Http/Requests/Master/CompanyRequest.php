<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'CompanyName' => ['required', 'string', 'max:191'],
            'CompanyAddress' => ['nullable', 'string'],
            'CompanyCity' => ['nullable', 'string', 'max:191'],
            'CompanyCountry' => ['nullable', 'string', 'max:191'],
            'CompanyInitial' => ['nullable', 'string', 'max:191'],
            'Remark' => ['nullable', 'string'],
            'is_edit' => ['nullable'],
            'id_key' => ['nullable', 'string'],
        ];
    }
}
