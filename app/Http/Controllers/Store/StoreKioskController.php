<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\MaterialIssueItem;
use App\Models\MaterialIssueRequest;
use App\Models\StockLedgerEntry;
use App\Models\StoreDevice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StoreKioskController extends Controller
{
    private const REJECT_REASONS = ['out_of_stock', 'wrong_item', 'other'];

    /**
     * The page shell — deliberately not behind `kiosk.token` (see routes/web.php).
     * Only used to display the device name on a fresh ?token= load; a refresh
     * with no query string just renders without one, and the JS re-derives
     * everything else from localStorage.
     */
    public function show(Request $request)
    {
        $token = $request->query('token');
        $device = $token
            ? StoreDevice::where('token_hash', hash('sha256', $token))->where('statuses_id', 9)->first()
            : null;

        $slideshowImages = collect(glob(public_path('spa/*.{jpg,jpeg,png,webp}'), GLOB_BRACE))
            ->reject(fn ($path) => strtolower(basename($path)) === 'logo.png')
            ->map(fn ($path) => asset('spa/' . basename($path)))
            ->values();

        $logoPath = public_path('spa/logo.png');

        return view('store.kiosk', [
            'deviceName' => $device->name ?? '',
            'slideshowImages' => $slideshowImages,
            'logoUrl' => file_exists($logoPath) ? asset('spa/logo.png') : null,
        ]);
    }

    public function pending(Request $request)
    {
        $requests = MaterialIssueRequest::where('statuses_id', MaterialIssueRequest::STATUS_PENDING)
            ->orderBy('id')
            ->get();

        $data = $requests->map(function (MaterialIssueRequest $issueRequest) {
            $service = DB::table('booking_services')->where('id', $issueRequest->booking_service_id)->first();
            $therapist = $service && $service->therapists_id
                ? DB::table('employees')->where('id', $service->therapists_id)->first()
                : null;
            $serviceName = $issueRequest->services_id
                ? optional(DB::table('services')->where('id', $issueRequest->services_id)->first())->ServiceName
                : null;

            $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)->get();
            $itemRows = $items->map(function (MaterialIssueItem $item) {
                $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();

                return [
                    'id' => $item->id,
                    'name' => $regitem->Name ?? ('Item #' . $item->regitems_id),
                    'qty' => rtrim(rtrim(sprintf('%.3f', (float) $item->qty_requested), '0'), '.'),
                    'unit' => $item->unit_label ?: '',
                ];
            })->values();

            return [
                'id' => $issueRequest->id,
                'ticket_no' => $service->ticket_no ?? null,
                'floor' => $service->floor ?? null,
                'therapist_name' => $therapist->name ?? 'N/A',
                'service_name' => $serviceName ?: 'N/A',
                'items' => $itemRows,
                'requested_at' => optional($issueRequest->created_at)->toDateTimeString(),
            ];
        })->values();

        return response()->json([
            'requests' => $data,
            'total_pending' => $data->count(),
            'approval_method' => $this->approvalMethod(),
        ]);
    }

    /**
     * Second queue: requests the store officer already confirmed (stock
     * already deducted) and are now waiting on the receiving therapist.
     * Items show qty_issued (what was actually handed over), not the
     * original qty_requested — the therapist confirms against reality.
     */
    public function pendingReceipt(Request $request)
    {
        $requests = MaterialIssueRequest::where('statuses_id', MaterialIssueRequest::STATUS_STORE_CONFIRMED)
            ->orderBy('id')
            ->get();

        $data = $requests->map(function (MaterialIssueRequest $issueRequest) {
            $service = DB::table('booking_services')->where('id', $issueRequest->booking_service_id)->first();
            $therapist = $service && $service->therapists_id
                ? DB::table('employees')->where('id', $service->therapists_id)->first()
                : null;
            $serviceName = $issueRequest->services_id
                ? optional(DB::table('services')->where('id', $issueRequest->services_id)->first())->ServiceName
                : null;

            $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)
                ->where(function ($query) {
                    $query->whereNull('qty_issued')->orWhere('qty_issued', '>', 0);
                })
                ->get();
            $itemRows = $items->map(function (MaterialIssueItem $item) {
                $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();
                $qty = $item->qty_issued !== null ? $item->qty_issued : $item->qty_requested;

                return [
                    'id' => $item->id,
                    'name' => $regitem->Name ?? ('Item #' . $item->regitems_id),
                    'qty' => rtrim(rtrim(sprintf('%.3f', (float) $qty), '0'), '.'),
                    'unit' => $item->unit_label ?: '',
                ];
            })->values();

            return [
                'id' => $issueRequest->id,
                'ticket_no' => $service->ticket_no ?? null,
                'floor' => $service->floor ?? null,
                'therapist_id' => $service->therapists_id ?? null,
                'therapist_name' => $therapist->name ?? 'N/A',
                'service_name' => $serviceName ?: 'N/A',
                'items' => $itemRows,
                'confirmed_at' => optional($issueRequest->approved_at)->toDateTimeString(),
            ];
        })->values();

        return response()->json([
            'requests' => $data,
            'total_pending' => $data->count(),
            'approval_method' => $this->approvalMethod(),
        ]);
    }

    /**
     * Shared by both the store officer's "Select Your Name" picker (called
     * with no params, unchanged) and the receiver-confirmation picker
     * (called with material_issue_request_id) — when scoped, narrows the
     * roster to just the therapist actually assigned to that request so
     * confirming receipt is a single tap instead of a full roster scroll.
     * Falls back to the full roster (scoped: false) if that therapist has
     * no store_pin set yet or can't be resolved — never dead-ends the kiosk.
     */
    public function officers(Request $request)
    {
        $requestId = $request->query('material_issue_request_id');

        if (!empty($requestId)) {
            $issueRequest = MaterialIssueRequest::find($requestId);
            $service = $issueRequest
                ? DB::table('booking_services')->where('id', $issueRequest->booking_service_id)->first()
                : null;

            if ($service && $service->therapists_id) {
                $therapist = DB::table('employees')
                    ->whereNotNull('store_pin')
                    ->where('Status', 'Active')
                    ->where('id', $service->therapists_id)
                    ->first(['id', 'name']);

                if ($therapist) {
                    return response()->json(['officers' => [$therapist], 'scoped' => true]);
                }
            }
        }

        $officers = DB::table('employees')
            ->whereNotNull('store_pin')
            ->where('Status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json(['officers' => $officers, 'scoped' => false]);
    }

    private function approvalMethod(): string
    {
        $method = DB::table('store_kiosk_settings')->value('approval_method');

        return in_array($method, ['pin', 'signature', 'both'], true) ? $method : 'pin';
    }

    /**
     * Resolves the acting employee + credential from a PIN-or-signature
     * kiosk request, honoring the site's approval_method setting. Shared by
     * the store officer's confirm-issue step and the receiver's
     * confirm-receipt step (per the product decision to reuse the same
     * approval method/UI for both) — the caller decides what to do with
     * the resolved actor. Returns either ['error' => string, 'code' => int]
     * or ['employee_id' => ?int, 'employee_name' => ?string, 'signature' => ?string].
     */
    private function resolveKioskActor(Request $request): array
    {
        // The server decides what's actually allowed, not the client — a
        // setting change made from another tab takes effect on the very
        // next confirmation, not just after the kiosk reloads. In 'both'
        // mode either credential is accepted; in single-method mode,
        // submitting the other one is rejected (kept from the original
        // strict check).
        $approvalMethod = $this->approvalMethod();
        $allowSignature = in_array($approvalMethod, ['signature', 'both'], true);
        $allowPin = in_array($approvalMethod, ['pin', 'both'], true);

        $signature = (string) $request->input('signature', '');
        $pin = trim((string) $request->input('pin', ''));

        if ($allowSignature && $signature !== '') {
            if (!str_starts_with($signature, 'data:image/')) {
                return ['error' => 'A signature is required.', 'code' => 422];
            }

            // The kiosk asks "Who is Signing?" before the pad opens so a
            // signature confirmation can still be tagged to a specific
            // employee (same opt-in roster as PIN mode) — but tolerate it
            // being omitted rather than 422ing, since it's the person
            // picking their own name, not a required credential.
            $employeeId = null;
            $employeeName = null;
            $requestedEmployeeId = $request->input('employee_id');

            if (!empty($requestedEmployeeId)) {
                $employee = DB::table('employees')
                    ->whereNotNull('store_pin')
                    ->where('Status', 'Active')
                    ->where('id', $requestedEmployeeId)
                    ->first(['id', 'name']);

                if ($employee) {
                    $employeeId = $employee->id;
                    $employeeName = $employee->name;
                }
            }

            return ['employee_id' => $employeeId, 'employee_name' => $employeeName, 'signature' => $signature];
        }

        if ($allowPin && $pin !== '') {
            // The kiosk has the person pick their own name (same "Select
            // Your Name" roster used before the signature pad) before the
            // PIN pad opens, so the PIN is checked against that specific
            // employee rather than scanned against every candidate's hash —
            // closes the same PIN-collision cross-account gap fixed for
            // My Transactions. $requestedEmployeeId is still optional here
            // so this endpoint tolerates a caller that skips the picker.
            $requestedEmployeeId = $request->input('employee_id');

            if (!empty($requestedEmployeeId)) {
                $employee = DB::table('employees')
                    ->whereNotNull('store_pin')
                    ->where('Status', 'Active')
                    ->where('id', $requestedEmployeeId)
                    ->first(['id', 'name', 'store_pin']);

                if (!$employee || !Hash::check($pin, $employee->store_pin)) {
                    return ['error' => 'Incorrect PIN.', 'code' => 401];
                }
            } else {
                $employee = DB::table('employees')
                    ->whereNotNull('store_pin')
                    ->where('Status', 'Active')
                    ->get(['id', 'name', 'store_pin'])
                    ->first(fn ($candidate) => Hash::check($pin, $candidate->store_pin));

                if (!$employee) {
                    return ['error' => 'Incorrect PIN.', 'code' => 401];
                }
            }

            return ['employee_id' => $employee->id, 'employee_name' => $employee->name, 'signature' => null];
        }

        if ($approvalMethod === 'signature') {
            return ['error' => 'A signature is required.', 'code' => 422];
        }

        return ['error' => 'Request and PIN are required.', 'code' => 422];
    }

    /**
     * Store officer's step: validates PIN/signature, applies any item
     * qty adjustments from the kiosk, and confirms. This used to be the
     * single "approve" step; it's now the first of two (see
     * finalizeStoreConfirmation()).
     */
    public function confirmIssue(Request $request)
    {
        $requestId = $request->input('material_issue_request_id');

        if (empty($requestId)) {
            return response()->json(['message' => 'Request is required.'], 422);
        }

        $actor = $this->resolveKioskActor($request);

        if (isset($actor['error'])) {
            return response()->json(['message' => $actor['error']], $actor['code']);
        }

        // {id, qty_issued} per line the officer may have reduced/removed —
        // missing/omitted entirely (e.g. a stale kiosk tab) degrades safely
        // to "use the full requested qty for everything".
        $itemAdjustments = collect($request->input('items', []))
            ->filter(fn ($row) => isset($row['id']))
            ->keyBy(fn ($row) => (int) $row['id'])
            ->map(fn ($row) => isset($row['qty_issued']) ? (float) $row['qty_issued'] : null)
            ->filter(fn ($qty) => $qty !== null);

        return $this->finalizeStoreConfirmation(
            $requestId,
            $actor['employee_id'],
            $actor['signature'],
            $actor['employee_name'],
            $itemAdjustments
        );
    }

    /**
     * Receiving therapist's step: same PIN/signature validation as the
     * store officer, but no stock/ledger writes — purely a second sign-off
     * that marks the request fully complete.
     */
    public function confirmReceipt(Request $request)
    {
        $requestId = $request->input('material_issue_request_id');

        if (empty($requestId)) {
            return response()->json(['message' => 'Request is required.'], 422);
        }

        $actor = $this->resolveKioskActor($request);

        if (isset($actor['error'])) {
            return response()->json(['message' => $actor['error']], $actor['code']);
        }

        return $this->finalizeReceiptConfirmation($requestId, $actor['employee_id'], $actor['signature'], $actor['employee_name']);
    }

    /**
     * The kiosk has the officer pick their own name (same roster as the
     * signature "Who is Signing?" picker) and then checks the PIN against
     * that specific employee — rather than scanning every PIN for a match,
     * which would let two officers who happen to share a PIN see each
     * other's history depending on scan order. Signature approvals with no
     * officer selected have no employee id attached and never appear here.
     */
    public function myTransactions(Request $request)
    {
        $employeeId = $request->input('employee_id');
        $pin = trim((string) $request->input('pin', ''));

        if (empty($employeeId) || $pin === '') {
            return response()->json(['message' => 'Select your name and enter your PIN.'], 422);
        }

        $employee = DB::table('employees')
            ->whereNotNull('store_pin')
            ->where('Status', 'Active')
            ->where('id', $employeeId)
            ->first(['id', 'name', 'store_pin']);

        if (!$employee || !Hash::check($pin, $employee->store_pin)) {
            return response()->json(['message' => 'Incorrect PIN.'], 401);
        }

        // Reflects what THIS officer did — a just-store-confirmed handout
        // shouldn't vanish from their own history just because the
        // receiving therapist hasn't separately confirmed yet (which the
        // officer has no visibility into or control over).
        $query = MaterialIssueRequest::where('approved_by_employees_id', $employee->id)
            ->whereIn('statuses_id', [MaterialIssueRequest::STATUS_STORE_CONFIRMED, MaterialIssueRequest::STATUS_ISSUED]);

        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        if (!empty($dateFrom)) {
            $query->whereDate('approved_at', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('approved_at', '<=', $dateTo);
        }

        $requests = $query->orderByDesc('approved_at')->limit(100)->get();

        $data = $requests->map(function (MaterialIssueRequest $issueRequest) {
            $service = DB::table('booking_services')->where('id', $issueRequest->booking_service_id)->first();
            $serviceName = $issueRequest->services_id
                ? optional(DB::table('services')->where('id', $issueRequest->services_id)->first())->ServiceName
                : null;

            $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)->get();
            $itemRows = $items->map(function (MaterialIssueItem $item) {
                $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();

                return [
                    'name' => $regitem->Name ?? ('Item #' . $item->regitems_id),
                    'qty' => rtrim(rtrim(sprintf('%.3f', (float) $item->qty_requested), '0'), '.'),
                    'unit' => $item->unit_label ?: '',
                ];
            })->values();

            return [
                'id' => $issueRequest->id,
                'ticket_no' => $service->ticket_no ?? null,
                'floor' => $service->floor ?? null,
                'service_name' => $serviceName ?: 'N/A',
                'items' => $itemRows,
                'approved_at' => optional($issueRequest->approved_at)->format('M d, Y g:i A'),
            ];
        })->values();

        return response()->json([
            'employee_name' => $employee->name,
            'transactions' => $data,
        ]);
    }

    /**
     * Step 1 of 2: locks the request, applies the officer's per-item
     * adjustments, decrements stock, and moves the request to
     * STORE_CONFIRMED (not ISSUED — that's now finalizeReceiptConfirmation()'s
     * job). Shared by both PIN and signature confirmation — only the actor
     * identity differs (PIN identifies a specific employee; signature has
     * no employee id unless one was optionally picked).
     *
     * Public: also called from Booking\booking's treatmentPackageIssue() —
     * the Treatment Package admin page's own "Issue" action reuses this
     * same stock-deducting logic instead of re-implementing it, just with
     * the logged-in admin user's own employee id standing in for a PIN/
     * signature (that page is already behind an authenticated session, not
     * an anonymous kiosk device).
     */
    public function finalizeStoreConfirmation($requestId, ?int $employeeId, ?string $signature, ?string $employeeName, $itemAdjustments = null, ?string $reasonOverride = null)
    {
        $itemAdjustments = $itemAdjustments ?? collect();

        $result = DB::transaction(function () use ($requestId, $employeeId, $signature, $employeeName, $itemAdjustments, $reasonOverride) {
            $issueRequest = MaterialIssueRequest::where('id', $requestId)->lockForUpdate()->first();

            if (!$issueRequest) {
                return ['error' => 'Request not found.', 'code' => 404];
            }

            if ($issueRequest->statuses_id !== MaterialIssueRequest::STATUS_PENDING) {
                return ['error' => 'This request has already been handled.', 'code' => 409];
            }

            $items = MaterialIssueItem::where('material_issue_request_id', $issueRequest->id)->get();
            $summaryParts = [];

            foreach ($items as $item) {
                $requestedQty = (float) $item->qty_requested;
                // Server-side clamp — never trust the client to not exceed
                // what was actually requested. Missing from the payload
                // (item untouched by the officer) falls back to the full
                // requested qty.
                $adjusted = $itemAdjustments->has($item->id) ? (float) $itemAdjustments->get($item->id) : $requestedQty;
                $qtyIssued = max(0.0, min($requestedQty, $adjusted));

                $item->update(['qty_issued' => $qtyIssued]);

                $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();
                $itemName = $regitem->Name ?? ('Item #' . $item->regitems_id);

                if ($qtyIssued <= 0) {
                    $summaryParts[] = $itemName . ' (not issued — removed by officer)';
                    continue;
                }

                $lastEntry = DB::table('stock_ledger_entries')
                    ->where('regitems_id', $item->regitems_id)
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                $previousBalance = $lastEntry->balance_after ?? 0;
                $newBalance = $previousBalance - $qtyIssued;

                StockLedgerEntry::create([
                    'regitems_id' => $item->regitems_id,
                    'material_issue_request_id' => $issueRequest->id,
                    'material_issue_item_id' => $item->id,
                    'transaction_type' => 'material_issue',
                    'quantity' => -1 * $qtyIssued,
                    'balance_after' => $newBalance,
                    'employees_id' => $employeeId,
                ]);

                $qtyDisplay = rtrim(rtrim(sprintf('%.3f', $qtyIssued), '0'), '.');
                $summaryParts[] = $qtyIssued < $requestedQty
                    ? $itemName . ' x' . $qtyDisplay . ' (requested ' . rtrim(rtrim(sprintf('%.3f', $requestedQty), '0'), '.') . ')'
                    : $itemName . ' x' . $qtyDisplay;
            }

            $issueRequest->update([
                'statuses_id' => MaterialIssueRequest::STATUS_STORE_CONFIRMED,
                'approved_by_employees_id' => $employeeId,
                'signature_data' => $signature,
                'approved_at' => now(),
            ]);

            // Treatment Package's own Issue action requires the admin to
            // type an actual reason instead of accepting this auto-composed
            // summary — the kiosk device has no reason-typing UI, so its
            // own flow (reasonOverride null) keeps the auto-generated text.
            if ($reasonOverride !== null && trim($reasonOverride) !== '') {
                $reason = trim($reasonOverride);
            } elseif ($employeeName && $signature) {
                $reason = "Confirmed by {$employeeName} (Store Officer) via signature. Items issued: " . implode(', ', $summaryParts) . '.';
            } elseif ($employeeName) {
                $reason = "Confirmed by {$employeeName} (Store Officer). Items issued: " . implode(', ', $summaryParts) . '.';
            } else {
                $reason = 'Confirmed via kiosk signature (officer not identified). Items issued: ' . implode(', ', $summaryParts) . '.';
            }

            // actions.user_id is a foreign key to `users`, not `employees` —
            // a store officer's PIN/signature identifies an employees.id,
            // which has no relationship to that column (and would only
            // "work" by an id coinciding with an unrelated real user, or
            // hard-fail the whole confirmation otherwise). The officer's
            // name is already embedded in $reason above, so this stays
            // null — matching how reject() (never has an employee) logs.
            $this->logMaterialIssueAction(
                $issueRequest->bookings_id,
                'Material Issue - Store Confirmed',
                'In Service',
                $reason,
                null
            );

            return ['ok' => true];
        });

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], $result['code']);
        }

        return response()->json(['message' => 'Materials confirmed — awaiting receiver confirmation.']);
    }

    /**
     * Receiver's step — purely a second sign-off, no ledger writes. Only
     * reachable while STORE_CONFIRMED (still PENDING => store hasn't acted
     * yet; already ISSUED => already fully received).
     *
     * Public: also called from Booking\booking's treatmentPackageIssue(),
     * chained right after finalizeStoreConfirmation() — see that method's
     * own docblock.
     */
    public function finalizeReceiptConfirmation($requestId, ?int $employeeId, ?string $signature, ?string $employeeName, ?string $reasonOverride = null)
    {
        $result = DB::transaction(function () use ($requestId, $employeeId, $signature, $employeeName, $reasonOverride) {
            $issueRequest = MaterialIssueRequest::where('id', $requestId)->lockForUpdate()->first();

            if (!$issueRequest) {
                return ['error' => 'Request not found.', 'code' => 404];
            }

            if ($issueRequest->statuses_id === MaterialIssueRequest::STATUS_PENDING) {
                return ['error' => 'This request is still awaiting store confirmation.', 'code' => 409];
            }

            if ($issueRequest->statuses_id !== MaterialIssueRequest::STATUS_STORE_CONFIRMED) {
                return ['error' => 'This request has already been fully received.', 'code' => 409];
            }

            $issueRequest->update([
                'statuses_id' => MaterialIssueRequest::STATUS_ISSUED,
                'received_by_employees_id' => $employeeId,
                'received_at' => now(),
                'received_signature_data' => $signature,
            ]);

            if ($reasonOverride !== null && trim($reasonOverride) !== '') {
                $reason = trim($reasonOverride);
            } elseif ($employeeName && $signature) {
                $reason = "Received by {$employeeName} via signature.";
            } elseif ($employeeName) {
                $reason = "Received by {$employeeName}.";
            } else {
                $reason = 'Received via kiosk signature (recipient not identified).';
            }

            $this->logMaterialIssueAction(
                $issueRequest->bookings_id,
                'Material Issue Received',
                'In Service',
                $reason,
                null
            );

            return ['ok' => true];
        });

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], $result['code']);
        }

        return response()->json(['message' => 'Receipt confirmed.']);
    }

    public function reject(Request $request)
    {
        $requestId = $request->input('material_issue_request_id');
        $reason = $request->input('reason');

        if (empty($requestId) || !in_array($reason, self::REJECT_REASONS, true)) {
            return response()->json(['message' => 'Request and a valid reason are required.'], 422);
        }

        $device = $request->attributes->get('storeDevice');

        $result = DB::transaction(function () use ($requestId, $reason, $device) {
            $issueRequest = MaterialIssueRequest::where('id', $requestId)->lockForUpdate()->first();

            if (!$issueRequest) {
                return ['error' => 'Request not found.', 'code' => 404];
            }

            if ($issueRequest->statuses_id !== MaterialIssueRequest::STATUS_PENDING) {
                return ['error' => 'This request has already been handled.', 'code' => 409];
            }

            $issueRequest->update([
                'statuses_id' => MaterialIssueRequest::STATUS_REJECTED,
                'rejected_by_store_device_id' => $device->id ?? null,
                'rejected_at' => now(),
                'reason' => $reason,
            ]);

            $this->logMaterialIssueAction(
                $issueRequest->bookings_id,
                'Material Issue Rejected',
                'In Service',
                'Rejected via store kiosk (' . ($device->name ?? 'unknown device') . "). Reason: {$reason}.",
                null
            );

            return ['ok' => true];
        });

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], $result['code']);
        }

        return response()->json(['message' => 'Request rejected.']);
    }

    /**
     * Writes into the same `actions` table/shape as Booking\booking's
     * logBookingAction(), so kiosk events surface in the existing
     * per-booking "View User Log" timeline with no frontend change.
     */
    private function logMaterialIssueAction($bookingId, string $action, string $status, string $reason, ?int $userId): void
    {
        DB::table('actions')->insert([
            'user_id' => $userId,
            'pageid' => $bookingId,
            'pagename' => 'booking',
            'action' => $action,
            'status' => $status,
            'reason' => $reason,
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
