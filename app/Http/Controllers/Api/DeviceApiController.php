<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ManagementDevice;
use App\Http\Resources\DeviceResource;
use Illuminate\Http\Request;

class DeviceApiController extends Controller
{
    public function ping(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token required'], 401);
        }

        $device = ManagementDevice::with(['pond.owner'])->where('token', $token)->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $device->update([
            'status' => 'online',
            'last_seen' => now(),
        ]);

        return new DeviceResource($device);
    }
}
