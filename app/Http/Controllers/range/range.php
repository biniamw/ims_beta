<?php

namespace App\Http\Controllers\range;
use App\Models\{
  Membership,
  Module,
  ClientModule,
  concet_spa,
  concet_spa_questions,
  concet_spa_questions_options,
  client_module,
  client_concent,
  client_concent_answer,
  device,
  mqttmessage,
  range_services,
  range_services_details
};
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
class range extends Controller
{
  // public function saveRange(Request $request)
  // {
  //   $is_edit = (int) ($request->is_edit_range ?? 0);
  //   $range = null;
  //   $rangeId = $request->range_id ?? null;
  //   // 1️⃣ Validate main fields
  //   $validator = Validator::make($request->all(), [
  //     'range_name' => [
  //       'required',
  //       'string',
  //       'max:255',
  //       // Unique on 'range_services.name', ignore current range if editing
  //       Rule::unique('range_services', 'name')->ignore($rangeId),
  //     ],
  //     'description_range' => 'nullable|string',
  //     'status_range' => 'required|integer|in:9,10',
  //   ]);

  //   if ($validator->fails()) {
  //     return response()->json(['errors' => $validator->errors()]);
  //   }

  //   // 2️⃣ Validate table rows
  //   $froms = $request->input('ranges.from', []);
  //   $tos = $request->input('ranges.to', []);
  //   $commissions = $request->input('ranges.commission', []);

  //   if (empty($froms) || empty($tos) || empty($commissions)) {
  //     return response()->json(['emptyerror' => true]);
  //   }

  //   foreach ($froms as $i => $from) {
  //     if ($from === '' || $tos[$i] === '' || $commissions[$i] === '') {
  //       return response()->json(['emptyerror' => true]);
  //     }
  //   }

  //   // 3️⃣ Create or update main range
  //   if ($is_edit === 0) {
  //     // CREATE
  //     $range = new range_services();
  //     $range->name = $request->range_name;
  //     $range->description = $request->description_range;
  //     $range->statuses_id = $request->status_range;
  //     $range->users_id = Auth::id();
  //     $range->save();
  //     $actionType = 'Created';
  //   } elseif ($is_edit === 1) {
  //     // UPDATE
  //     if (!$request->range_id) {
  //       return response()->json(['error' => 'Range ID is required for update']);
  //     }

  //     $range = range_services::find($request->range_id);

  //     if (!$range) {
  //       return response()->json(['error' => 'Range not found']);
  //     }

  //     $range->name = $request->range_name;
  //     $range->description = $request->description_range;
  //     $range->statuses_id = $request->status_range;
  //     $range->save();
  //     $actionType = 'Edited';
  //     // 🔥 Delete old details safely
  //     DB::table('range_services_details')
  //       ->where('range_services_id', $range->id)
  //       ->delete();
  //   }

  //   // 4️⃣ Save range details
  //   foreach ($froms as $i => $from) {
  //     DB::table('range_services_details')->insert([
  //       'range_services_id' => $range->id,
  //       'from' => (int) $from,
  //       'to' => (int) $tos[$i],
  //       'commission' => (float) $commissions[$i],
  //       'statuses_id' => (int) $request->status_range,
  //       'users_id' => Auth::id(),
  //       'created_at' => now(),
  //       'updated_at' => now(),
  //     ]);
  //   }

  //   // 5️⃣ Log action
  //   $userId = Auth::id();
  //   DB::table('actions')->insert([
  //     'user_id' => $userId,
  //     'pageid' => $range->id,
  //     'pagename' => 'Range',
  //     'action' => $actionType,
  //     'status' => $actionType,
  //     'time' => now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
  //     'reason' => $actionType . ' Range',
  //     'created_at' => now(),
  //     'updated_at' => now(),
  //   ]);
  //   return response()->json(['success' => true]);
  // }

  public function saveRange(Request $request)
  {
    $is_edit = (int) ($request->is_edit_range ?? 0);
    $rangeId = $request->range_id ?? null;

    // 1️⃣ Validate main range fields
    $validator = Validator::make($request->all(), [
      'range_name' => [
        'required',
        'string',
        'max:255',
        // Unique on 'range_services.name', ignore current range if editing
        Rule::unique('range_services', 'name')->ignore($rangeId),
      ],
      'description_range' => 'nullable|string',
      'status_range' => 'required|integer|in:9,10',
    ]);

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()]);
    }

    // 2️⃣ Validate table rows
    $froms = $request->input('ranges.from', []);
    $tos = $request->input('ranges.to', []);
    $commissions = $request->input('ranges.commission', []);
    $statuses = $request->input('ranges.status', []); // per-row status

    if (empty($froms) || empty($tos) || empty($commissions) || empty($statuses)) {
      return response()->json(['emptyerror' => true]);
    }

    foreach ($froms as $i => $from) {
      if ($from === '' || $tos[$i] === '' || $commissions[$i] === '' || !isset($statuses[$i]) || $statuses[$i] === '') {
        return response()->json(['emptyerror' => true]);
      }
    }

    // 3️⃣ Create or update main range
    if ($is_edit === 0) {
      // CREATE
      $range = new range_services();
      $actionType = 'Created';
    } else {
      // UPDATE
      if (!$rangeId) {
        return response()->json(['error' => 'Range ID is required for update']);
      }

      $range = range_services::find($rangeId);

      if (!$range) {
        return response()->json(['error' => 'Range not found']);
      }

      // Delete old details safely
      DB::table('range_services_details')
        ->where('range_services_id', $range->id)
        ->delete();
      $actionType = 'Edited';
    }

    // Set main range fields
    $range->name = $request->range_name;
    $range->description = $request->description_range;
    $range->statuses_id = $request->status_range;
    $range->users_id = Auth::id();
    $range->save();

    // 4️⃣ Save range details with per-row statuses
    foreach ($froms as $i => $from) {
      DB::table('range_services_details')->insert([
        'range_services_id' => $range->id,
        'from' => (int) $from,
        'to' => (int) $tos[$i],
        'commission' => (float) $commissions[$i],
        'statuses_id' => (int) $statuses[$i],
        'users_id' => Auth::id(),
        'created_at' => now(),
        'updated_at' => now(),
      ]);
    }

    if ($is_edit !== 0) {
      $this->syncRangeServiceComponents($range->id);
    }

    // 5️⃣ Log action
    DB::table('actions')->insert([
      'user_id' => Auth::id(),
      'pageid' => $range->id,
      'pagename' => 'Range',
      'action' => $actionType,
      'status' => $actionType,
      'time' => now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'reason' => "$actionType Range",
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    return response()->json(['success' => true]);
  }

  private function syncRangeServiceComponents($rangeId)
  {
    $rangeDetails = DB::table('range_services_details')
      ->where('range_services_id', $rangeId)
      ->orderBy('from')
      ->get();

    $components = DB::table('ingredients_terapists')
      ->join('services', 'ingredients_terapists.services_id', '=', 'services.id')
      ->where('ingredients_terapists.range_services_id', $rangeId)
      ->where('ingredients_terapists.is_range', 1)
      ->select(
        'ingredients_terapists.id as component_id',
        'ingredients_terapists.services_id',
        'services.price'
      )
      ->get();

    foreach ($components as $component) {
      DB::table('terapist_services')
        ->where('ingredients_terapists_id', $component->component_id)
        ->where('range_exist', 1)
        ->delete();

      $ingredientCost = DB::table('ingredients_services')
        ->where('ingredients_terapists_id', $component->component_id)
        ->whereIn('statuses_id', [9, 'active'])
        ->sum('total_cost');

      $commissionBase = max(($component->price ?? 0) - $ingredientCost, 0);

      foreach ($rangeDetails as $detail) {
        $commission = $detail->commission ?? 0;
        $commissionCost = $commissionBase * ($commission / 100);

        DB::table('terapist_services')->insert([
          'services_id' => $component->services_id,
          'range_exist' => 1,
          'ingredients_terapists_id' => $component->component_id,
          'qty' => $detail->from ?? 0,
          'to' => $detail->to ?? 0,
          'commission' => $commission,
          'total_commission' => $commissionCost,
          'grand_total' => $commissionCost,
          'statuses_id' => $detail->statuses_id ?? 9,
          'users_id' => Auth::id(),
          'created_at' => now(),
          'updated_at' => now(),
        ]);
      }
    }
  }

  public function range_list(Request $request)
  {
    $query = DB::table('range_services')
      ->join('statuses', 'range_services.statuses_id', '=', 'statuses.id')
      ->leftJoin('range_services_details as rd', 'rd.range_services_id', '=', 'range_services.id')
      ->select([
        'range_services.id',
        'range_services.statuses_id',
        'range_services.description',
        'range_services.name as range_name',
        DB::raw('COUNT(rd.id) as range_count'),
        'statuses.StatusName as status',
      ])
      ->groupBy(
        'range_services.id',
        'range_services.name',
        'range_services.statuses_id',
        'range_services.description',
        'statuses.StatusName'
      )
      // 🔥 DESCENDING order by count

      ->orderBy('range_services.id', 'desc');

    if ($search = $request->input('search.value')) {
      $search = trim($search);

      $query->where(function ($q) use ($search) {
        // text search
        $q->where('range_services.name', 'LIKE', "%{$search}%")->orWhere('statuses.StatusName', 'LIKE', "%{$search}%");

        // numeric search for range_count
        if (is_numeric($search)) {
          $q->orHavingRaw('COUNT(rd.id) = ?', [(int) $search]);
        }
      });
    }

    return DataTables::of($query)
      ->addIndexColumn()

      ->filterColumn('range_name', function ($q, $keyword) {
        $q->where('range_services.name', 'LIKE', "%{$keyword}%");
      })

      ->filterColumn('status', function ($q, $keyword) {
        $keyword = strtolower(trim($keyword));

        if (str_contains($keyword, 'act')) {
          $q->where('range_services.statuses_id', 9);
        } elseif (str_contains($keyword, 'inact')) {
          $q->where('range_services.statuses_id', '!=', 9);
        } else {
          // fallback: search actual status name
          $q->where('statuses.StatusName', 'LIKE', "%{$keyword}%");
        }
      })

      ->filterColumn('range_count', function ($q, $keyword) {
        if (is_numeric($keyword)) {
          $q->havingRaw('COUNT(rd.id) = ?', [(int) $keyword]);
        }
      })

      ->rawColumns(['action'])
      ->make(true);
  }

  public function range_show_information($id)
  {
    $range_partent = DB::table('range_services')
      ->leftJoin('statuses', 'range_services.statuses_id', '=', 'statuses.id')
      ->leftJoin('categories', 'range_services.categories_id', '=', 'categories.id') // Changed to leftJoin to handle NULL categories
      ->leftJoin('users', 'range_services.users_id', '=', 'users.id')
      ->select(
        'range_services.id',
        'range_services.name',
        'range_services.description',
        'statuses.StatusName as status',
        'statuses.id as status_id',

        'range_services.created_at',
        'range_services.remark',
        'range_services.updated_at',
        'users.username as create_by'
      )
      ->where('range_services.id', $id)
      ->first();

    $range_details = DB::table('range_services_details')
      ->leftJoin('users', 'range_services_details.users_id', '=', 'users.id')
      ->join('range_services', 'range_services_details.range_services_id', '=', 'range_services.id')
      ->join('statuses', 'range_services_details.statuses_id', '=', 'statuses.id')
      ->select(
        'range_services_details.id',
        'range_services_details.from',
        'range_services_details.to',
        'range_services_details.commission',
        'range_services_details.remark',
        'range_services_details.statuses_id', // ✅ REQUIRED
        'statuses.StatusName as status',
        'users.username as username'
      )
      ->where('range_services_details.range_services_id', $id)
      ->get();

    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.status', 'actions.reason', 'users.username as user')
      ->orderBy('actions.id', 'desc')
      ->where('pageid', $id)
      ->where('pagename', 'Range')
      ->get();

    return response()->json([
      'actions' => $actions,
      'range' => $range_partent,
      'range_details' => $range_details,
    ]);
  }

  public function updateConsentStatus(Request $request, $range_id)
  {
    $range = DB::table('range_services')
      ->where('id', $range_id)
      ->first();

    if (!$range) {
      return response()->json([
        'success' => false,
        'message' => 'Range not found',
      ]);
    }

    $currentStatusId = $range->statuses_id;
    $actionInput = $request->input('action'); // verify | draft | void | undo-void
    $void_reason = $request->input('reason'); // verify | draft | void | undo-void

    $newStatusId = null;

    switch ($actionInput) {
      case 'verify':
        if ($currentStatusId == 11) {
          $newStatusId = 2;
        }
        // Draft → Verified
        else {
          return response()->json(['success' => false, 'message' => 'Cannot verify from current status']);
        }
        break;

      case 'draft':
        $newStatusId = 11; // Back to Draft from any status
        break;
      case 'Submitted':
        $newStatusId = 13; // Back to Draft from any status
        break;

      case 'void':
        $voidMap = [
          9 => 12,
          10 => 12,
          12 => 9,
        ];
        $newStatusId = $voidMap[$currentStatusId];
        break;

      case 'undo-void':
        // $undoVoidMap = [5 => 11, 6 => 11, 7 => 11];
        $newStatusId = 9; // Back to Active from any status
        // $newStatusId = $undoVoidMap[$currentStatusId] ?? null;
        // if (!$newStatusId) {
        //   return response()->json(['success' => false, 'message' => 'Cannot undo void from current status']);
        // }
        break;

      default:
        return response()->json(['success' => false, 'message' => 'Invalid action']);
    }

    // Update range status
    DB::table('range_services')
      ->where('id', $range_id)
      ->update([
        'statuses_id' => $newStatusId,
        'void_reasons' => $void_reason,
        'updated_at' => now(),
      ]);

    $statusName = DB::table('statuses')
      ->where('id', $newStatusId)
      ->value('StatusName');

    // Log the action
    $userId = auth()->id();
    $actionLogMap = [
      'verify' => 'Verified',
      'draft' => 'Back to Draft',
      'void' => 'Void',
      'undo-void' => 'Undo Void',
      'submited' => 'submited',
    ];
    $logAction = $actionLogMap[$actionInput] ?? 'Updated';

    DB::table('actions')->insert([
      'user_id' => $userId,
      'pageid' => $range_id,
      'pagename' => 'Range',
      'action' => $logAction,
      'status' => $statusName,
      'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
      'reason' => 'Range status updated via action: ' . $void_reason,
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    // Fetch the action log
    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.username as user')
      ->where('pagename', 'range client')
      ->where('pageid', $range_id)
      ->orderBy('actions.id', 'desc')
      ->get();

    return response()->json([
      'success' => true,
      'message' => 'Range status updated successfully',
      'status_id' => $newStatusId,
      'status' => $statusName,
      'actions' => $actions,
    ]);
  }
  public function get_range_service_list_spa()
  {
    $range_services = DB::table('range_services')
      ->where('statuses_id', 9) // Only active ranges
      ->select('id', 'name')
      ->get();

    return response()->json(['data' => $range_services]);
  }
}
