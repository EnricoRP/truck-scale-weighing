<?php

namespace App\Http\Requests\Weighing;

use Illuminate\Foundation\Http\FormRequest;

class CreateManualWeighingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'TransactionDate' => ['required', 'string'],
            'TruckNo' => ['required', 'string', 'max:191'],
            'CompanyID' => ['required', 'string', 'max:191'],
            'MaterialID' => ['required', 'string', 'max:191'],
            'DriverName' => ['required', 'string', 'max:191'],
            'Remark1' => ['nullable', 'string'],
            'Gross' => ['required', 'numeric', 'min:0'],
            'Tare' => ['required', 'numeric', 'min:0'],
            'Nett' => ['required', 'numeric', 'min:0'],
        ];
    }
}
