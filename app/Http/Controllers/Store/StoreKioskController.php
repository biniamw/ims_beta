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
     * Roster for the "Who is Signing?" picker shown before the signature
     * pad — the same opt-in list as PIN mode (employees with a store_pin
     * set), just without needing the PIN itself since the drawn signature
     * is the proof; this is what ties a signature approval to a specific
     * employee instead of leaving it anonymous.
     */
    public function officers()
    {
        $officers = DB::table('employees')
            ->whereNotNull('store_pin')
            ->where('Status', 'Active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json(['officers' => $officers]);
    }

    private function approvalMethod(): string
    {
        $method = DB::table('store_kiosk_settings')->value('approval_method');

        return in_array($method, ['pin', 'signature', 'both'], true) ? $method : 'pin';
    }

    public function approve(Request $request)
    {
        $requestId = $request->input('material_issue_request_id');

        if (empty($requestId)) {
            return response()->json(['message' => 'Request is required.'], 422);
        }

        // The server decides what's actually allowed, not the client — a
        // setting change made from another tab takes effect on the very
        // next approval, not just after the kiosk reloads. In 'both' mode
        // either credential is accepted; in single-method mode, submitting
        // the other one is rejected (kept from the original strict check).
        $approvalMethod = $this->approvalMethod();
        $allowSignature = in_array($approvalMethod, ['signature', 'both'], true);
        $allowPin = in_array($approvalMethod, ['pin', 'both'], true);

        $signature = (string) $request->input('signature', '');
        $pin = trim((string) $request->input('pin', ''));

        if ($allowSignature && $signature !== '') {
            if (!str_starts_with($signature, 'data:image/')) {
                return response()->json(['message' => 'A signature is required.'], 422);
            }

            // The kiosk asks "Who is Signing?" before the pad opens so a
            // signature approval can still be tagged to a specific officer
            // (same opt-in roster as PIN mode) — but tolerate it being
            // omitted rather than 422ing, since it's the officer picking
            // their own name, not a required credential.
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

            return $this->finalizeApproval($requestId, $employeeId, $signature, $employeeName);
        }

        if ($allowPin && $pin !== '') {
            // The kiosk has the officer pick their own name (same "Select
            // Your Name" roster used before the signature pad) before the
            // PIN pad opens, so the PIN is checked against that specific
            // employee rather than scanned against every officer's hash —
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
                    return response()->json(['message' => 'Incorrect PIN.'], 401);
                }
            } else {
                $employee = DB::table('employees')
                    ->whereNotNull('store_pin')
                    ->where('Status', 'Active')
                    ->get(['id', 'name', 'store_pin'])
                    ->first(fn ($candidate) => Hash::check($pin, $candidate->store_pin));

                if (!$employee) {
                    return response()->json(['message' => 'Incorrect PIN.'], 401);
                }
            }

            return $this->finalizeApproval($requestId, $employee->id, null, $employee->name);
        }

        if ($approvalMethod === 'signature') {
            return response()->json(['message' => 'A signature is required.'], 422);
        }

        return response()->json(['message' => 'Request and PIN are required.'], 422);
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

        $query = MaterialIssueRequest::where('approved_by_employees_id', $employee->id)
            ->where('statuses_id', MaterialIssueRequest::STATUS_ISSUED);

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
     * Shared by both approval methods: locks the request + decrements
     * stock identically either way. Only the actor identity differs —
     * PIN identifies a specific employee; signature has no employee id
     * (the drawn signature itself is the proof-of-receipt on file instead).
     */
    private function finalizeApproval($requestId, ?int $employeeId, ?string $signature, ?string $employeeName = null)
    {
        $result = DB::transaction(function () use ($requestId, $employeeId, $signature, $employeeName) {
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
                $lastEntry = DB::table('stock_ledger_entries')
                    ->where('regitems_id', $item->regitems_id)
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                $previousBalance = $lastEntry->balance_after ?? 0;
                $newBalance = $previousBalance - (float) $item->qty_requested;

                StockLedgerEntry::create([
                    'regitems_id' => $item->regitems_id,
                    'material_issue_request_id' => $issueRequest->id,
                    'material_issue_item_id' => $item->id,
                    'transaction_type' => 'material_issue',
                    'quantity' => -1 * (float) $item->qty_requested,
                    'balance_after' => $newBalance,
                    'employees_id' => $employeeId,
                ]);

                $regitem = DB::table('regitems')->where('id', $item->regitems_id)->first();
                $qtyDisplay = rtrim(rtrim(sprintf('%.3f', (float) $item->qty_requested), '0'), '.');
                $summaryParts[] = ($regitem->Name ?? ('Item #' . $item->regitems_id)) . ' x' . $qtyDisplay;
            }

            $issueRequest->update([
                'statuses_id' => MaterialIssueRequest::STATUS_ISSUED,
                'approved_by_employees_id' => $employeeId,
                'signature_data' => $signature,
                'approved_at' => now(),
            ]);

            if ($employeeName && $signature) {
                $reason = "Approved by {$employeeName} (Store Officer) via signature. Items issued: " . implode(', ', $summaryParts) . '.';
            } elseif ($employeeName) {
                $reason = "Approved by {$employeeName} (Store Officer). Items issued: " . implode(', ', $summaryParts) . '.';
            } else {
                $reason = 'Approved via kiosk signature (officer not identified). Items issued: ' . implode(', ', $summaryParts) . '.';
            }

            // actions.user_id is a foreign key to `users`, not `employees` —
            // a store officer's PIN/signature identifies an employees.id,
            // which has no relationship to that column (and would only
            // "work" by an id coinciding with an unrelated real user, or
            // hard-fail the whole approval otherwise). The officer's name
            // is already embedded in $reason above, so this stays null —
            // matching how reject() (never has an employee) already logs.
            $this->logMaterialIssueAction(
                $issueRequest->bookings_id,
                'Material Issue Approved',
                'In Service',
                $reason,
                null
            );

            return ['ok' => true];
        });

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], $result['code']);
        }

        return response()->json(['message' => 'Materials issued.']);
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
