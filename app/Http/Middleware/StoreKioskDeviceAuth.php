<?php

namespace App\Http\Middleware;

use App\Models\StoreDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StoreKioskDeviceAuth
{
    /**
     * Gates the Store Material Issue kiosk surface. There is no Laravel
     * session/user here — a long-random device token (header, or a query
     * param fallback for the very first page load before JS has anything in
     * localStorage) is the entire auth boundary for this route group.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-Kiosk-Token') ?: $request->query('token');

        if (empty($token)) {
            return response()->json([
                'error' => 'missing_token',
                'message' => 'No kiosk token was provided.',
            ], 401);
        }

        // Looked up without the status filter first, so a stale/replaced
        // token (device exists, hash just doesn't match anymore) can be
        // told apart from a genuinely deactivated device — the kiosk shows
        // a different, actionable message for each instead of one generic
        // "disabled" screen for both.
        $device = StoreDevice::where('token_hash', hash('sha256', $token))->first();

        if (!$device) {
            return response()->json([
                'error' => 'invalid_token',
                'message' => "This kiosk's access token is no longer valid. Ask an administrator for a new setup link.",
            ], 401);
        }

        if ((int) $device->statuses_id !== 9) {
            return response()->json([
                'error' => 'device_inactive',
                'message' => 'This kiosk has been deactivated. Contact your administrator to reactivate it.',
            ], 401);
        }

        // Throttle the last_seen write to at most once/minute regardless of
        // how often the kiosk polls, so a 5-8s poll loop doesn't hammer the
        // table with writes.
        if (!$device->last_seen_at || $device->last_seen_at->lt(now()->subSeconds(60))) {
            StoreDevice::where('id', $device->id)->update([
                'last_seen_at' => now(),
                'last_seen_ip' => $request->ip(),
            ]);
        }

        $request->attributes->set('storeDevice', $device);

        return $next($request);
    }
}
