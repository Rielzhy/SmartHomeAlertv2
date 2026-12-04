<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Services\AlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Endpoint yang dipanggil alat IoT. */
class ReadingController extends Controller
{
    public function store(Request $request, AlertService $alerts): JsonResponse
    {
        $token = $request->bearerToken();
        $device = $token ? Device::where('token_hash', hash('sha256', $token))->first() : null;

        if (! $device) {
            return response()->json(['message' => 'Token alat tidak valid.'], 401);
        }

        $data = $request->validate([
            'temperature' => 'required|numeric|between:-40,150',
            'distance_cm' => 'nullable|numeric|between:0,1000',
        ]);

        $reading = $device->readings()->create($data);
        $device->forceFill(['last_seen_at' => now()])->save();
        $alerts->evaluate($device, $reading);

        return response()->json([
            'alarm' => $device->alerts()->where('status', 'active')->exists(),
            'temp_threshold' => $device->temp_threshold,
        ], 201);
    }
}
