<?php

namespace App\Services;

use App\Models\Host;
use App\Models\HostLine;

class LegacyPlcPollingService
{
    /**
     * Fallback polling pembacaan berat langsung dari tabel `hosts` & `hostlines`.
     */
    public function poll(int $hostId = 1, int $hostLineId = 1): array
    {
        $data = [
            'status' => 'failed',
            'hostLineActive' => 0,
            'data' => null,
        ];

        $host = Host::find($hostId);
        if ($host) {
            $hostLine = HostLine::find($hostLineId);
            if ($hostLine) {
                $data['status'] = 'success';
                $data['data'] = $hostLine;
            }
            $data['hostLineActive'] = HostLine::where('active', 1)->count();
        }

        return $data;
    }
}
