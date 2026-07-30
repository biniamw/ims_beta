<?php

namespace App\Http\Controllers\services;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
  Membership,
  Module,
  ClientModule,
  concet_spa,
  concet_spa_questions,
  concet_spa_questions_options,
  client_module,
  ingredients_service,
  terapist_service,
  ingredients_terapist,
  range_services_details,
  Service
};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;

class service_controller extends Controller
{
  private function getActiveTherapistRoles()
  {
    if (!Schema::hasTable('spa_therapist_roles')) {
      return collect([['name' => 'Main'], ['name' => 'Assistant']]);
    }

    return DB::table('spa_therapist_roles')
      ->select('name')
      ->where('status', 'Active')
      ->orderBy('sort_order')
      ->orderBy('id')
      ->get();
  }

  /**
   * regitems joined with uoms — ~4000 rows, queried independently (and
   * identically apart from column aliasing) by regitemOptions(),
   * service_info(), and serviceKioskItems(). Cached so those call sites
   * share one DB round trip instead of each re-running the same join,
   * since this list only actually changes when someone adds/edits a
   * regitem elsewhere (Regitem::clearCache(), fired from the model's own
   * boot() on create/update/delete, clears this same key).
   */
  private function regitemsWithUom()
  {
    return Cache::remember('services_regitems_with_uom', now()->addMinutes(15), function () {
      return DB::table('regitems')
        ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
        ->select(
          'regitems.id',
          'regitems.Code',
          'regitems.SKUNumber',
          'regitems.Name',
          'regitems.MeasurementId',
          'uoms.Name as uom_name'
        )
        ->get();
    });
  }

  /**
   * Same regitem option list index() used to embed directly into every
   * /services page load (blocking that whole response on this ~4000-row
   * query/cache lookup even though it's only actually needed once the
   * Edit Service modal's Ingredients tab is opened) — fetched by the page
   * itself in the background instead, right after the rest of the page
   * has already rendered, so the initial load never waits on this.
   */
  public function regitemOptions()
  {
    $options = $this->regitemsWithUom()->map(function ($item) {
      return [
        'id' => (string) $item->id,
        'code' => $item->Code,
        'sku' => $item->SKUNumber,
        'uomId' => (string) $item->MeasurementId,
        'uomName' => $item->uom_name,
        'text' => ($item->Code ? $item->Code . ', ' : '') . $item->Name . ($item->SKUNumber ? ', ' . $item->SKUNumber : ''),
      ];
    })->values();

    return response()->json(['options' => $options]);
  }

  /**
   * select2 "ajax" data source for the Treatment Package Add/Edit Item
   * form's regitem picker — even with the whole list built as a single
   * HTML string (see the client-side history of this field), ~4000 real
   * <option> elements sitting in the DOM at once still made searching and
   * scrolling the open dropdown feel sluggish. This returns a fixed-size
   * page (100 rows) filtered by whatever the user's typed so far instead,
   * paginated (select2's own infinite-scroll loads the next page as they
   * scroll down) — filtered/sliced in memory from the same 15-minute
   * cached list regitemsWithUom() already keeps warm, so this never adds
   * an extra DB query of its own.
   */
  public function regitemSearch(Request $request)
  {
    $term = trim((string) $request->query('term', ''));
    $page = max(1, (int) $request->query('page', 1));
    $perPage = 100;

    $all = $this->regitemsWithUom();

    if ($term !== '') {
      $needle = strtolower($term);
      $all = $all->filter(function ($item) use ($needle) {
        return str_contains(strtolower($item->Name ?? ''), $needle)
          || str_contains(strtolower($item->Code ?? ''), $needle)
          || str_contains(strtolower($item->SKUNumber ?? ''), $needle);
      });
    }

    $total = $all->count();
    $pageItems = $all->values()->forPage($page, $perPage);

    $results = $pageItems->map(function ($item) {
      return [
        'id' => (string) $item->id,
        'text' => ($item->Code ? $item->Code . ', ' : '') . $item->Name . ($item->SKUNumber ? ', ' . $item->SKUNumber : ''),
      ];
    })->values();

    return response()->json([
      'results' => $results,
      'pagination' => ['more' => ($page * $perPage) < $total],
    ]);
  }

  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $host = env('APP_URL');

    // Regitem options for the Ingredients tab are no longer embedded here
    // — see regitemOptions(), fetched by the page itself in the
    // background after load instead of blocking this response on a
    // ~4000-row query every time.
    $uoms = DB::table('uoms')
      ->select('id', 'Name')
      ->orderBy('Name')
      ->get();
    $employes = DB::table('employees')->get();

    // Was filtered by categories.type = 'spa' — that column is NULL on
    // almost every real category row (Massage service, Nail, Barbershop,
    // etc. are all grouped by categories_id, e.g. 54/53 for spa/salon, the
    // same convention booking.php's own category queries use — not by
    // this string column), so only the one stray row that happened to
    // have type='spa' set ever showed up in the Add Service dropdown.
    // Fetching every category instead, same as the client asked for.
    $spa_catagories = DB::table('categories')
      ->orderBy('Name')
      ->get();
    $modules = DB::table('modules')->get();

    // Client counts by status
    $client_active = DB::table('services')
      ->where('statuses_id', 9)
      ->count();
    $client_inactive = DB::table('services')
      ->where('statuses_id', 10)
      ->count();
    $clients_pending = DB::table('services')
      ->where('statuses_id', 1)
      ->count();
    $clients_draft = DB::table('services')
      ->where('statuses_id', 11)
      ->count();
    $clients_void = DB::table('services')
      ->where('statuses_id', 12)
      ->count();
    $clients_total = $client_active + $client_inactive + $clients_pending + $clients_draft + $clients_void;

    $therapistRoles = $this->getActiveTherapistRoles();

    return view('service.services', [
      'client_active' => $client_active,
      'client_inactive' => $client_inactive,
      'clients_pending' => $clients_pending,
      'clients_draft' => $clients_draft,
      'clients_void' => $clients_void,
      'clients_total' => $clients_total,
      'host' => $host,
      'spa_categories' => $spa_catagories,
      'uoms' => $uoms,
      'therapist_roles' => $therapistRoles,
    ]);
  }

  public function service_status()
  {
    // Client counts by status
    $service_active = DB::table('services')
      ->where('statuses_id', 9)
      ->count();
    $service_inactive = DB::table('services')
      ->where('statuses_id', 10)
      ->count();
    $clients_pending = DB::table('services')
      ->where('statuses_id', 1)
      ->count();
    $clients_draft = DB::table('services')
      ->where('statuses_id', 11)
      ->count();
    $clients_void = DB::table('services')
      ->where('statuses_id', 12)
      ->count();

    return response()->json([
      'service_active' => $service_active,
      'service_inactive' => $service_inactive,
      'clients_pending' => $clients_pending,
      'clients_draft' => $clients_draft,
      'clients_void' => $clients_void,

      'service_active' => $service_active,
      'service_inactive' => $service_inactive,
      'clients_total' => $service_active + $service_inactive,
      'clients_pending' => $clients_pending,
      'clients_void' => $clients_void,
      'clients_draft' => $clients_draft,
    ]);
  }
  public function store(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        // Matches the actual <select id="service_type"> option values
        // (services.blade.php) — "Salon & Spa" was never one of them, so
        // submitting Salon or Spa (the two real, selectable options) always
        // failed this rule with "The selected service type is invalid."
        'service_type' => 'required|in:salon,spa,gym,clinic',
        'categories_id' => 'required|exists:categories,id',
        'ServiceName' => 'required|string|max:255',
        'statuses_id' => 'required|exists:statuses,id',
        'commission_type' => 'required',
        'range_services_id' => 'required_if:commission_type,1',

        'duration' => 'required|integer|min:1|max:1000',
        'tolerance' => 'required|integer|min:1|max:1000',

        'price' => 'required|numeric|min:0',
        'remark' => 'nullable|string',
        'users_id' => 'nullable|exists:users,id',
        'service_id' => 'nullable|exists:services,id', // for edit
      ],
      [
        'range_services_id.required_if' => 'The range services field is required when commission type is Range.',
      ]
    );

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()], 422);
    }
    $service_code =
      config('dn_constants.service_code_prefix') .
      service::formatID(service::count() + 1) .
      '/' .
      config('dn_constants.curr_fiscal_year_code');

    if ($request->filled('service_id')) {
      // --- Update existing service ---
      $service = service::findOrFail($request->service_id);

      $serviceData = $request->only([
        'service_type',
        'categories_id',
        'ServiceName',
        'commission_type',
        'statuses_id',
        'duration',
        'tolerance',
        'price',
        'remark',
        'users_id',
      ]);
      $serviceData['range_services_id'] = (int) $request->commission_type === 1 ? $request->range_services_id : null;

      $service->update($serviceData);
      // Log action
      DB::table('actions')->insert([
        'user_id' => auth()->id(),
        'pageid' => $service->id,
        'pagename' => 'Service Page',
        'action' => 'Updated Service',
        'status' => 'Updated',
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => 'Edit Service',
      ]);

      $message = 'Service updated successfully!';
      $statusCode = 200;
    } else {
      // --- Create new service ---
      $service = Service::create([
        'service_type' => $request->service_type,
        'categories_id' => $request->categories_id,
        'ServiceName' => $request->ServiceName,
        'statuses_id' => $request->statuses_id,
        'commission_type' => $request->commission_type,
        'range_services_id' => (int) $request->commission_type === 1 ? $request->range_services_id : null,
        'duration' => $request->duration,
        'tolerance' => $request->tolerance,
        'price' => $request->price,
        'remark' => $request->remark,
        'users_id' => $request->users_id,
        'code' => $service_code, // ✅ GENERATED CODE INSERTED
      ]);
      // dd($service->id);
      // Log action
      DB::table('actions')->insert([
        'user_id' => auth()->id(),
        'pageid' => $service->id,
        'pagename' => 'Service Page',
        'action' => 'Created Service',
        'status' => 'Created',
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => 'Add Service',
      ]);

      // if ((int) $request->commission_type === 1 && empty($request->service_id)) {
      //   $rangeService = DB::table('range_services_details')
      //     ->where('range_services_id', $request->range_services_id) // ⚠️ important: confirm column name
      //     ->get();

      //   if ($rangeService->isEmpty()) {
      //     return; // or throw exception/log
      //   }

      //   $ingredients_terapist = ingredients_terapist::create([
      //     'services_id' => $service->id,
      //     'statuses_id' => 9,
      //     'is_range' => 1,
      //     'users_id' => auth()->id(),
      //     'remark' => 'Initial entry for range service',
      //     'ref_number' =>
      //       config('dn_constants.service_id_prefix') .
      //       ingredients_terapist::formatID(ingredients_terapist::count() + 1) .
      //       '/' .
      //       config('dn_constants.curr_fiscal_year_code'),
      //   ]);

      //   foreach ($rangeService as $ing) {
      //     $commissionAmount = round(($service->price * $ing->commission) / 100, 2);

      //     terapist_service::create([
      //       'services_id' => $service->id,
      //       'ingredients_terapists_id' => $ingredients_terapist->id,
      //       'range_exist' => 1,
      //       'qty' => $ing->from,
      //       'to' => $ing->to,
      //       'commission' => $ing->commission,
      //       'total_commission' => $ing->commission,
      //       'grand_total' => $commissionAmount,
      //       'remark' => 'From range service setup',
      //       'statuses_id' => 9,
      //       'users_id' => auth()->id(),
      //     ]);
      //   }
      // }
      // $message = 'Service added successfully!' . ($request->commission_type == 1 ? ' with range service' : '');

      $message = 'Service added successfully!';
      $statusCode = 201;
    }

    return response()->json(
      [
        'success' => true,
        'message' => $message,
        'service' => $service,
      ],
      $statusCode
    );
  }

  protected function ingredientSignatureFromRequest(array $ingredients): array
  {
    $signature = [];

    foreach ($ingredients as $ingredient) {
      if (empty($ingredient['qty'] ?? null)) {
        continue;
      }

      $regitemKey = $this->resolveIngredientSignatureKey($ingredient);
      $qty = number_format((float) ($ingredient['qty'] ?? 0), 4, '.', '');
      $unitCost = number_format((float) ($ingredient['unit_cost'] ?? 0), 4, '.', '');

      $signature[] = "{$regitemKey}|{$qty}|{$unitCost}";
    }

    sort($signature);

    return $signature;
  }

  protected function ingredientSignatureFromComponent($ingredientsTerapistId): array
  {
    $signature = DB::table('ingredients_services')
      ->where('ingredients_terapists_id', $ingredientsTerapistId)
      ->get(['regitems_id', 'qty', 'unit_cost'])
      ->map(function ($ingredient) {
        $regitemKey = 'id:' . ($ingredient->regitems_id ?? 'null');
        $qty = number_format((float) ($ingredient->qty ?? 0), 4, '.', '');
        $unitCost = number_format((float) ($ingredient->unit_cost ?? 0), 4, '.', '');

        return "{$regitemKey}|{$qty}|{$unitCost}";
      })
      ->all();

    sort($signature);

    return $signature;
  }

  protected function resolveIngredientSignatureKey(array $ingredient): string
  {
    $regitemsId = $ingredient['regitems_id'] ?? ($ingredient['id'] ?? null);

    if (!empty($regitemsId)) {
      return 'id:' . $regitemsId;
    }

    $customName = trim($ingredient['custom_name'] ?? '');

    if ($customName === '') {
      return 'id:null';
    }

    $existingRegitemId = DB::table('regitems')
      ->whereRaw('LOWER(TRIM(`Name`)) = ?', [strtolower($customName)])
      ->value('id');

    return $existingRegitemId ? 'id:' . $existingRegitemId : 'custom:' . strtolower($customName);
  }

  public function store_service(Request $request)
  {
    DB::beginTransaction();

    try {
      $user_id = auth()->id();
      $service_id = $request->service_id_info;
      $service = service::findOrFail($service_id);
      $serviceAllowsRange = (int) ($service->commission_type ?? 0) === 1 && !empty($service->range_services_id);
      $isRange = (int) $request->range_exist === 1 && $serviceAllowsRange;
      $rangeServiceId = $isRange ? $service->range_services_id : null;

      // Decode JSON arrays from frontend
      $ingredients = json_decode($request->ingredients, true) ?? [];
      $therapists = json_decode($request->therapists, true) ?? [];
      $ingredients_terapist = null;
      $previousIngredientsTerapist = null;
      $nextRefNumber =
        config('dn_constants.service_id_prefix') .
        ingredients_terapist::formatID(ingredients_terapist::count() + 1) .
        '/' .
        config('dn_constants.curr_fiscal_year_code');

      // ---- Create a new component only for add; edit updates the selected component ----
      if ($request->service_terapist_ingredient_id_edit == 0) {
        $isNew = true; // NEW RECORD
        $incomingIngredientSignature = $this->ingredientSignatureFromRequest($ingredients);
        $duplicateCommissionType = ingredients_terapist::where('services_id', $service_id)
          ->where('is_range', $isRange ? 1 : 0)
          ->when(
            $rangeServiceId,
            function ($query) use ($rangeServiceId) {
              $query->where('range_services_id', $rangeServiceId);
            },
            function ($query) {
              $query->whereNull('range_services_id');
            }
          )
          ->get()
          ->first(function ($component) use ($incomingIngredientSignature) {
            return $this->ingredientSignatureFromComponent($component->id) === $incomingIngredientSignature;
          });

        if ($duplicateCommissionType) {
          DB::rollBack();

          return response()->json(
            [
              'success' => false,
              'message' =>
                ($isRange ? 'This Range List' : 'Flat commission') .
                ' service component already exists with the same ingredients, quantity, and unit cost.',
            ],
            422
          );
        }

        ingredients_terapist::where('services_id', $service_id)->update([
          'statuses_id' => 10,
          'updated_at' => now(),
        ]);

        $ingredients_terapist = ingredients_terapist::create([
          'services_id' => $service_id,
          'range_services_id' => $rangeServiceId,
          'statuses_id' => 9,
          'is_range' => $isRange ? 1 : 0,
          'users_id' => $user_id,
          'remark' => 'Initial entry',
          'ref_number' => $nextRefNumber,
        ]);
      } else {
        $isNew = false; // UPDATE EXISTING
        $previousIngredientsTerapist = ingredients_terapist::where(
          'id',
          $request->service_terapist_ingredient_id_edit
        )->first();

        if (!$previousIngredientsTerapist) {
          throw new \Exception('Ingredients & Therapists record not found for update.');
        }

        $previousIngredientsTerapist->update([
          'statuses_id' => $request->statuses_id_service_componet,
          'range_services_id' => $rangeServiceId,
          'is_range' => $isRange ? 1 : 0,
          'users_id' => $user_id,
        ]);

        $ingredients_terapist = $previousIngredientsTerapist->fresh();

        if ((int) $ingredients_terapist->statuses_id === 9) {
          ingredients_terapist::where('services_id', $service_id)
            ->where('id', '!=', $ingredients_terapist->id)
            ->where('statuses_id', 9)
            ->update([
              'statuses_id' => 10,
              'updated_at' => now(),
            ]);
        }
      }

      // ---- INGREDIENTS ----
      $ingredientIds = collect($ingredients)
        ->pluck('id')
        ->filter()
        ->all();

      // On edit, keep existing rows that are still in the table and delete removed child rows.
      $ingredientBaseQuery = \App\Models\ingredients_service::where('services_id', $service_id)->where(
        'ingredients_terapists_id',
        $ingredients_terapist->id
      );

      if ($isNew || empty($ingredients)) {
        $ingredientBaseQuery->delete();
      } elseif (!empty($ingredientIds)) {
        $ingredientBaseQuery->whereNotIn('id', $ingredientIds)->delete();
      }
      $incrediat_cost = 0;
      $keptIngredientIds = [];

      foreach ($ingredients as $ing) {
        // Skip empty qty
        if (empty($ing['qty'] ?? null)) {
          continue;
        }

        $ingredientIdToUse = !empty($ing['regitems_id']) ? $ing['regitems_id'] : null;
        $customName = trim($ing['custom_name'] ?? '');

        if ($customName !== '') {
          $normalizedCustomName = strtolower(trim($customName));

          $existingRegitem = DB::table('regitems')
            ->whereRaw('LOWER(TRIM(`Name`)) = ?', [$normalizedCustomName])
            ->first();

          if ($existingRegitem) {
            $ingredientIdToUse = $existingRegitem->id;
          } else {
            $totalItems = DB::table('regitems')->count();
            $newNumber = $totalItems + 1;
            $newCode = 'ITM-SPA' . str_pad($newNumber, 6, '0', STR_PAD_LEFT);

            $measurementId = null;
            $uomName = trim($ing['units'] ?? '');
            if ($uomName !== '') {
              $measurementId = DB::table('uoms')
                ->whereRaw('LOWER(TRIM(`Name`)) = ?', [strtolower($uomName)])
                ->value('id');
            }

            try {
              $ingredientIdToUse = DB::table('regitems')->insertGetId([
                'Name' => $customName,
                'Code' => $newCode,
                'MeasurementId' => $measurementId,
                'created_at' => now(),
                'updated_at' => now(),
              ]);
              // A raw query-builder insert (not ::create()/->save()), so
              // RegitemObserver never fires for this one — cleared here
              // instead so the new item shows up in regitemsWithUom()'s
              // cached list right away instead of waiting out its 15
              // minute TTL.
              Cache::forget('services_regitems_with_uom');
            } catch (\Illuminate\Database\QueryException $e) {
              $sqlState = $e->errorInfo[0] ?? null;
              $driverCode = $e->errorInfo[1] ?? null;

              // MySQL duplicate-key fallback: another request or row may have inserted it first.
              if (!($sqlState === '23000' && (int) $driverCode === 1062)) {
                throw $e;
              }

              $ingredientIdToUse = DB::table('regitems')
                ->whereRaw('LOWER(TRIM(`Name`)) = ?', [$normalizedCustomName])
                ->value('id');

              if (!$ingredientIdToUse) {
                throw $e;
              }
            }
          }
        }

        $ingredientQty = $ing['qty'] ?? 0;
        $ingredientUnitCost = $ing['unit_cost'] ?? 0;
        $totalCost = $ingredientQty * $ingredientUnitCost;

        $ingredientPayload = [
          'services_id' => $service_id,
          'regitems_id' => $ingredientIdToUse,
          'qty' => $ingredientQty,
          'unit_cost' => $ingredientUnitCost,
          'total_cost' => $totalCost,
          'units' => $ing['units'] ?? null,
          'ingredients_terapists_id' => $ingredients_terapist->id,
          'remark' => $ing['remark'] ?? null,
          'users_id' => $user_id,
        ];

        if (!$isNew) {
          $existingIngredientQuery = \App\Models\ingredients_service::where('services_id', $service_id)->where(
            'ingredients_terapists_id',
            $ingredients_terapist->id
          );

          if (!empty($ing['id'])) {
            $existingIngredientQuery->where('id', $ing['id']);
          } else {
            $existingIngredientQuery->where('regitems_id', $ingredientIdToUse)->where('units', $ing['units'] ?? null);
          }

          $existingIngredient = $existingIngredientQuery->first();
          $updated = false;

          if ($existingIngredient) {
            $updated = \App\Models\ingredients_service::where('id', $existingIngredient->id)->update(
              $ingredientPayload + ['updated_at' => now()]
            );

            if ($updated) {
              $keptIngredientIds[] = $existingIngredient->id;
            }
          }

          if (!$updated) {
            $createdIngredient = \App\Models\ingredients_service::create($ingredientPayload + ['statuses_id' => 9]);
            $keptIngredientIds[] = $createdIngredient->id;
          }
        } else {
          $createdIngredient = \App\Models\ingredients_service::create($ingredientPayload + ['statuses_id' => 9]);
          $keptIngredientIds[] = $createdIngredient->id;
        }

        // ✅ FIXED ACCUMULATION
        $incrediat_cost += $totalCost;
      }

      if (!$isNew && !empty($ingredients)) {
        $removedIngredientsQuery = \App\Models\ingredients_service::where('services_id', $service_id)->where(
          'ingredients_terapists_id',
          $ingredients_terapist->id
        );

        if (!empty($keptIngredientIds)) {
          $removedIngredientsQuery->whereNotIn('id', array_unique($keptIngredientIds));
        }

        $removedIngredientsQuery->delete();
      }

      // ---- THERAPISTS ----
      $therapistIds = collect($therapists)
        ->pluck('id')
        ->filter()
        ->all();

      $therapistBaseQuery = \App\Models\terapist_service::where('services_id', $service_id)->where(
        'ingredients_terapists_id',
        $ingredients_terapist->id
      );

      if ($isNew || empty($therapists)) {
        $therapistBaseQuery->delete();
      } elseif (!empty($therapistIds)) {
        $therapistBaseQuery->whereNotIn('id', $therapistIds)->delete();
      }

      $keptTherapistIds = [];
      foreach ($therapists as $t) {
        // Skip empty rows
        if ($isRange) {
          if (empty($t['qty_from'] ?? null) && empty($t['qty_to'] ?? null)) {
            continue;
          }
        } else {
          if (empty($t['qty'] ?? null) && empty($t['commission'] ?? null)) {
            continue;
          }
        }
        $service_subtract = max(($service->price ?? 0) - $incrediat_cost, 0);

        $data = [
          'services_id' => $service_id,
          'range_exist' => $isRange ? 1 : 0,
          'ingredients_terapists_id' => $ingredients_terapist->id,
          'commission' => $t['commission'] ?? 0,
          'total_commission' => $t['total_commission'] ?? 0,
          'remark' => $t['remark'] ?? null,
          'users_id' => $user_id,
          'terapist' => $t['employes_id'] ?? null, // ✅ always text
        ];

        // Quantity fields
        if ($isRange) {
          $data['qty'] = $t['qty_from'] ?? 0;
          $data['to'] = $t['qty_to'] ?? 0;
          $data['grand_total'] = $t['grand_total'] ?? ($t['total_commission'] ?? 0);
        } else {
          $data['qty'] = $t['qty'] ?? 0;
          $data['to'] = null;
          $data['grand_total'] = $t['grand_total'] ?? 0;
        }
        if (!$isNew && !empty($t['id'])) {
          $existingTherapist = \App\Models\terapist_service::where('services_id', $service_id)
            ->where('ingredients_terapists_id', $ingredients_terapist->id)
            ->where('id', $t['id'])
            ->first();

          if ($existingTherapist) {
            \App\Models\terapist_service::where('id', $existingTherapist->id)->update($data + ['updated_at' => now()]);
            $keptTherapistIds[] = $existingTherapist->id;
            continue;
          }
        }

        $createdTherapist = \App\Models\terapist_service::create($data + ['statuses_id' => 9]);
        $keptTherapistIds[] = $createdTherapist->id;
      }

      if (!$isNew && !empty($therapists)) {
        $removedTherapistsQuery = \App\Models\terapist_service::where('services_id', $service_id)->where(
          'ingredients_terapists_id',
          $ingredients_terapist->id
        );

        if (!empty($keptTherapistIds)) {
          $removedTherapistsQuery->whereNotIn('id', array_unique($keptTherapistIds));
        }

        $removedTherapistsQuery->delete();
      }

      \App\Models\terapist_service::where('services_id', $service_id)
        ->where('ingredients_terapists_id', $ingredients_terapist->id)
        ->update([
          'range_exist' => $isRange ? 1 : 0,
          'updated_at' => now(),
        ]);

      DB::commit();
      // ---- Log action after successful commit ----
      DB::table('actions')->insert([
        'user_id' => $user_id,
        'pageid' => $service_id,
        'pagename' => 'Service Page',
        'action' =>
          ($isNew ? 'Created Service Compoent ' : 'Updated Service Compoent ') . $ingredients_terapist->ref_number,
        'status' => $isNew ? 'Added' : 'Updated',
        'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
        'reason' => $isNew ? 'Service  Compoent Creation' : 'Service  Compoent Update',
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
      ]);

      return response()->json([
        'success' => true,
        // 'message' => $isNew ? 'Service Componets added successfully!' : 'Service Componets updated successfully!',
        'message' => $isNew ? 'success!' : 'success!',
      ]);
    } catch (\Exception $e) {
      DB::rollBack();

      if ($e instanceof \Illuminate\Database\QueryException) {
        $sqlState = $e->errorInfo[0] ?? null;
        $driverCode = $e->errorInfo[1] ?? null;
        $errorText = $e->errorInfo[2] ?? $e->getMessage();

        if ($sqlState === '23000' && (int) $driverCode === 1062 && stripos($errorText, 'regitems') !== false) {
          return response()->json(
            [
              'success' => false,
              'message' => 'Ingredient name already exists. Please select it from the list instead of adding it again.',
            ],
            422
          );
        }
      }

      return response()->json([
        'success' => false,
        'message' => $e->getMessage(),
      ]);
    }
  }

  public function services_list_spa(Request $request)
  {
    $type = $request->query('type');
    $query = DB::table('services')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->select('services.id', 'services.ServiceName as name', 'services.service_type');

    if ($type) {
      // Real type filter (spa/salon/gym/clinic), reading services'
      // own service_type directly — used by the Consent tab's Type
      // dropdown (categories.type is mostly NULL/unreliable, see the
      // note in index() above).
      $query->where('services.service_type', $type);
    } else {
      // No type passed — legacy behavior for callers that never sent one
      // (e.g. Medical Question Settings, which reuses this same
      // endpoint), left exactly as it was to avoid changing what they see.
      $query->where('categories.type', 'spa');
    }

    return response()->json(['services' => $query->get()]);
  }

  public function main_servies_terapist_ingredient_info($id)
  {
    $services = DB::table('ingredients_terapists')
      ->join('statuses', 'ingredients_terapists.statuses_id', '=', 'statuses.id')
      ->join('services', 'ingredients_terapists.services_id', '=', 'services.id')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->leftJoin('range_services', 'ingredients_terapists.range_services_id', '=', 'range_services.id')
      ->leftJoin('users', 'ingredients_terapists.users_id', '=', 'users.id')
      ->select(
        'ingredients_terapists.id',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'ingredients_terapists.ref_number',
        'services.ServiceName as service_name',
        'categories.name as category_name',
        'users.username as username',
        'ingredients_terapists.remark',
        DB::raw(
          'CASE WHEN ingredients_terapists.range_services_id IS NOT NULL THEN 1 ELSE 0 END as is_range'
        ),
        'ingredients_terapists.created_at',
        'ingredients_terapists.updated_at',
        DB::raw(
          "CASE WHEN ingredients_terapists.range_services_id IS NOT NULL THEN 'Range' ELSE 'Flat' END as range_or_flat"
        ),
        DB::raw(
          "CASE WHEN ingredients_terapists.range_services_id IS NOT NULL THEN COALESCE(range_services.name, 'N/A') ELSE 'N/A' END as range_name"
        ),
        DB::raw('(
            SELECT COUNT(*)
            FROM ingredients_services
            WHERE ingredients_services.ingredients_terapists_id = ingredients_terapists.id
            AND (
              (ingredients_terapists.statuses_id = 9 AND ingredients_services.statuses_id IN ("active", 9))
              OR (ingredients_terapists.statuses_id = 10 AND ingredients_services.statuses_id IN ("active", "inactive", 9, 10))
            )
        ) AS ingredient_count'),

        DB::raw('(
            SELECT COUNT(*)
            FROM terapist_services
            WHERE terapist_services.ingredients_terapists_id = ingredients_terapists.id
            AND (
              (ingredients_terapists.statuses_id = 9 AND terapist_services.statuses_id IN ("active", 9))
              OR (ingredients_terapists.statuses_id = 10 AND terapist_services.statuses_id IN ("active", "inactive", 9, 10))
            )
        ) AS therapist_count'),

        DB::raw('(
            SELECT CAST(COALESCE(SUM(total_cost), 0) AS DECIMAL(15,2))
            FROM ingredients_services
            WHERE ingredients_services.ingredients_terapists_id = ingredients_terapists.id
            AND (
              (ingredients_terapists.statuses_id = 9 AND ingredients_services.statuses_id IN ("active", 9))
              OR (ingredients_terapists.statuses_id = 10 AND ingredients_services.statuses_id IN ("active", "inactive", 9, 10))
            )
        ) AS ingredient_tot_cost'),

        DB::raw('(
            SELECT CAST(COALESCE(SUM(GREATEST(grand_total, 0)), 0) AS DECIMAL(15,2))
            FROM terapist_services
            WHERE terapist_services.ingredients_terapists_id = ingredients_terapists.id
            AND (
              (ingredients_terapists.statuses_id = 9 AND terapist_services.statuses_id IN ("active", 9))
              OR (ingredients_terapists.statuses_id = 10 AND terapist_services.statuses_id IN ("active", "inactive", 9, 10))
            )
        ) AS therapist_tot_commission'),

        DB::raw('(
          CAST(
              COALESCE(
                  (
                      SELECT
                          CASE
                              WHEN ingredients_terapists.range_services_id IS NOT NULL
                                  THEN GREATEST(MAX(grand_total), 0)
                              ELSE
                                  SUM(GREATEST(grand_total, 0))
                          END
                      FROM terapist_services
                      WHERE terapist_services.ingredients_terapists_id = ingredients_terapists.id
                      AND (
                        (ingredients_terapists.statuses_id = 9 AND terapist_services.statuses_id IN ("active", 9))
                        OR (ingredients_terapists.statuses_id = 10 AND terapist_services.statuses_id IN ("active", "inactive", 9, 10))
                      )
                  ), 0
              )
              +
              COALESCE(
                  (
                      SELECT SUM(total_cost)
                      FROM ingredients_services
                      WHERE ingredients_services.ingredients_terapists_id = ingredients_terapists.id
                      AND (
                        (ingredients_terapists.statuses_id = 9 AND ingredients_services.statuses_id IN ("active", 9))
                        OR (ingredients_terapists.statuses_id = 10 AND ingredients_services.statuses_id IN ("active", "inactive", 9, 10))
                      )
                  ), 0
              )
          AS DECIMAL(15,2))
      ) AS total_service_cost')
      )
      ->where('ingredients_terapists.services_id', $id)
      ->orderByRaw('CASE WHEN ingredients_terapists.statuses_id = 9 THEN 0 ELSE 1 END')
      ->orderBy('ingredients_terapists.created_at', 'desc');

    return DataTables::of($services)
      ->filter(function ($query) {
        if ($search = request()->input('search.value')) {
          $query->where(function ($q) use ($search) {
            $q->where('ingredients_terapists.ref_number', 'like', "%{$search}%")
              ->orWhere('ingredients_terapists.remark', 'like', "%{$search}%")
              ->orWhere('services.ServiceName', 'like', "%{$search}%")
              ->orWhere('categories.name', 'like', "%{$search}%")
              ->orWhere('range_services.name', 'like', "%{$search}%")
              ->orWhere('users.username', 'like', "%{$search}%")
              ->orWhere('statuses.StatusName', 'like', "%{$search}%")
              // Search by Range/Flat using underlying is_range
              ->orWhere(function ($sub) use ($search) {
                if (stripos('Range', $search) !== false) {
                  $sub->where('ingredients_terapists.is_range', 1);
                } elseif (stripos('Flat', $search) !== false) {
                  $sub->where('ingredients_terapists.is_range', 0);
                }
              });
          });
        }
      })
      ->addIndexColumn()
      ->make(true);
  }

  private function calculateTherapistCommission($component, float $servicePrice, float $ingredientPrice): float
  {
    if (empty($component) || empty($component->id)) {
      return 0;
    }

    $commissionBase = max($servicePrice - $ingredientPrice, 0);
    if ($commissionBase <= 0) {
      return 0;
    }

    $therapists = DB::table('terapist_services')
      ->where('ingredients_terapists_id', $component->id)
      ->whereIn('statuses_id', [9, 'active'])
      ->get(['qty', 'commission']);

    $totalCommission = 0;

    foreach ($therapists as $therapist) {
      $commission = $commissionBase * ((float) ($therapist->commission ?? 0) / 100);

      if ((int) ($component->is_range ?? 0) === 1) {
        $totalCommission = max($totalCommission, $commission);
      } else {
        $qty = max((float) ($therapist->qty ?? 1), 1);
        $totalCommission += $qty * $commission;
      }
    }

    return max($totalCommission, 0);
  }

  public function service_info($id)
  {
    $services = DB::table('services')
      ->join('statuses', 'services.statuses_id', '=', 'statuses.id')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->leftJoin('users', 'services.users_id', '=', 'users.id')
      ->select(
        'categories.name as category_name',
        'services.ServiceName as service_name',
        'services.id',
        'services.duration',
        'services.tolerance',
        'services.remark',
        'services.service_type',
        'users.username as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'services.created_at',
        'services.updated_at',
        'services.price',
        'services.code',
        'services.commission_type',
        'services.range_services_id',
        DB::raw('(
                SELECT COUNT(*)
                FROM terapist_services
                WHERE terapist_services.services_id = services.id
                AND terapist_services.statuses_id IN ("active", 9)
            ) as therapist_count'),
        DB::raw('(
                SELECT COUNT(*)
                FROM ingredients_services
                WHERE ingredients_services.services_id = services.id
                AND ingredients_services.statuses_id IN ("active", 9)
            ) as ingredient_count'),
        DB::raw('CONCAT(
                "Therapists(",
                (
                    SELECT COUNT(*)
                    FROM terapist_services
                    WHERE terapist_services.services_id = services.id
                    AND terapist_services.statuses_id IN ("active", 9)
                ),
                "), Ingredients(",
                (
                    SELECT COUNT(*)
                    FROM ingredients_services
                    WHERE ingredients_services.services_id = services.id
                    AND ingredients_services.statuses_id IN ("active", 9)
                ),
                ")"
            ) as service_summary')
      )
      ->where('services.id', $id)
      ->orderBy('services.id', 'desc')
      ->first();

    $active_resource = DB::table('ingredients_terapists')
      ->where('statuses_id', 9)
      ->where('services_id', $id)
      ->first();

    if ($active_resource) {
      $active_resource->is_range =
        (int) ($services->commission_type ?? 0) === 1 &&
        !empty($services->range_services_id) &&
        (int) ($active_resource->is_range ?? 0) === 1
          ? 1
          : 0;
    }

    $ingredients = 0;
    $therapists = 0;

    if ($active_resource) {
      $ingredients = DB::table('ingredients_services')
        ->where('ingredients_services.ingredients_terapists_id', $active_resource->id)
        ->whereIn('ingredients_services.statuses_id', [9, 'active'])
        ->count();

      $therapists = DB::table('terapist_services')
        ->where('terapist_services.ingredients_terapists_id', $active_resource->id)
        ->whereIn('terapist_services.statuses_id', [9, 'active'])
        ->count();
    }
    // $ingredient_price = DB::table('ingredients_services')
    //   ->where('ingredients_services.ingredients_terapists_id', $active_resource->id)
    //   ->sum('total_cost');
    $ingredient_price = DB::table('ingredients_services')
      ->when(optional($active_resource)->id, function ($query) use ($active_resource) {
        $query->where('ingredients_terapists_id', $active_resource->id);
      })
      ->whereIn('statuses_id', [9, 'active'])
      ->sum('total_cost');

    // $therapist_commission = DB::table('terapist_services')
    //   ->where('terapist_services.ingredients_terapists_id', $active_resource->id)
    //   ->sum('total_commission');

    $therapist_commission = $this->calculateTherapistCommission(
      $active_resource,
      (float) ($services->price ?? 0),
      (float) $ingredient_price
    );

    $profit = $services->price - ($ingredient_price + $therapist_commission);
    $summary = "Therapists($therapists), Ingredients($ingredients)";
    $commissionStatusCounts = DB::table('commision_employe_details')
      ->where('service_id', $id)
      ->selectRaw('
        SUM(CASE WHEN statuses_id = 1 THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN statuses_id = 11 THEN 1 ELSE 0 END) as draft,
        SUM(CASE WHEN statuses_id = 2 THEN 1 ELSE 0 END) as verified
      ')
      ->first();

    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.status', 'actions.reason', 'users.username as user')
      ->orderBy('actions.id', 'desc')
      ->where('pageid', $id)
      ->where('pagename', 'Service Page')
      ->get();

    return response()->json([
      'services' => $services,
      'actions' => $actions,
      'summary' => $summary,
      'profit' => $profit,
      'ingredient_price' => $ingredient_price,
      'commission_service' => $therapist_commission,
      'piece_service' => $services->price,
      'ingredient_count' => $ingredients,
      'therapist_count' => $therapists,
      'active_resource' => $active_resource,
      'commission_status_counts' => [
        'pending' => (int) ($commissionStatusCounts->pending ?? 0),
        'draft' => (int) ($commissionStatusCounts->draft ?? 0),
        'verified' => (int) ($commissionStatusCounts->verified ?? 0),
      ],
    ]);
  }

  public function catagory_list_spa(Request $request)
  {
    $type = $request->query('type');
    $query = DB::table('categories')->select('id', 'Name');

    if ($type) {
      // Categories don't carry their own reliable type tag (see
      // services_list_spa() above) — a category counts as matching a
      // type when it actually has at least one service of that type,
      // which is the only trustworthy signal available.
      $query->whereIn('id', function ($q) use ($type) {
        $q->select('categories_id')->from('services')->where('service_type', $type);
      });
    } else {
      // No type passed — legacy behavior, unchanged for callers that
      // never sent one (e.g. Medical Question Settings).
      $query->where('type', 'spa');
    }

    $categories = $query->get();

    return response()->json(['categories' => $categories]);
  }

  public function service_list()
  {
    // No join to ingredients_terapists/ingredients_services here on purpose
    // — neither table's columns are selected below (the counts are their
    // own correlated subqueries), so joining them (both one-to-many per
    // service) was exploding every service into a cross-product of rows
    // that the groupBy below then had to collapse back down — the main
    // cost behind this page loading slowly.
    $query = DB::table('services')
      ->leftJoin('users', 'services.users_id', '=', 'users.id')
      ->leftJoin('categories', 'services.categories_id', '=', 'categories.id')
      ->join('statuses', 'services.statuses_id', '=', 'statuses.id')
      ->select(
        'categories.name as category_name',
        'services.ServiceName as service_name',
        'services.id',
        'services.duration',
        'services.tolerance',
        'services.remark',
        'users.username as username',
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'services.created_at',
        'services.updated_at',
        'services.price',
        'services.code',

        // ✅ Therapist count — only for this service and active/9 statuses
        DB::raw('(
        SELECT COUNT(*)
        FROM terapist_services
        WHERE terapist_services.services_id = services.id
        AND terapist_services.statuses_id IN ("active", 9)
       ) as therapist_count'),
        DB::raw('(
        SELECT COUNT(*)
        FROM ingredients_terapists
        WHERE ingredients_terapists.services_id = services.id

       ) as ingredients_terapists_count'),
        // ✅ Ingredient count — only for this service and active/9 statuses
        DB::raw('(
        SELECT COUNT(*)
        FROM ingredients_services
        WHERE ingredients_services.services_id = services.id
        AND ingredients_services.statuses_id IN ("active", 9)
        ) as ingredient_count'),
        DB::raw('(
        (
            SELECT COUNT(*)
            FROM terapist_services
            WHERE terapist_services.services_id = services.id
            AND terapist_services.statuses_id IN ("active", 9)
        ) +
        (
            SELECT COUNT(*)
            FROM ingredients_services
            WHERE ingredients_services.services_id = services.id
            AND ingredients_services.statuses_id IN ("active", 9)
        )
        ) as total_components_count')
      )
      ->groupBy(
        'categories.name',
        'services.ServiceName',
        'services.id',
        'services.duration',
        'services.tolerance',
        'services.remark',
        'users.username',
        'statuses.StatusName',
        'statuses.id',
        'services.created_at',
        'services.updated_at',
        'services.price'
      );

    return DataTables::of($query)
      ->orderColumn('ingredients_terapists_count', 'ingredients_terapists_count $1')
      ->orderColumn('ingredient_count', 'ingredient_count $1')
      ->orderColumn('therapist_count', 'therapist_count $1')
      ->orderColumn('total_components_count', 'total_components_count $1')
      ->order(function ($q) {
        $orders = request()->input('order', []);
        $columns = request()->input('columns', []);

        $orderMap = [
          'code' => 'services.code',
          'service_name' => 'services.ServiceName',
          'price' => 'services.price',
          'duration' => 'services.duration',
          'tolerance' => 'services.tolerance',
          'ingredients_terapists_count' => 'ingredients_terapists_count',
          'status' => 'statuses.StatusName',
          'ingredient_count' => 'ingredient_count',
          'therapist_count' => 'therapist_count',
          'total_components_count' => 'total_components_count',
          'id' => 'services.id',
        ];

        $hasValidOrder = false;

        if (!empty($orders)) {
          foreach ($orders as $ord) {
            $index = isset($ord['column']) ? (int) $ord['column'] : null;
            $dir = strtolower($ord['dir'] ?? 'asc');
            $dir = $dir === 'desc' ? 'desc' : 'asc';
            if ($index === null || !isset($columns[$index])) {
              continue;
            }

            $colData = $columns[$index]['data'] ?? null;
            if (!$colData || !isset($orderMap[$colData])) {
              continue;
            }

            $q->orderBy($orderMap[$colData], $dir);
            $hasValidOrder = true;
          }
        }

        if (!$hasValidOrder) {
          $q->orderBy('services.id', 'desc');
        }
      })
      ->filter(function ($query) {
        $search = trim((string) request()->input('search.value', ''));
        if ($search !== '') {
          $like = "%{$search}%";
          $query->where(function ($q) use ($like) {
            $q->where('services.ServiceName', 'like', $like)
              ->orWhere('categories.name', 'like', $like)
              ->orWhere('users.username', 'like', $like)
              ->orWhere('statuses.StatusName', 'like', $like)
              ->orWhere('services.code', 'like', $like)
              ->orWhereRaw('CAST(services.price AS CHAR) LIKE ?', [$like])
              ->orWhereRaw('CAST(services.duration AS CHAR) LIKE ?', [$like])
              ->orWhereRaw('CAST(services.tolerance AS CHAR) LIKE ?', [$like]);
          });
        }

        $serviceName = trim((string) request()->input('filter_service_name', ''));
        if ($serviceName !== '') {
          $query->where('services.ServiceName', 'like', "%{$serviceName}%");
        }

        $priceMin = request()->input('filter_price_min');
        if ($priceMin !== null && $priceMin !== '') {
          $query->where('services.price', '>=', (float) $priceMin);
        }

        $priceMax = request()->input('filter_price_max');
        if ($priceMax !== null && $priceMax !== '') {
          $query->where('services.price', '<=', (float) $priceMax);
        }

        $status = trim((string) request()->input('filter_status', ''));
        if ($status !== '') {
          $statusValues = array_values(
            array_filter(
              array_map(function ($v) {
                return strtolower(trim($v));
              }, explode(',', $status))
            )
          );

          if (!empty($statusValues)) {
            $placeholders = implode(',', array_fill(0, count($statusValues), '?'));
            $query->whereRaw("LOWER(TRIM(statuses.StatusName)) IN ({$placeholders})", $statusValues);
          }
        }

        $duration = trim((string) request()->input('filter_duration', ''));
        if ($duration !== '') {
          if ($duration === '0-30') {
            $query->whereBetween('services.duration', [0, 30]);
          } elseif ($duration === '31-60') {
            $query->whereBetween('services.duration', [31, 60]);
          } elseif ($duration === '61-90') {
            $query->whereBetween('services.duration', [61, 90]);
          } elseif ($duration === '91-120') {
            $query->whereBetween('services.duration', [91, 120]);
          } elseif ($duration === '121+') {
            $query->where('services.duration', '>=', 121);
          }
        }
      })
      ->addIndexColumn()
      ->make(true);
  }

  public function getIngredients($id)
  {
    $data = ingredients_service::where('services_id', $id)
      ->whereIn('ingredients_services.statuses_id', [9, 10, 'active', 'inactive'])
      ->leftJoin('regitems', 'ingredients_services.regitems_id', '=', 'regitems.id')
      ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
      ->select(
        'ingredients_services.id',
        'regitems.Code as regitems_code',
        'regitems.SKUNumber as regitems_sku_number',
        'regitems.name as regitems_name',
        'regitems.MeasurementId',
        'uoms.Name as uom_name',
        'ingredients_services.qty',
        'ingredients_services.units',
        'ingredients_services.unit_cost',
        'ingredients_services.total_cost',
        'ingredients_services.statuses_id'
        // DB::raw('(ingredients_services.qty * ingredients_services.unit_cost) as total_cost')
      )
      ->get();

    return response()->json(['data' => $data]);
  }

  // ==================== GET THERAPISTS ====================
  public function getTherapists($id)
  {
    $data = terapist_service::where('services_id', $id)
      ->whereIn('terapist_services.statuses_id', [9, 10, 'active', 'inactive'])
      ->leftJoin('employees', 'terapist_services.employes_id', '=', 'employees.id') // change to employees if you want
      ->select(
        'terapist_services.id',
        'terapist_services.terapist as role_name',
        'terapist_services.qty',
        'terapist_services.commission',
        'terapist_services.total_commission',
        'terapist_services.grand_total'
      )
      ->get();

    return response()->json(['data' => $data]);
  }
  public function getServiceDetails($id)
  {
    $componentStatusId = DB::table('ingredients_terapists')
      ->where('id', $id)
      ->value('statuses_id');
    $componentRowStatuses = (int) $componentStatusId === 9 ? [9, 'active'] : [9, 10, 'active', 'inactive'];

    // Get ingredients
    $ingredients = ingredients_service::where('ingredients_terapists_id', $id)
      ->whereIn('ingredients_services.statuses_id', $componentRowStatuses)
      ->leftJoin('regitems', 'ingredients_services.regitems_id', '=', 'regitems.id')
      ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
      ->select(
        'ingredients_services.id',
        'regitems.Code as regitems_code',
        'regitems.SKUNumber as regitems_sku_number',
        'regitems.name as regitems_name',
        'regitems.MeasurementId',
        'uoms.Name as uom_name',
        'ingredients_services.qty',
        'ingredients_services.units',
        'ingredients_services.unit_cost',
        'ingredients_services.total_cost',
        'ingredients_services.statuses_id'
      )
      ->get();

    // Get therapists
    $therapists = terapist_service::where('ingredients_terapists_id', $id)
      ->whereIn('terapist_services.statuses_id', $componentRowStatuses)
      ->leftJoin('employees', 'terapist_services.employes_id', '=', 'employees.id')
      ->select(
        'terapist_services.id',
        'terapist_services.terapist as employes_id', // Add this for select matching
        'terapist_services.terapist as employe_name',
        'terapist_services.qty',
        'terapist_services.to',
        'terapist_services.commission',
        'terapist_services.range_exist',
        'terapist_services.total_commission',
        'terapist_services.grand_total',
        'terapist_services.statuses_id'
      )
      ->get();

    $services = DB::table('ingredients_terapists')
      ->join('statuses', 'ingredients_terapists.statuses_id', '=', 'statuses.id')
      ->join('services', 'ingredients_terapists.services_id', '=', 'services.id')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->leftJoin('users', 'ingredients_terapists.users_id', '=', 'users.id')
      ->select(
        'ingredients_terapists.id',
        'ingredients_terapists.services_id as service_id',
        DB::raw(
          'CASE WHEN ingredients_terapists.range_services_id IS NOT NULL THEN 1 ELSE 0 END as is_range'
        ),
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'ingredients_terapists.ref_number',
        'services.ServiceName as service_name',
        'services.duration',
        'services.tolerance',
        'services.service_type',
        'services.code',
        'categories.name as category_name',
        'users.username as username',
        'ingredients_terapists.remark',
        'ingredients_terapists.created_at',
        'ingredients_terapists.updated_at',
        'services.price'
      )
      ->where('ingredients_terapists.id', $id)
      ->orderBy('ingredients_terapists.id', 'desc')
      ->first();

    if ((int) ($services->is_range ?? 0) !== 1) {
      $therapists->transform(function ($therapist) {
        $therapist->range_exist = 0;
        return $therapist;
      });
    }

    // Return both in a single JSON response
    return response()->json([
      'ingredients' => $ingredients,
      'therapists' => $therapists,
      'services' => $services,
    ]);
  }
  function ingredients_terapist_info($id)
  {
    $services = DB::table('ingredients_terapists')
      ->join('statuses', 'ingredients_terapists.statuses_id', '=', 'statuses.id')
      ->join('services', 'ingredients_terapists.services_id', '=', 'services.id')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->leftJoin('users', 'ingredients_terapists.users_id', '=', 'users.id')
      ->select(
        'ingredients_terapists.id',
        'ingredients_terapists.services_id as service_id',
        DB::raw(
          'CASE WHEN ingredients_terapists.range_services_id IS NOT NULL THEN 1 ELSE 0 END as is_range'
        ),
        'statuses.StatusName as status',
        'statuses.id as status_id',
        'ingredients_terapists.ref_number',
        'services.ServiceName as service_name',
        'services.duration',
        'services.tolerance',
        'services.service_type',
        'services.code',
        'categories.name as category_name',
        'users.username as username',
        'ingredients_terapists.remark',
        'ingredients_terapists.created_at',
        'ingredients_terapists.updated_at',
        'services.price'
      )
      ->where('ingredients_terapists.id', $id)
      ->orderBy('ingredients_terapists.id', 'desc')
      ->first();

    $componentRowStatuses = (int) ($services->status_id ?? 0) === 9 ? [9, 'active'] : [9, 10, 'active', 'inactive'];

    $ingredients = DB::table('ingredients_services')
      ->leftJoin('regitems', 'ingredients_services.regitems_id', '=', 'regitems.id')
      ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
      ->select(
        'ingredients_services.id',
        'regitems.id as regitems_id', // Add this for select matching
        'regitems.Code as regitems_code',
        'regitems.SKUNumber as regitems_sku_number',
        'regitems.name as regitems_name',
        'regitems.MeasurementId',
        'uoms.Name as uom_name',
        'ingredients_services.qty',
        'ingredients_services.units',
        'ingredients_services.unit_cost',
        'ingredients_services.total_cost',
        'ingredients_services.statuses_id'
      )
      ->where('ingredients_services.ingredients_terapists_id', $id)
      ->whereIn('ingredients_services.statuses_id', $componentRowStatuses)
      ->get();

    $therapists = DB::table('terapist_services')
      ->leftJoin('employees', 'terapist_services.employes_id', '=', 'employees.id')
      ->select(
        'terapist_services.id',
        'terapist_services.terapist as employes_id', // Add this for select matching
        'terapist_services.terapist as employe_name',
        'terapist_services.qty',
        'terapist_services.to',
        'terapist_services.commission',
        'terapist_services.range_exist',
        'terapist_services.total_commission',
        'terapist_services.grand_total',
        'terapist_services.statuses_id'
      )
      ->where('terapist_services.ingredients_terapists_id', $id)
      ->whereIn('terapist_services.statuses_id', $componentRowStatuses)
      ->get();

    if ((int) ($services->is_range ?? 0) !== 1) {
      $therapists->transform(function ($therapist) {
        $therapist->range_exist = 0;
        return $therapist;
      });
    }

    $active_resource = DB::table('ingredients_terapists')
      // ->where('statuses_id', 9)
      ->where('id', $id)
      ->first();

    if ($active_resource) {
      $active_resource->is_range = (int) ($services->is_range ?? 0);
    }

    if ($active_resource) {
      $ingredients_count = DB::table('ingredients_services')
        ->where('ingredients_services.ingredients_terapists_id', $active_resource->id)
        ->whereIn('ingredients_services.statuses_id', [9, 'active'])
        ->count();

      $therapists_count = DB::table('terapist_services')
        ->where('terapist_services.ingredients_terapists_id', $active_resource->id)
        ->whereIn('terapist_services.statuses_id', [9, 'active'])
        ->count();
    }
    $ingredient_price = DB::table('ingredients_services')
      ->where('ingredients_services.ingredients_terapists_id', $active_resource->id)
      ->whereIn('ingredients_services.statuses_id', [9, 'active'])
      ->sum('total_cost');

    $therapist_commission = $this->calculateTherapistCommission(
      $active_resource,
      (float) ($services->price ?? 0),
      (float) $ingredient_price
    );

    $profit = $services->price - ($ingredient_price + $therapist_commission);
    $summary = "Therapists($therapists_count), Ingredients($ingredients_count)";
    $commissionStatusCounts = DB::table('commision_employe_details')
      ->where('service_id', $services->service_id)
      ->selectRaw('
        SUM(CASE WHEN statuses_id = 1 THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN statuses_id = 11 THEN 1 ELSE 0 END) as draft,
        SUM(CASE WHEN statuses_id = 2 THEN 1 ELSE 0 END) as verified
      ')
      ->first();

    // NEW: Fetch full lists for dropdowns
    $regitems_list = $this->regitemsWithUom()->map(function ($row) {
      return (object) [
        'id' => $row->id,
        'code' => $row->Code,
        'sku_number' => $row->SKUNumber,
        'name' => $row->Name,
        'MeasurementId' => $row->MeasurementId,
        'uom_name' => $row->uom_name,
      ];
    })->values();
    $employes_list = DB::table('employees')
      ->select('id', 'name')
      ->get(); // Adjust 'name' if it's 'Name'
    $actions = DB::table('actions')
      ->leftJoin('users', 'actions.user_id', '=', 'users.id')
      ->select('actions.action', 'actions.time', 'actions.reason', 'users.username as user')
      ->orderBy('actions.id', 'desc')
      ->where('pagename', 'Service Details')
      ->where('pageid', $id)
      ->get();

    return response()->json([
      'services' => $services,
      'ingredients' => $ingredients,
      'ingredeints_count' => $ingredients_count,
      'terapists_count' => $therapists_count,
      'created_at' => $services->created_at,
      'therapists' => $therapists,
      'regitems_list' => $regitems_list, // NEW
      'employes_list' => $employes_list, // NEW
      'services_status' => $services->status,
      'actions' => $actions,
      'piece_service' => $services->price,
      'summary' => $summary,
      'active_resource' => $active_resource,
      'profit' => $profit,
      'ingredient_price' => $ingredient_price,
      'commission_service' => $therapist_commission,
      'commission_status_counts' => [
        'pending' => (int) ($commissionStatusCounts->pending ?? 0),
        'draft' => (int) ($commissionStatusCounts->draft ?? 0),
        'verified' => (int) ($commissionStatusCounts->verified ?? 0),
      ],
    ]);
  }

  /**
   * "Kiosk Items" checklist behind the Service Components info modal's
   * Actions dropdown — a treatment package's own item list, entirely
   * separate from the service's recipe/cost-ingredients (ingredients_services/
   * ingredients_terapists, written by store_service()): a service_kiosk_items
   * row belongs directly to a services_id, no recipe header involved. $id
   * is a services_id — same value $('#service_id_info').val() holds and
   * edit_service() already uses.
   */
  public function serviceKioskItems($id)
  {
    $service = DB::table('services')
      ->leftJoin('categories', 'services.categories_id', '=', 'categories.id')
      ->where('services.id', $id)
      ->first(['services.id', 'services.ServiceName as service_name', 'categories.name as category_name']);

    $items = DB::table('service_kiosk_items')
      ->leftJoin('regitems', 'service_kiosk_items.regitems_id', '=', 'regitems.id')
      ->select(
        'service_kiosk_items.id',
        'service_kiosk_items.regitems_id',
        'regitems.Name as name',
        'service_kiosk_items.qty',
        'service_kiosk_items.units',
        'service_kiosk_items.unit_cost',
        'service_kiosk_items.is_issuable_to_therapist',
        'service_kiosk_items.statuses_id'
      )
      ->where('service_kiosk_items.services_id', $id)
      // Active AND inactive both list here (not just active) — an item
      // toggled Inactive via the Edit form still needs to show up so it
      // can be switched back, same as any other soft-deactivate in this
      // app rather than the row just disappearing with no way back.
      ->whereIn('service_kiosk_items.statuses_id', [9, 10])
      ->orderBy('service_kiosk_items.id')
      ->get()
      ->map(function ($row) {
        return [
          'id' => $row->id,
          'regitems_id' => $row->regitems_id,
          'name' => $row->name ?? ('Item #' . $row->id),
          'qty' => $row->qty,
          'unit' => $row->units,
          'unit_cost' => $row->unit_cost,
          'is_issuable_to_therapist' => (bool) ($row->is_issuable_to_therapist ?? true),
          'is_active' => (int) $row->statuses_id === 9,
        ];
      });

    // The Add/Edit Item form's regitem picker no longer needs this
    // embedded here — it searches/paginates on demand instead (see
    // regitemSearch()).
    return response()->json([
      'items' => $items,
      'service' => $service,
    ]);
  }

  /**
   * Adds a brand-new item to a service's Kiosk Items list — a standalone
   * service_kiosk_items row, independent of that service's recipe/
   * ingredients_terapists header (see serviceKioskItems() above).
   */
  public function storeServiceKioskItem(Request $request, $id)
  {
    abort_unless(Gate::allows('Service-Edit'), 403);

    $validated = $request->validate([
      'regitems_id' => 'required|integer|exists:regitems,id',
      'qty' => 'required|numeric|min:0',
      'is_issuable_to_therapist' => 'nullable|boolean',
      'status' => 'nullable|in:active,inactive',
    ]);

    $regitem = DB::table('regitems')
      ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
      ->where('regitems.id', $validated['regitems_id'])
      ->first(['regitems.Name as name', 'regitems.averageCost', 'regitems.RetailerPrice', 'uoms.Name as uom_name']);

    $isIssuable = $request->boolean('is_issuable_to_therapist', true);
    $isActive = ($validated['status'] ?? 'active') !== 'inactive';
    // No longer a manual field on the Add/Edit Item form — sourced from the
    // regitem's own recorded cost instead (same averageCost-then-
    // RetailerPrice fallback ServiceKioskItemsSeeder already uses).
    $unitCost = (float) ($regitem->averageCost ?: $regitem->RetailerPrice ?: 0);

    $item = \App\Models\service_kiosk_item::create([
      'services_id' => $id,
      'regitems_id' => $validated['regitems_id'],
      'qty' => $validated['qty'],
      'unit_cost' => $unitCost,
      'total_cost' => $validated['qty'] * $unitCost,
      'units' => $regitem->uom_name ?? null,
      'statuses_id' => $isActive ? 9 : 10,
      'is_issuable_to_therapist' => $isIssuable ? 1 : 0,
      'users_id' => Auth::id(),
    ]);

    return response()->json([
      'message' => 'Item added.',
      'item' => [
        'id' => $item->id,
        'name' => $regitem->name ?? ('Item #' . $item->id),
        'qty' => $item->qty,
        'unit' => $item->units,
        'unit_cost' => $item->unit_cost,
        'is_issuable_to_therapist' => $isIssuable,
        'is_active' => $isActive,
      ],
    ]);
  }

  /**
   * Edits an existing Kiosk Items row's item/qty/cost/issuable/status.
   * Scoped to this service's own services_id so a tampered payload can't
   * touch another service's items.
   */
  public function updateServiceKioskItem(Request $request, $id, $itemId)
  {
    abort_unless(Gate::allows('Service-Edit'), 403);

    $validated = $request->validate([
      'regitems_id' => 'required|integer|exists:regitems,id',
      'qty' => 'required|numeric|min:0',
      'is_issuable_to_therapist' => 'nullable|boolean',
      'status' => 'nullable|in:active,inactive',
    ]);

    $line = DB::table('service_kiosk_items')
      ->where('id', $itemId)
      ->where('services_id', $id)
      ->first();

    if (!$line) {
      return response()->json(['message' => 'Item not found for this service.'], 404);
    }

    $regitem = DB::table('regitems')
      ->leftJoin('uoms', 'regitems.MeasurementId', '=', 'uoms.id')
      ->where('regitems.id', $validated['regitems_id'])
      ->first(['regitems.Name as name', 'regitems.averageCost', 'regitems.RetailerPrice', 'uoms.Name as uom_name']);

    $isIssuable = $request->boolean('is_issuable_to_therapist', true);
    $isActive = ($validated['status'] ?? 'active') !== 'inactive';
    // No longer a manual field on the Add/Edit Item form — sourced from the
    // regitem's own recorded cost instead (same averageCost-then-
    // RetailerPrice fallback ServiceKioskItemsSeeder already uses).
    $unitCost = (float) ($regitem->averageCost ?: $regitem->RetailerPrice ?: 0);

    DB::table('service_kiosk_items')->where('id', $itemId)->update([
      'regitems_id' => $validated['regitems_id'],
      'qty' => $validated['qty'],
      'unit_cost' => $unitCost,
      'total_cost' => $validated['qty'] * $unitCost,
      'units' => $regitem->uom_name ?? null,
      'is_issuable_to_therapist' => $isIssuable ? 1 : 0,
      'statuses_id' => $isActive ? 9 : 10,
      'updated_at' => now(),
    ]);

    return response()->json([
      'message' => 'Item updated.',
      'item' => [
        'id' => (int) $itemId,
        'name' => $regitem->name ?? ('Item #' . $itemId),
        'qty' => $validated['qty'],
        'unit' => $regitem->uom_name ?? null,
        'unit_cost' => $unitCost,
        'is_issuable_to_therapist' => $isIssuable,
        'is_active' => $isActive,
      ],
    ]);
  }


  function edit_service($id)
  {
    $service = service::find($id);

    if (!$service) {
      return response()->json(['message' => 'Service not found'], 404);
    }

    return response()->json(['service' => $service]);
  }
  public function ingredient_terapist_info($id)
  {
    $service = service::find($id);
    $range_id = null;
    $data = null;
    if ($service->range_services_id != null) {
      $range_id = $service->range_services_id;
      $data = db::table('range_services_details')
        ->where('range_services_id', $range_id)
        ->get();
    }

    return response()->json(['data' => $data]);
  }
}
