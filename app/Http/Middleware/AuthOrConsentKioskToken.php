<?php

namespace App\Http\Middleware;

use App\Models\StoreDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gates a handful of clientController endpoints (spa_client_show,
 * client_module_list, consent_store) that are shared between staff pages
 * (resources/views/spa/clients.blade.php, temd.blade.php — logged-in
 * session) and the Consent Kiosk's guest-facing form
 * (resources/views/spa/pusher_concent_with_out.blade.php — no Laravel
 * session, only a paired device's bearer token). Neither auth method alone
 * covers both callers, so this accepts either: an authenticated session
 * passes straight through, otherwise a valid, active kiosk device token
 * (same store_devices lookup as StoreKioskDeviceAuth — Consent Kiosk
 * tablets are just another purpose on that same table) is required.
 */
class AuthOrConsentKioskToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            return $next($request);
        }

        $token = $request->header('X-Kiosk-Token') ?: $request->query('token');

        if (!empty($token)) {
            $device = StoreDevice::where('token_hash', hash('sha256', $token))->first();

            if ($device && (int) $device->statuses_id === 9) {
                $request->attributes->set('storeDevice', $device);

                return $next($request);
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest(route('login'));
    }
}
