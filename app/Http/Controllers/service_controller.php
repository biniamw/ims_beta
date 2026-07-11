<?php

namespace App\Http\Controllers;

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
  Service
};
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class service_controller extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $host = env('APP_URL');

    $spa_catagories = DB::table('categories')
      ->where('categories.type', 'spa')
      ->get();

    return view('service.services', [
      'host' => $host,
      'spa_categories' => $spa_catagories,
    ]);
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'service_type' => 'required|in:salon_spa,gym,clinic',
      'categories_id' => 'required|exists:categories,id',
      'name' => 'required|string|max:255',
      'statuses_id' => 'required|exists:statuses,id',
      'duration' => 'required|integer|min:1|max:60',
      'tolerance' => 'required|integer|min:1|max:60',
      'price' => 'required|numeric|min:0',
      'remark' => 'nullable|string',
      'users_id' => 'nullable|exists:users,id',
    ]);

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()], 422);
    }

    $service = Service::create($request->all());
    return response()->json(['message' => 'Service added successfully!', 'service' => $service], 201);
  }
  public function services_list_spa()
  {
    $services = DB::table('services')
      ->join('categories', 'services.categories_id', '=', 'categories.id')
      ->where('categories.type', 'clinic')
      ->select('services.id', 'services.ServiceName as name', 'services.service_type')
      ->get();

    return response()->json(['services' => $services]);
  }

  public function catagory_list_spa()
  {
    // Corrected method name
    $categories = DB::table('categories')
      ->where('type', 'clinic')
      ->select('id', 'Name')
      ->get();

    return response()->json(['categories' => $categories]);
  }
  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }
}
