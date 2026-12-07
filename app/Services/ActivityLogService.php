<?php

namespace App\Services;

use App\Models\Logs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActivityLogService
{
    /**
     * Mencatat aktivitas operasional ke tabel `logs` secara aman (fail-safe).
     */
    public function record(string $message, int|string|null $userId = null, string $type = ''): void
    {
        try {
            $resolvedUserId = $userId ?? Auth::id() ?? '';

            Logs::create([
                'log_type' => $type,
                'logs' => $message,
                'user_id' => (string) $resolvedUserId,
            ]);
        } catch (\Throwable $e) {
            Log::warning('[ActivityLogService] Gagal menulis ke tabel logs: ' . $e->getMessage());
        }
    }
}
