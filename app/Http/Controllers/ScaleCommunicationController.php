<?php

namespace App\Http\Controllers;

use App\Services\LegacyPlcPollingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScaleCommunicationController extends Controller
{
    public function __construct(protected LegacyPlcPollingService $legacyPollingService) {}

    public function getWeight(Request $request): JsonResponse
    {
        $hostId = (int) $request->input('hostID', 1);
        $hostLineId = (int) $request->input('hostLineID', 1);

        return response()->json($this->legacyPollingService->poll($hostId, $hostLineId));
    }
}
