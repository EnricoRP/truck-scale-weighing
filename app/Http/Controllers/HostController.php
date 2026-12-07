<?php

namespace App\Http\Controllers;

use App\Http\Requests\Master\HostSettingRequest;
use App\Models\Host;
use App\Models\HostLine;
use App\Services\PlcNodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HostController extends Controller
{
    public function __construct(protected PlcNodeService $plcNodeService) {}

    public function index(): Response
    {
        $host = Host::find(1);
        if (!$host) {
            $host = Host::create([
                'id' => 1,
                'host_name' => 'Main host',
                'host_ip' => '127.0.0.1',
                'host_port_plc' => 9600,
            ]);
        }

        $hostLine = HostLine::find(1);
        if (!$hostLine) {
            $hostLine = HostLine::create([
                'id' => 1,
                'host_id' => 1,
                'host_line' => 'Timbangan Truck Scale',
                'read_start_addr' => 'D1000',
                'read_realtime_addr' => 'D1010',
                'write_flag_addr' => 'D1021',
                'write_flag' => '20299',
                'read_value' => '',
                'active' => 1,
            ]);
        }

        return Inertia::render('Host/Index', [
            'menu' => 'host',
            'host' => [
                'id' => $host->id,
                'host_name' => $host->host_name,
                'host_ip' => $host->host_ip,
                'host_port_plc' => $host->host_port_plc,
            ],
            'hostLine' => [
                'id' => $hostLine->id,
                'host_line' => $hostLine->host_line,
                'read_start_addr' => $hostLine->read_start_addr,
                'read_realtime_addr' => $hostLine->read_realtime_addr,
                'write_flag_addr' => $hostLine->write_flag_addr,
                'write_flag' => $hostLine->write_flag,
            ],
        ]);
    }

    public function store(HostSettingRequest $request): RedirectResponse
    {
        Host::where('id', 1)->update([
            'host_name' => $request->input('host_name'),
            'host_ip' => $request->input('host_ip'),
            'host_port_plc' => (int) $request->input('host_port_plc'),
            'updatedAt' => date('Y-m-d H:i:s'),
        ]);

        HostLine::where('id', 1)->update([
            'host_line' => $request->input('host_line'),
            'read_start_addr' => $request->input('read_start_addr'),
            'read_realtime_addr' => $request->input('read_realtime_addr'),
            'write_flag_addr' => $request->input('write_flag_addr'),
            'write_flag' => $request->input('write_flag'),
            'updatedAt' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->route('host')->with('success', 'Konfigurasi PLC Host berhasil disimpan.');
    }

    public function serviceAction(Request $request): JsonResponse
    {
        $action = strtolower((string) $request->input('action', 'status'));
        $result = $action === 'status'
            ? $this->plcNodeService->getStatus()
            : $this->plcNodeService->sendAction($action);

        return response()->json([
            'status' => isset($result['error']) ? 'failed' : 'success',
            'data' => $result,
        ]);
    }
}
