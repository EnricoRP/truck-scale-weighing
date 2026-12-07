<?php

namespace App\Http\Requests\Weighing;

use Illuminate\Foundation\Http\FormRequest;

class EditWeighingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'TransactionID' => ['required', 'string'],
            'button' => ['required', 'string', 'in:weighing1,weighing2,weighing_note'],
            'TruckNo' => ['required', 'string', 'max:191'],
            'CompanyID' => ['required', 'string', 'max:191'],
            'MaterialID' => ['required', 'string', 'max:191'],
            'DriverName' => ['required', 'string', 'max:191'],
            'EditReason' => ['required', 'string'],
            'Remark1' => ['nullable', 'string'],
            'Gross' => ['nullable', 'numeric', 'min:0'],
            'Tare' => ['nullable', 'numeric', 'min:0'],
            'Nett' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
