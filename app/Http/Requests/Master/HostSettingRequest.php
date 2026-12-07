<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class HostSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'host_name' => ['required', 'string', 'max:191'],
            'host_ip' => ['required', 'string', 'max:191'],
            'host_port_plc' => ['required', 'integer', 'min:1', 'max:65535'],
            'host_line' => ['required', 'string', 'max:191'],
            'read_start_addr' => ['required', 'string', 'max:191'],
            'read_realtime_addr' => ['required', 'string', 'max:191'],
            'write_flag_addr' => ['required', 'string', 'max:191'],
            'write_flag' => ['required', 'string', 'max:191'],
        ];
    }
}
