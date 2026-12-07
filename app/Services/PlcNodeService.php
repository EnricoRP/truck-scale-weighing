<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlcNodeService
{
    public function getBaseUrl(): string
    {
        return rtrim((string) config('values.plc_http_url', 'http://127.0.0.1:8001'), '/');
    }

    public function getStatus(): array
    {
        try {
            $response = Http::timeout(2)->post($this->getBaseUrl() . '/status');
            return $response->json() ?? ['currentClients' => 0];
        } catch (\Throwable $e) {
            return [
                'error' => $e->getMessage(),
                'currentClients' => 0,
            ];
        }
    }

    public function sendAction(string $action): array
    {
        $allowed = ['start', 'restart', 'stop'];
        $target = in_array($action, $allowed, true) ? $action : 'status';

        try {
            $response = Http::timeout(3)->post($this->getBaseUrl() . '/' . $target);
            return $response->json() ?? ['status' => 'success'];
        } catch (\Throwable $e) {
            Log::warning("[PlcNodeService] Gagal menghubungi /{$target}: " . $e->getMessage());
            return [
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }
}
