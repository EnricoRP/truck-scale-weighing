<?php

namespace App\Http\Requests\Weighing;

use Illuminate\Foundation\Http\FormRequest;

class StoreWeighingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'TransactionID' => ['required', 'string'],
            'TruckNo' => ['required', 'string', 'max:191'],
            'CompanyID' => ['required', 'string', 'max:191'],
            'MaterialID' => ['required', 'string', 'max:191'],
            'DriverName' => ['required', 'string', 'max:191'],
            'Remark1' => ['nullable', 'string'],
            'Gross' => ['nullable', 'numeric', 'min:0'],
            'Tare' => ['nullable', 'numeric', 'min:0'],
            'Nett' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
