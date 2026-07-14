<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\StoreDevice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class StoreDeviceController extends Controller
{
    private const STATUS_ACTIVE = 9;
    private const STATUS_INACTIVE = 10;

    /**
     * Looks up the real label for a statuses_id from the app's shared
     * `statuses` table (id 9 = Active, id 10 = Inactive) rather than
     * hardcoding the strings — matches the pattern already used elsewhere
     * in this app (e.g. Booking's selectionModeStatusLabel()).
     */
    private function statusName(int $statusesId): string
    {
        static $cache = [];

        if (!array_key_exists($statusesId, $cache)) {
            $cache[$statusesId] = DB::table('statuses')->where('id', $statusesId)->value('StatusName') ?: 'Unknown';
        }

        return $cache[$statusesId];
    }

    private function statusBadge(int $statusesId): string
    {
        $class = $statusesId === self::STATUS_ACTIVE ? 'badge-success' : 'badge-secondary';

        return '<span class="badge ' . $class . '">' . e($this->statusName($statusesId)) . '</span>';
    }

    /**
     * Writes into the same `actions` table other entities in this app log
     * to (pagename discriminator, matches the pattern Booking uses) so a
     * device's history shows in the shared #action-log-universal-modal /
     * setminilog() timeline via the "View User Log" action.
     */
    private function logDeviceAction(int $deviceId, string $action, string $status, string $reason = ''): void
    {
        DB::table('actions')->insert([
            'user_id' => auth()->id(),
            'pageid' => $deviceId,
            'pagename' => 'store_device',
            'action' => $action,
            'status' => $status,
            'reason' => $reason,
            'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function actions($id)
    {
        abort_unless(Gate::allows('StoreKiosk-View'), 403);

        $rows = DB::table('actions')
            ->leftJoin('users', 'actions.user_id', '=', 'users.id')
            ->where('actions.pagename', 'store_device')
            ->where('actions.pageid', $id)
            ->orderByDesc('actions.id')
            ->select('actions.action', 'actions.status', 'actions.reason', 'actions.time', 'users.username as user')
            ->get()
            ->map(fn ($row) => [
                'action' => $row->action,
                'status' => $row->status,
                'reason' => $row->reason,
                'time' => $row->time,
                'user' => $row->user ?: 'System',
            ]);

        return response()->json(['actions' => $rows]);
    }

    public function data()
    {
        abort_unless(Gate::allows('StoreKiosk-View'), 403);

        $devices = StoreDevice::select('id', 'name', 'location_label', 'purpose', 'statuses_id', 'last_seen_at');

        return DataTables::of($devices)
            ->editColumn('purpose', fn ($row) => e(StoreDevice::purposeLabels()[$row->purpose] ?? $row->purpose))
            ->editColumn('statuses_id', fn ($row) => $this->statusBadge((int) $row->statuses_id))
            ->editColumn('last_seen_at', fn ($row) => $row->last_seen_at ? $row->last_seen_at->diffForHumans() : 'Never')
            ->addColumn('action', function ($row) {
                return '<a href="javascript:void(0)" class="store-device-info-btn" data-id="' . $row->id . '" title="View Kiosk Info"><i class="fa-regular fa-circle-info fa-xl" style="color: #00cfe8;"></i></a>';
            })
            ->rawColumns(['statuses_id', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        abort_unless(Gate::allows('StoreKiosk-View'), 403);

        $device = StoreDevice::findOrFail($id);

        return response()->json([
            'id' => $device->id,
            'name' => $device->name,
            'location_label' => $device->location_label,
            'purpose' => $device->purpose,
            'purpose_label' => $device->purposeLabel(),
            'kiosk_path' => $device->kioskPath(),
            'statuses_id' => (int) $device->statuses_id,
            'status_name' => $this->statusName((int) $device->statuses_id),
            'is_active' => (int) $device->statuses_id === self::STATUS_ACTIVE,
            'last_seen_at' => $device->last_seen_at ? $device->last_seen_at->diffForHumans() : 'Never',
            'created_at' => $device->created_at ? $device->created_at->format('M d, Y g:i A') : null,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(Gate::allows('StoreKiosk-Add'), 403);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location_label' => 'nullable|string|max:255',
            'purpose' => 'required|in:' . implode(',', array_keys(StoreDevice::purposeLabels())),
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $rawToken = Str::random(48);

        $device = StoreDevice::create([
            'name' => $request->name,
            'location_label' => $request->location_label,
            'purpose' => $request->purpose,
            'token_hash' => hash('sha256', $rawToken),
            'token_encrypted' => Crypt::encryptString($rawToken),
            'statuses_id' => self::STATUS_ACTIVE,
            'created_by_user_id' => auth()->id(),
        ]);

        $this->logDeviceAction($device->id, 'Device Created', 'Active', "Created kiosk device '{$device->name}' ({$device->purposeLabel()}).");

        // The raw token is only ever available in this one response — only
        // its hash is persisted. kiosk_path tells the frontend which page
        // the tablet's bookmark URL should point at: /store-kiosk (material
        // issue) or /monitor-kiosk (the three monitoring purposes).
        return response()->json([
            'message' => 'Device created.',
            'device_id' => $device->id,
            'token' => $rawToken,
            'kiosk_path' => $device->kioskPath(),
        ]);
    }

    /**
     * Edits the device's name/location only — status and token each have
     * their own dedicated actions (Set as Inactive/Reactivate, Revoke/
     * Regenerate Token) and are deliberately not touched here.
     */
    public function update(Request $request, $id)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $device = StoreDevice::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location_label' => 'nullable|string|max:255',
            'purpose' => 'required|in:' . implode(',', array_keys(StoreDevice::purposeLabels())),
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $oldName = $device->name;
        $oldPurpose = $device->purpose;
        $device->name = $request->name;
        $device->location_label = $request->location_label;
        $device->purpose = $request->purpose;
        $device->save();

        $purposeNote = $oldPurpose !== $device->purpose ? ", purpose: '{$device->purposeLabel()}'" : '';
        $this->logDeviceAction(
            $device->id,
            'Device Info Updated',
            $this->statusName((int) $device->statuses_id),
            "Renamed '{$oldName}' to '{$device->name}'" . ($device->location_label ? ", location: '{$device->location_label}'" : '') . $purposeNote . '.'
        );

        return response()->json(['message' => 'Kiosk information updated.']);
    }

    /**
     * Toggles Set as Inactive / Reactivate. Devices are never deleted —
     * inactive just means the kiosk.token middleware will reject it while
     * preserving the record (and its material issue history).
     */
    public function toggleActive($id)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $device = StoreDevice::findOrFail($id);
        $device->statuses_id = (int) $device->statuses_id === self::STATUS_ACTIVE
            ? self::STATUS_INACTIVE
            : self::STATUS_ACTIVE;
        $device->save();

        $isActive = (int) $device->statuses_id === self::STATUS_ACTIVE;

        $this->logDeviceAction(
            $device->id,
            $isActive ? 'Device Reactivated' : 'Device Set Inactive',
            $this->statusName((int) $device->statuses_id)
        );

        return response()->json([
            'message' => $isActive ? 'Device reactivated.' : 'Device set as inactive.',
            'is_active' => $isActive,
            'statuses_id' => (int) $device->statuses_id,
            'status_name' => $this->statusName((int) $device->statuses_id),
        ]);
    }

    public function regenerateToken($id)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $device = StoreDevice::findOrFail($id);
        $rawToken = Str::random(48);

        $device->token_hash = hash('sha256', $rawToken);
        $device->token_encrypted = Crypt::encryptString($rawToken);
        $device->save();

        $this->logDeviceAction($device->id, 'Token Regenerated', $this->statusName((int) $device->statuses_id));

        return response()->json([
            'message' => 'Token regenerated.',
            'token' => $rawToken,
            'kiosk_path' => $device->kioskPath(),
        ]);
    }

    /**
     * Invalidates the device's current token without issuing a replacement
     * — for "tablet lost/stolen, cut it off now" rather than the softer
     * Set as Inactive (which the device's existing token would still pass
     * once reactivated). A fresh token requires an explicit Regenerate.
     */
    public function revokeToken($id)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $device = StoreDevice::findOrFail($id);
        $device->token_hash = hash('sha256', Str::random(64) . '|revoked|' . $device->id . '|' . now()->timestamp);
        $device->token_encrypted = null;
        $device->save();

        $this->logDeviceAction($device->id, 'Token Revoked', $this->statusName((int) $device->statuses_id));

        return response()->json(['message' => 'Token revoked. Regenerate a new one before this device can be used again.']);
    }

    /**
     * Decrypts the currently-live token for re-displaying a scannable QR /
     * link on an already-paired device (Store Kiosk Information modal) —
     * without touching token_hash, so the tablet's existing session keeps
     * working. Returns null if the device has never had a token or its
     * token was revoked (token_encrypted is cleared in both cases).
     */
    public function revealToken($id)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $device = StoreDevice::findOrFail($id);

        $token = $device->token_encrypted ? Crypt::decryptString($device->token_encrypted) : null;

        return response()->json([
            'token' => $token,
            'kiosk_path' => $device->kioskPath(),
        ]);
    }

    public function getSettings()
    {
        abort_unless(Gate::allows('StoreKiosk-View'), 403);

        $settings = DB::table('store_kiosk_settings')->first();

        return response()->json([
            'approval_method' => $settings->approval_method ?? 'pin',
        ]);
    }

    public function updateSettings(Request $request)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $validator = Validator::make($request->all(), [
            'approval_method' => 'required|in:pin,signature,both',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        DB::table('store_kiosk_settings')->update([
            'approval_method' => $request->approval_method,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Kiosk settings updated.']);
    }

    public function officersData()
    {
        abort_unless(Gate::allows('StoreKiosk-View'), 403);

        $employees = DB::table('employees')
            ->where('Status', 'Active')
            ->select('id', 'name', DB::raw('(store_pin IS NOT NULL) as has_pin'));

        return DataTables::of($employees)
            ->editColumn('has_pin', fn ($row) => $row->has_pin
                ? '<span class="badge badge-success">PIN set</span>'
                : '<span class="badge badge-secondary">No PIN</span>')
            ->addColumn('action', function ($row) {
                $clearBtn = $row->has_pin
                    ? '<a href="javascript:void(0)" class="store-officer-clear-pin btn btn-sm btn-outline-danger" data-id="' . $row->id . '">Clear PIN</a>'
                    : '';

                return '<a href="javascript:void(0)" class="store-officer-set-pin btn btn-sm btn-outline-info" data-id="' . $row->id . '" data-name="' . e($row->name) . '">Set PIN</a> ' . $clearBtn;
            })
            ->rawColumns(['has_pin', 'action'])
            ->make(true);
    }

    public function setOfficerPin(Request $request, $employeeId)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $employee = DB::table('employees')->where('id', $employeeId)->first();

        if (!$employee) {
            return response()->json(['message' => 'Employee not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'pin' => 'required|digits_between:4,6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        DB::table('employees')->where('id', $employeeId)->update([
            'store_pin' => Hash::make($request->pin),
        ]);

        return response()->json(['message' => 'Store PIN set for ' . $employee->name . '.']);
    }

    public function clearOfficerPin($employeeId)
    {
        abort_unless(Gate::allows('StoreKiosk-Edit'), 403);

        $employee = DB::table('employees')->where('id', $employeeId)->first();

        if (!$employee) {
            return response()->json(['message' => 'Employee not found.'], 404);
        }

        DB::table('employees')->where('id', $employeeId)->update(['store_pin' => null]);

        return response()->json(['message' => 'Store PIN cleared for ' . $employee->name . '.']);
    }
}
