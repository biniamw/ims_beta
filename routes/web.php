<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PurchaseOrderController,CategoryController,ItemController,
ZoneController,RegionController,PurchaseContractController};
use App\Http\Controllers\spa\clientController;
use App\Http\Controllers\services\service_controller;
use App\Http\Controllers\range\range;
use App\Http\Controllers\Booking\booking;
use App\Http\Controllers\Store\StoreDeviceController;
use App\Http\Controllers\Store\StoreKioskController;
use Andegna\DateTimeFactory;
use App\Http\Controllers\commision\CommissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Clinic\{DNMedicalQuestionController,DNPatientCardController,TreatmentController,DNAppointmentController,DNVitalSignController,DNQueueController};
// use App\Http\Controllers\service_controller;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return view('ims');
// });

Route::get('/', function () {
    if(Auth::check()){
        return Redirect::to('/ims');
    }
    else{
        return view('auth.login');
    }
});


Auth::routes();

// Store Material Issue kiosk — a standalone, unauthenticated-but-token-gated
// tablet surface (no Laravel session/user); the `kiosk.token` middleware (a
// long random per-device token) is the real auth boundary for this group.
// The page shell itself is deliberately NOT behind `kiosk.token`: a plain
// browser refresh/reload can't send the X-Kiosk-Token header, and the token
// is supplied via a ?token= query param on first load instead.
Route::get('/store-kiosk', [StoreKioskController::class, 'show'])->name('store-kiosk.show');

Route::middleware('kiosk.token')->prefix('store-kiosk')->group(function () {
    Route::get('/pending', [StoreKioskController::class, 'pending'])->name('store-kiosk.pending');
    Route::get('/pending-receipt', [StoreKioskController::class, 'pendingReceipt'])->name('store-kiosk.pending-receipt');
    Route::get('/officers', [StoreKioskController::class, 'officers'])->name('store-kiosk.officers');
    Route::post('/confirm-issue', [StoreKioskController::class, 'confirmIssue'])->name('store-kiosk.confirm-issue');
    Route::post('/confirm-receipt', [StoreKioskController::class, 'confirmReceipt'])->name('store-kiosk.confirm-receipt');
    Route::post('/reject', [StoreKioskController::class, 'reject'])->name('store-kiosk.reject');
    Route::post('/my-transactions', [StoreKioskController::class, 'myTransactions'])->name('store-kiosk.my-transactions');
});

// Consent Kiosk — paired through the same store_devices table/token as
// Store Kiosk above (purpose = 'consent', see StoreDevice::kioskPath()),
// not a separate device system. The page shell (the existing
// spa_concent_pusher_index queue view, also reachable at the /consent-kiosk
// alias) stays outside all middleware so the first ?token= load can be
// captured by JS and persisted to localStorage; check-consent (its
// polling endpoint) and register_device move behind the same kiosk.token
// middleware Store Kiosk uses. send-consent/trigger-consent stay in the
// `auth` group below — those are staff actions, not something the kiosk
// tablet itself calls.
Route::get('/spa_concent_pusher', [clientController::class, 'spa_concent_pusher_index'])->name('consent-kiosk.show');
Route::get('/consent-kiosk', [clientController::class, 'spa_concent_pusher_index'])->name('consent-kiosk.show.alias');

Route::middleware('kiosk.token')->group(function () {
    Route::get('/check-consent/{dev_id}', [clientController::class, 'checkConsent'])->name('consent-kiosk.check');
});

// register_device is the older, unmanaged concet_tablets self-registration
// flow (a client-generated browser fingerprint, distinct from the
// admin-paired store_devices token above) — kept reachable with no gate
// since it's how an unpaired tablet identifies itself in the first place,
// same trust boundary as check-consent/consent_store below (physical
// possession of the kiosk is what's actually trusted here).
Route::post('/register_device', [clientController::class, 'register_device']);

// Shared with staff pages (spa/clients.blade.php, spa/temd.blade.php) that
// call these same endpoints from an authenticated session — this group
// accepts either that session or a valid kiosk device token, so neither
// caller needs a second copy of the route.
Route::middleware('auth.or.consent-kiosk')->group(function () {
    Route::get('/spa_client_show/{id}', [clientController::class, 'spa_client_show']);
    Route::get('/client_module_list/{id}', [clientController::class, 'client_module_list']);
    Route::post('/consent_store', [clientController::class, 'consent_store'])->name('consent.store');
});

Route::get('/ims', 'HomeController@index');
Route::get('memberlist','AfmembersController@memberlist');
Route::get('showqrcode','AfmembersController@showqrcode');
Route::get('AA','AfmembersController@AA');
Route::get('showid','AfmembersController@showid');
Route::get('AA','AfmembersController@AA');
Route::get('adema','AfmembersController@adema');



Route::group(['middleware' => ['auth']], function() {
    // Spa Module routes
      //Client
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/spa_clients', [clientController::class, 'index'])->name('client');
    Route::get('/get-subcities/{id}', [clientController::class, 'get_subcities']);
    Route::get('/get-face-id/{id}', [clientController::class, 'getFaceId']);
    Route::get('/get-fingerprint/{id}', [clientController::class, 'getFingerprint']);
    Route::post('/client_register', [clientController::class, 'create']);
    Route::get('/get_client_status', [clientController::class, 'get_client_status']);
    Route::get('/spa_show_clients', [clientController::class, 'show']);
    // spa_client_show/client_module_list moved to the auth.or.consent-kiosk
    // group below — they're shared between this staff session and the
    // unauthenticated Consent Kiosk tablet (see the group near the
    // kiosk.token routes above).
    Route::get('/get_country_list', [clientController::class, 'get_country_list']);
    Route::get('/spa_settings', [clientController::class, 'spa_settings']);
    Route::get('/spa-settings/therapist-roles', [clientController::class, 'getSpaTherapistRoleSettings']);
    Route::post('/spa-settings/therapist-roles', [clientController::class, 'saveSpaTherapistRoleSetting']);
    Route::get('/spa-settings/rooms', [clientController::class, 'getSpaRooms']);
    Route::post('/spa-settings/rooms', [clientController::class, 'saveSpaRoom']);
    Route::get('/spa-settings/floors', [clientController::class, 'getFloorSettings']);
    Route::post('/spa-settings/floors', [clientController::class, 'saveFloor']);
    Route::get('/spa-settings/booking-time', [clientController::class, 'getBookingTimeSettingJson']);
    Route::post('/spa-settings/booking-time', [clientController::class, 'saveBookingTimeSetting']);
    Route::get('/spa-settings/ticket-settings', [clientController::class, 'getTicketSettingJson']);
    Route::post('/spa-settings/ticket-settings', [clientController::class, 'saveTicketSetting']);
    Route::post('/consent/{consent}/status', [ClientController::class, 'updateConsentStatus'])->name(
      'consent.update.status'
    );
    Route::get('/spa_user_profile/{id}', [clientController::class, 'spa_user_profile']);
    Route::post('/create_client_module', [clientController::class, 'create_client_module']);
    Route::get('/info_recreation/{id}', [clientController::class, 'info_recreation']);
    Route::get('/info_recreation_edit/{id}/{clientId}', [clientController::class, 'info_recreation']);
    // Route::get('/consent-data', [clientController::class, 'getConsentData']);
    // One route handles both with and without params
    Route::get('/consent-data/{category?}/{service?}', [clientController::class, 'getConsentData']);
    // store material issue — device token admin + officer PIN management
    // (surfaced as a "Store Kiosk" tab inside /spa_settings, not its own page)
    Route::get('/store-devices/data', [StoreDeviceController::class, 'data'])->name('store-devices.data');
    Route::get('/store-devices/settings', [StoreDeviceController::class, 'getSettings'])->name('store-devices.settings.get');
    Route::post('/store-devices/settings', [StoreDeviceController::class, 'updateSettings'])->name('store-devices.settings.update');
    Route::post('/store-devices', [StoreDeviceController::class, 'store'])->name('store-devices.store');
    Route::get('/store-devices/{id}', [StoreDeviceController::class, 'show'])->name('store-devices.show');
    Route::put('/store-devices/{id}', [StoreDeviceController::class, 'update'])->name('store-devices.update');
    Route::post('/store-devices/{id}/toggle-active', [StoreDeviceController::class, 'toggleActive'])->name('store-devices.toggle-active');
    Route::post('/store-devices/{id}/regenerate-token', [StoreDeviceController::class, 'regenerateToken'])->name('store-devices.regenerate-token');
    Route::post('/store-devices/{id}/revoke-token', [StoreDeviceController::class, 'revokeToken'])->name('store-devices.revoke-token');
    Route::get('/store-devices/{id}/reveal-token', [StoreDeviceController::class, 'revealToken'])->name('store-devices.reveal-token');
    Route::get('/store-devices/{id}/actions', [StoreDeviceController::class, 'actions'])->name('store-devices.actions');
    Route::get('/store-devices/officers/data', [StoreDeviceController::class, 'officersData'])->name('store-devices.officers.data');
    Route::post('/store-devices/officers/{employeeId}/pin', [StoreDeviceController::class, 'setOfficerPin'])->name('store-devices.officers.set-pin');
    Route::delete('/store-devices/officers/{employeeId}/pin', [StoreDeviceController::class, 'clearOfficerPin'])->name('store-devices.officers.clear-pin');
    // Consent Kiosk devices are managed through these same /store-devices/*
    // routes (purpose = 'consent', see StoreDevice::kioskPath()) — no
    // separate device table/controller/routes.
    // service
    Route::get('/services', [service_controller::class, 'index']);
    Route::get('/service_status', [service_controller::class, 'service_status']);
    Route::post('/services', [service_controller::class, 'store'])->name('services.store');
    Route::get('/services_list_spa', [service_controller::class, 'services_list_spa']);
    Route::get('/category_list_spa', [service_controller::class, 'catagory_list_spa']);
    Route::get('/service_list', [service_controller::class, 'service_list']);
    Route::post('/servicesstore', [service_controller::class, 'store_service'])->name('services.store_service');
    Route::get('/service_ingredients/{id}', [service_controller::class, 'getIngredients']);
    Route::get('/service_therapists/{id}', [service_controller::class, 'getTherapists']);
    Route::get('/service_info/{id}', [service_controller::class, 'service_info']);
    Route::get('/ingredients_terapist_info/{id}', [service_controller::class, 'ingredients_terapist_info']);
    Route::get('/service_regitem_options', [service_controller::class, 'regitemOptions']);
    Route::get('/service_kiosk_item_regitem_search', [service_controller::class, 'regitemSearch']);
    Route::get('/service_kiosk_items/{id}', [service_controller::class, 'serviceKioskItems']);
    Route::post('/service_kiosk_items/{id}/items', [service_controller::class, 'storeServiceKioskItem']);
    Route::put('/service_kiosk_items/{id}/items/{itemId}', [service_controller::class, 'updateServiceKioskItem']);
    Route::get('/edit_service/{id}', [service_controller::class, 'edit_service']);
    Route::get('/main_servies_terapist_ingredient_info/{id}', [
      service_controller::class,
      'main_servies_terapist_ingredient_info',
    ]);
    Route::get('/service-details/{id}', [service_controller::class, 'getServiceDetails']);


    // spa_commission
    Route::get('/spa_commission', [CommissionController::class, 'index']);
    Route::get('/spa_employee_list', [CommissionController::class, 'spa_employee_list']);
    Route::get('/search-terapist', [CommissionController::class, 'search']);
    Route::get('/search-employee-autocomplete', [CommissionController::class, 'autocomplete']);
    Route::post('/save_commission', [CommissionController::class, 'save_commission']);
    Route::get('/employee_commision_show_information/{id}/{month}', [
      CommissionController::class,
      'employee_commision_show_information',
    ]);
    Route::get('/commission_table', [CommissionController::class, 'commission_table']);
    Route::get('/commission-summary', [CommissionController::class, 'commission_summary']);
    Route::get('/commission-month/settings', [CommissionController::class, 'getCommissionMonthSettings']);
    Route::post('/commission-month/settings', [CommissionController::class, 'saveCommissionMonthSettings']);
    Route::get('/commission-month/list', [CommissionController::class, 'getCommissionMonthRecords']);
    Route::post('/commission-month/save', [CommissionController::class, 'saveCommissionMonth']);
    Route::get('/commissions_by_month/{month}', [CommissionController::class, 'commissionsByMonth']);
    Route::get('/commission/table/partial', [CommissionController::class, 'commissionTablePartial']);
    Route::get('/commission-data/{month}', [CommissionController::class, 'getMonthData']);
    Route::post('/get-commission', [CommissionController::class, 'get_commission']);
    Route::post('/get-commission_range', [CommissionController::class, 'get_commission_range']);
    Route::post('/commission/update-status', [CommissionController::class, 'updateStatus'])->name('commission.updateStatus');
    Route::get('/edit_range_flat/{emp_id}/{tiket}/{date}', [CommissionController::class, 'edit_range_flat']);
    Route::get('/commission/get-ticket-logs', [CommissionController::class, 'getTicketLogs']);
    Route::get('/commission/get-amendment-logs', [CommissionController::class, 'getAmendmentLogs']);
    Route::post('/commission/amend', [CommissionController::class, 'amendCommission'])->name('commission.amend');
    Route::get('/amend_commision_check/{emp_id}/{month}/{year}/{subtotal}', [CommissionController::class, 'amend_commision_check']);
    Route::get('/clear-amend-commission', [CommissionController::class, 'clearAmendCommission'])->name('clear.amend');
    Route::post('/commission/master-approve', [CommissionController::class, 'masterApprove']);
    // Route::get('/months', function () {
    //   $year = now()->year; // or any active year
    //   $months = [];

    //   for ($m = 1; $m <= 12; $m++) {
    //     $date = \Carbon\Carbon::create($year, $m, 1);
    //     $months[] = [
    //       'full_month' => $date->format('Y-m'), // value
    //       'month_name' => $date->format('F Y'), // label
    //     ];
    //   }

    //   return response()->json($months);
    Route::get('/months', function (\Illuminate\Http\Request $request) {
      $ethToday = DateTimeFactory::now();

      // Get the actual current year and month for comparison
      $currentYear = $ethToday->getYear();
      $currentMonth = $ethToday->getMonth();

      $year = (int) ($request->query('year') ?? $currentYear);

      // Validate year
      if ($year < 1900 || $year > 2100) {
        $year = $currentYear;
      }

      $months = [];

      for ($m = 1; $m <= 13; $m++) {
        $ethDate = DateTimeFactory::of($year, $m, 1);

        $months[] = [
          'month_number' => $m,
          'month_name' => $ethDate->format('F') . ' ' . $year,
          // Returns true only if the year matches AND the loop index matches the current month
          'is_current' => $year === $currentYear && $m === $currentMonth,
        ];
      }

      return response()->json([
        'requested_year' => $year,
        'current_ethiopian_month' => $currentMonth,
        'months' => $months,
      ]);
    });
    // For multiple question operations
    Route::put('/concent_update', [clientController::class, 'concent_update']);
    Route::get('/concent_show_single/{id}', [clientController::class, 'concent_show_single']);
    Route::get('/concent_show_multipe/{id}', [clientController::class, 'concent_show_multipe']);
    Route::get('/concent_question_option_edit_data/{id}', [clientController::class, 'concent_question_option_edit_data']);
    Route::post('/concent_question_option_update/{id}', [clientController::class, 'concent_question_option_update']);
    Route::get('/concent_question_option_info/{id}', [clientController::class, 'concent_question_option_info']);
    Route::get('/concent_question_option_edit_data/{id}', [clientController::class, 'concent_question_option_edit_data']);
    Route::post('/concent_question_option_update/{id}', [clientController::class, 'concent_question_option_update']);
    Route::get('/concent_show', [clientController::class, 'concent_show']);
    Route::get('/get_concent_choise/{id}', [clientController::class, 'get_concent_choise']);
    Route::post('/concent/{id}/status', [clientController::class, 'changeStatus']);
    Route::get('/get_concent_list_spa', [clientController::class, 'get_concent_list_spa']);
    // consent_store moved to the auth.or.consent-kiosk group below (shared
    // with the Consent Kiosk's guest-facing form submit).
    Route::post('/consent_update', [clientController::class, 'consent_update'])->name('consent.update');
    Route::get('/client_concent/{id}', [clientController::class, 'client_concent']);
    Route::get('/client_concent_form_info/{id}/{mode}/{catagory}/{service}', [  clientController::class,'client_concent_form_info']);
    // register_device moved to its own unguarded route above — it's only
    // ever called by the kiosk tablet itself, never a staff page.

        // For single question operations
    Route::post('/questions', [clientController::class, 'store_questions']);
    Route::put('/questions/{id}', [clientController::class, 'update_question'])->where('id', '[0-9]+');
    Route::get('/spa_concent/{id}/{service}', [clientController::class, 'spa_concent_index']);
    // spa_concent_pusher (the kiosk queue page) and check-consent (its
    // polling endpoint) moved out of this auth group — see the
    // kiosk.token-gated group near the Store Kiosk routes above. Both are
    // hit by an unauthenticated tablet, not a logged-in staff session, so
    // they can't live behind `auth`.
    Route::post('/send-consent', [clientController::class, 'sendConsent']);
    Route::post('/trigger-consent', [clientController::class, 'triggerConsent']);
    Route::get('/parent-action', [clientController::class, 'parent_action']);
    Route::get('/get-consent-data', [ClientController::class, 'showConsentForm']);


    // Range
    Route::post('/save_range', [range::class, 'saveRange']);
    Route::get('/range_list', [range::class, 'range_list']);
    Route::get('/range_show_information/{id}', [range::class, 'range_show_information']);
    Route::post('/range/{range}/status', [range::class, 'updateConsentStatus'])->name('range.update.status');
    route::get('get_range_service_list_spa', [range::class, 'get_range_service_list_spa']);
    route::get('ingredient_terapist_info/{id}', [service_controller::class, 'ingredient_terapist_info']);

    //Booking
    Route::get('/booking', [booking::class, 'index_booking']);
    Route::post('/booking', [booking::class, 'store']);
    Route::post('/booking/{booking}/status', [booking::class, 'updateStatus']);
    Route::post('/booking/service/{bookingService}/slot', [booking::class, 'updateServiceSlot']);
    Route::get('/booking/status-summary', [booking::class, 'bookingStatusSummary']);
    Route::get('/booking/assignment-attendance', [booking::class, 'assignmentAttendance']);
    Route::get('/booking/assignment-customers', [booking::class, 'assignmentCustomers']);
    Route::get('/booking/assignment-attendance-datatable', [booking::class, 'assignmentAttendanceDataTable']);
    Route::get('/booking/assignment-customers-datatable', [booking::class, 'assignmentCustomersDataTable']);
    Route::get('/booking/assignment-available-therapists', [booking::class, 'assignmentAvailableTherapists']);
    Route::get('/booking/assignment-available-rooms', [booking::class, 'assignmentAvailableRooms']);
    Route::get('/booking/assignment-therapist-filter-options', [booking::class, 'assignmentTherapistFilterOptions']);
    Route::get('/booking/assignment-employee-tasks', [booking::class, 'assignmentEmployeeTasks']);
    Route::post('/booking/assignment-add-service', [booking::class, 'addServiceToBooking']);
    Route::post('/booking/assignment-remove-service', [booking::class, 'removeBookingService']);
    Route::post('/booking/assignment-cancel-service', [booking::class, 'cancelBookingService']);
    Route::post('/booking/assignment-uncancel-service', [booking::class, 'uncancelBookingService']);
    Route::post('/booking/assignment-assign-therapist', [booking::class, 'assignTherapistToBookingService']);
    Route::post('/booking/assignment-start-service', [booking::class, 'startBookingService']);
    Route::post('/booking/assignment-finish-service', [booking::class, 'finishBookingService']);
    Route::post('/booking/assignment-undo-assign-therapist', [booking::class, 'undoAssignTherapistFromBookingService']);
    Route::post('/booking/assignment-undo-start-service', [booking::class, 'undoStartBookingService']);
    Route::post('/booking/assignment-undo-finish-service', [booking::class, 'undoFinishBookingService']);
    Route::get('/booking/assignment-material-issue-status', [booking::class, 'assignmentMaterialIssueStatus']);
    Route::get('/booking/{booking}/actions', [booking::class, 'actions']);
    Route::get('/booking/{booking}/details', [booking::class, 'details']);
    Route::get('/booking/services-by-category/{categoryId}', [booking::class, 'services_by_category']);
    Route::get('/treatment_package', [booking::class, 'treatment_package_index']);
    Route::get('/treatment_package/list', [booking::class, 'treatmentPackageList']);
    Route::get('/treatment_package/datatable', [booking::class, 'treatmentPackageDataTable']);
    Route::get('/treatment_package/category-options', [booking::class, 'treatmentPackageCategoryOptions']);
    Route::get('/treatment_package/therapist-options', [booking::class, 'treatmentPackageTherapistOptions']);
    Route::get('/treatment_package/{id}/details', [booking::class, 'treatmentPackageDetails']);
    Route::get('/treatment_package/{id}/print', [booking::class, 'treatmentPackagePrint']);
    Route::post('/treatment_package/{id}/issue', [booking::class, 'treatmentPackageIssue']);
    Route::post('/treatment_package/{id}/receive', [booking::class, 'treatmentPackageReceive']);
    Route::post('/treatment_package/{id}/undo-issue', [booking::class, 'treatmentPackageUndoIssue']);
    Route::post('/treatment_package/{id}/undo-receive', [booking::class, 'treatmentPackageUndoReceive']);
    Route::post('/treatment_package/{id}/return', [booking::class, 'treatmentPackageReturn']);
    Route::post('/treatment_package/{id}/undo-return', [booking::class, 'treatmentPackageUndoReturn']);
    Route::post('/treatment_package/{id}/void', [booking::class, 'treatmentPackageVoid']);
    Route::get('/treatment_package/{id}/log', [booking::class, 'treatmentPackageActionLog']);
    // patients' module routes
    Route::get('/patients', 'Clinic\DNPatientController@patients')->name('patients');
    Route::get('/patient-cards', 'Clinic\DNPatientController@getPatientCardsDataTable')->name('patients.cards');
    Route::get('/list-patients', 'Clinic\DNPatientController@listPatients')->name('patients.list');
    Route::post('/save-patient', 'Clinic\DNPatientController@savePatient')->name('patients.save');
    Route::get('/patient/{id}', 'Clinic\DNPatientController@getPatient')->name('patients.get');
    Route::get('/patient/card/{id}','ClinicDNPatientCardController@patientCard')->name('patients.card');

    Route::get('/get-subcities/{id}', 'Clinic\DNPatientController@getSubcities')->name('get.subcities');

        // Patient Cards Module Routes
   // Patient Cards Module Routes (Using relative string namespace)
Route::controller('Clinic\DNPatientCardController')->group(function () {
    Route::get('/patient/card/{id}', 'patientCard')->name('patients.card');
    Route::post('/save-patient-card/{id}', 'savePatientCard')->name('patient-cards.save');
    Route::get('/patient-card/{id}', 'getPatientCard')->name('patient-cards.get');
    Route::delete('/void-patient-card/{id}', 'voidPatientCard')->name('patient-card.void');
    Route::put('/undovoid-patient-card/{id}', 'undoVoidPatientCard')->name('patient-card.undo-void');
    Route::post('/confirm-patient-card/{id}', 'confirmPatientCard')->name('patient-card.confirm');
    Route::post('/invoice-patient-card/{id}', 'invoicePatientCard')->name('patient-card.invoice');
    Route::put('/back-to-draft-patient-card/{id}', 'backToDraftPatientCard')->name('patient-card.back-to-draft');
    Route::put('/set-expired-patient-card/{id}', 'setExpiredPatientCard')->name('patient-card.set-expired');
});

    Route::get('/search-relative', 'DNPatientRelativeController@searchRelative')->name('search-relative');
    Route::post('/save-relatives/{id}', 'DNPatientRelativeController@saveRelatives')->name('relatives.save');
    Route::get('/patient-relatives/{id}', 'DNPatientRelativeController@getRelatives')->name('patient-relatives.get');
    Route::get('/patient-relative/{id}', 'DNPatientRelativeController@getRelative')->name('patient-relative.get');
    Route::delete('/void-relative/{id}', 'DNPatientRelativeController@voidRelative')->name('relative.void');

    Route::get('/get-sponsor-companies/{id}', 'DNSponsorCompanyController@getSponsorCompanies')->name('get.sponsor-companies');
    Route::get('/get-sponsored-customers/{id}', 'DNSponsoredCustomerController@getSponsoredCustomers')->name('get.sponsored-customers');
    Route::post('/save-sponsors/{id}', 'DNPatientSponsorController@saveSponsors')->name('sponsors.save');
    Route::get('/patient-sponsors/{id}', 'DNPatientSponsorController@getSponsors')->name('patient-sponsors.get');
    Route::get('/patient-sponsor/{id}', 'DNPatientSponsorController@getSponsor')->name('patient-sponsor.get');
    Route::delete('/void-sponsor/{id}', 'DNPatientSponsorController@voidSponsor')->name('sponsor.void');

    Route::get('/sponsor-companies', 'DNSponsorCompanyController@sponsorCompanies')->name('sponsor-companies');
    Route::get('/list-sponsor-companies', 'DNSponsorCompanyController@listSponsorCompanies')->name('sponsor-companies.list');
    Route::post('/save-sponsor-company', 'DNSponsorCompanyController@saveSponsorCompany')->name('sponsor-companies.save');
    Route::get('/sponsor-company/{id}', 'DNSponsorCompanyController@getSponsorCompany')->name('sponsor-companies.get');

    Route::get('/sponsored-customers', 'DNSponsoredCustomerController@sponsoredCustomers')->name('sponsored-customers');
    Route::get('/list-sponsored-customers', 'DNSponsoredCustomerController@listSponsoredCustomers')->name('sponsored-customers.list');
    Route::post('/save-sponsored-customer', 'DNSponsoredCustomerController@saveSponsoredCustomer')->name('sponsored-customers.save');
    Route::get('/sponsored-customer/{id}', 'DNSponsoredCustomerController@getSponsoredCustomer')->name('sponsored-customers.get');

    Route::post('/save-file/{id}', 'DNPatientFileController@saveFile')->name('files.save');
    Route::get('/file/{id}', 'DNPatientFileController@getFile')->name('files.get');
    Route::put('/verify-file/{id}', 'DNPatientFileController@verifyFile')->name('files.verify');
    Route::delete('/void-file/{id}', 'DNPatientFileController@voidFile')->name('files.void');
    Route::put('/undovoid-file/{id}', 'DNPatientFileController@undoVoidFile')->name('files.undo-void');
    Route::put('/back-to-draft-file/{id}', 'DNPatientFileController@backToDraftFile')->name('files.back-to-draft-file');

    Route::post('/save-payment-order/{from}', 'DNPaymentOrderController@savePaymentOrder')->name('payment-orders.save');
    Route::get('/payment-orders', 'DNPaymentOrderController@PaymentOrders')->name('payment-orders');
    Route::get('/list-payment-orders', 'DNPaymentOrderController@listPaymentOrders')->name('payment-orders.list');
    Route::get('/payment-order/{from}/{id}', 'DNPaymentOrderController@getPaymentOrder')->name('payment-orders.get');
    Route::put('/back-to-draft-payment-order/{from}/{id}', 'DNPaymentOrderController@backToDraftPaymentOrder')->name('payment-orders.back-to-draft');
    Route::put('/invoice-payment-order/{id}', 'DNPaymentOrderController@invoicePaymentOrder')->name('payment-orders.invoice');
    Route::delete('/void-payment-order/{id}', 'DNPaymentOrderController@voidPaymentOrder')->name('payment-orders.void');
    Route::put('/undovoid-payment-order/{id}', 'DNPaymentOrderController@undoVoidPaymentOrder')->name('payment-orders.undo-void');
    Route::put('/undo-back-to-po/{id}', 'DNPaymentOrderController@undoBackToPaymentOrder')->name('payment-orders.undo-back-to-po');

    Route::post('/save-invoice', 'DNInvoiceController@saveInvoice')->name('invoices.save');
    Route::get('/invoices', 'DNInvoiceController@invoices')->name('invoices');
    Route::get('/list-invoices/{id}', 'DNInvoiceController@listInvoices')->name('invoices.list');
    Route::get('/invoice/{id}', 'DNInvoiceController@getInvoice')->name('invoices.get');
    Route::get('/getallpaymentorders', 'DNInvoiceController@getallpaymentorders')->name('getallpaymentorders');
    // --
    Route::put('/change-to-paid-invoice/{id}', 'DNInvoiceController@changeToPaidInvoice')->name('invoices.paid');
    Route::put('/back-to-draft-invoice/{id}', 'DNInvoiceController@backToDraftInvoice')->name('invoices.back-to-draft');
    Route::put('/change-to-pending-invoice/{id}', 'DNInvoiceController@changeToPendingInvoice')->name('invoices.pending');
    Route::put('/back-to-pending-invoice/{id}', 'DNInvoiceController@backToPendingInvoice')->name('invoices.back-to-pending');
    Route::put('/verify-invoice/{id}', 'DNInvoiceController@verifyInvoice')->name('invoices.verify');
    Route::put('/back-to-verified-invoice/{id}', 'DNInvoiceController@backToVerifiedInvoice')->name('invoices.back-to-verified');
    Route::put('/confirm-invoice/{id}', 'DNInvoiceController@confirmInvoice')->name('invoices.confirm');
    Route::put('/refund-invoice/{id}', 'DNInvoiceController@refundInvoice')->name('invoices.refund');
    Route::put('/undorefund-invoice/{id}', 'DNInvoiceController@undoRefundInvoice')->name('invoices.undo-refund');
    Route::delete('/void-invoice/{id}', 'DNInvoiceController@voidInvoice')->name('invoices.void');
    Route::put('/undovoid-invoice/{id}', 'DNInvoiceController@undoVoidInvoice')->name('invoices.undo-void');
    Route::put('/send-split-invoice/{id}', 'DNInvoiceController@splitInvoice')->name('invoices.split-invoice');
    // --
    Route::get('/list-waiting-invoices', 'DNInvoiceController@listWaitings')->name('waiting-invoices.list');
    Route::get('/waiting-invoice/{id}', 'DNInvoiceController@getWaiting')->name('waiting-invoices.get');
    Route::get('/get-station-mrc/{id}', 'DNInvoiceController@getStationMRC')->name('invoices.get-station-mrc');
    Route::get('/getinvoiceandfsnumber/{store}/{mrc}/{payment}/{addoredit}', 'DNInvoiceController@getinvoiceandfsnumber')->name('invoices.get-invoice-fs-and-number');
    Route::get('/getinvoiceandmanulnumber/{store}/{payment}/{addoredit}', 'DNInvoiceController@getinvoiceandmanulnumber')->name('invoices.get-invoice-manual-and-number');

// Round #2
Route::get('/appointments', [DNAppointmentController::class, 'appointments'])->name('patients.appointments');
Route::post('/save-appointment', [DNAppointmentController::class, 'saveAppointment'])->name('appointments.save');
Route::get('/grid-appointments', [DNAppointmentController::class, 'gridAppointments'])->name('appointments.grid');
Route::get('/list-appointments', [DNAppointmentController::class, 'listAppointments'])->name('appointments.list');
Route::get('/appointment/{id}', [DNAppointmentController::class, 'getAppointment'])->name('appointments.get');
Route::post('/checkin-appointment/{id}', [DNQueueController::class, 'saveQueue'])->name('queues.save');
Route::delete('/void-appointment/{id}', [DNAppointmentController::class, 'voidAppointment'])->name('appointments.void');
Route::put('/undovoid-appointment/{id}', [DNAppointmentController::class, 'undoVoidAppointment'])->name('appointments.undo-void');
Route::put('/undocheckin-appointment/{id}', [DNAppointmentController::class, 'undoCheckinAppointment'])->name('appointments.undo-checkin');
Route::put('/undoconsultclose-appointment/{id}', [DNAppointmentController::class, 'undoCloseConsultAppointment'])->name('appointments.undo-case-close');
Route::put('/call-appointment/{id}', [DNAppointmentController::class, 'callAppointment'])->name('appointments.call');
Route::put('/inchair-appointment/{id}', [DNAppointmentController::class, 'inchairAppointment'])->name('appointments.inchair');
Route::put('/aoc-appointment/{id}', [DNAppointmentController::class, 'absentOnCallAppointment'])->name('appointments.absent-on-call');

// Vital Sign Routes
Route::post('/save-vitalsign/{id}', [DNVitalSignController::class, 'saveVitalSign'])->name('vitalsigns.save');
Route::get('/vitalsign/{id}', [DNVitalSignController::class, 'getVitalSign'])->name('vitalsigns.get');
Route::put('/verify-vitalsign/{id}', [DNVitalSignController::class, 'verifyVitalSign'])->name('vitalsigns.verify');
Route::put('/back-to-draft-vitalsign/{id}/{reason}', [DNVitalSignController::class, 'backToDraftVitalSign'])->name('vitalsigns.back-to-draft');
Route::put('/submit-vitalsign/{id}', [DNVitalSignController::class, 'submitVitalSign'])->name('vitalsigns.submit');
Route::put('/back-to-verified-vitalsign/{id}/{reason}', [DNVitalSignController::class, 'backToVerifiedVitalSign'])->name('vitalsigns.back-to-verified');
Route::delete('/void-vitalsign/{id}', [DNVitalSignController::class, 'voidVitalSign'])->name('vitalsigns.void');
Route::put('/undovoid-vitalsign/{id}', [DNVitalSignController::class, 'undoVoidVitalSign'])->name('vitalsigns.undo-void');

// Appointment Workflow Continuation
Route::post('/assign-physician-appointment/{id}', [DNAppointmentController::class, 'assignPhysicianAppointment'])->name('appointments.assign-physician');
Route::post('/caseCloseAppointment/{id}', [DNAppointmentController::class, 'caseCloseAppointment'])->name('appointments.close-case');
Route::post('/reschedule-appointment/{id}', [DNAppointmentController::class, 'rescheduleAppointment'])->name('appointments.reschedule');
Route::get('/patient/queue/{id}', [DNAppointmentController::class, 'patientQueue'])->name('patients.queue');
Route::put('/auto-expire-appointments', [DNAppointmentController::class, 'autoExpireAppointments'])->name('appointments.auto-expire');
Route::put('/undoexpired-appointment/{id}', [DNAppointmentController::class, 'undoExpiredAppointment'])->name('appointments.undo-expired');
Route::post('/sendtreatmentAppointment/{id}', [DNAppointmentController::class, 'sendtreatmentAppointment'])->name('appointments.send-treatment');
Route::put('/initiate-treatment/{id}', [DNAppointmentController::class, 'initiateTreatment'])->name('appointments.initiate-treatment');
Route::put('/checkout-treatment/{id}', [DNAppointmentController::class, 'checkoutTreatment'])->name('appointments.checkout-treatment');
Route::post('/assign-physician-appointment-next/{id}', [DNAppointmentController::class, 'assignPhysicianAppointmentNext'])->name('appointments.assign-physician-next');
Route::get('/back-triage/{id}', [DNAppointmentController::class, 'BackToTriage'])->name('appointments.back-triage');
Route::get('/daily-served-appointments/{emp_id}/{date}', [DNAppointmentController::class, 'dailyServedAppointments'])->name('appointments.daily-served');
    Route::get('/getreatements/{appointmentId}', [TreatmentController::class, 'getTreatments']);
    Route::get('/getagreedtreatemnt/{appointmentId}', [TreatmentController::class, 'getAgreedTreatments']);


    // ---
    Route::get('/medical-questions', [DNMedicalQuestionController::class, 'index'])->name('patient-med-quests');
    // Medical questions
    Route::get('/medical-question-settings', [DNMedicalQuestionController::class, 'spa_settings']);
    // For single question operations
    Route::post('/med-questions', [DNMedicalQuestionController::class, 'store_questions']);
    Route::put('/med-questions/{id}', [DNMedicalQuestionController::class, 'update_question']);
    // ->where('id', '[0-9]+');
    // /spa_concent/
    Route::get('/med-questionaire/{id}/{service}', [DNMedicalQuestionController::class, 'spa_concent_index']);
    // /spa_concent_pusher/
    Route::get('/med-questionaire_pusher', [DNMedicalQuestionController::class, 'spa_concent_pusher_index']);
    // /send-consent
    Route::post('/send-med-questionaire', [DNMedicalQuestionController::class, 'sendConsent']);
    // /check-consent
    Route::get('/check-med-questionaire/{dev_id}', [DNMedicalQuestionController::class, 'checkConsent']);
    // /trigger-consent
    Route::post('/trigger-med-questionaire', [DNMedicalQuestionController::class, 'triggerConsent']);
    // /parent-action
    Route::get('/med-questionaire-parent-action', [DNMedicalQuestionController::class, 'parent_action']);

    // For multiple question operations
    Route::put('/med-questionaire_update', [DNMedicalQuestionController::class, 'concent_update']);
    Route::get('/med-questionaire_show_single/{id}', [DNMedicalQuestionController::class, 'concent_show_single']);
    Route::get('/med-questionaire_show_multipe/{id}', [DNMedicalQuestionController::class, 'concent_show_multipe']);

    Route::get('/med-questionaire_question_option_edit_data/{id}', [DNMedicalQuestionController::class, 'concent_question_option_edit_data']);
    Route::post('/med-questionaire_question_option_update/{id}', [DNMedicalQuestionController::class, 'concent_question_option_update']);
    Route::get('/med-questionaire_show', [DNMedicalQuestionController::class, 'concent_show']);
    Route::get('/get_med-questionaire_choise/{id}', [DNMedicalQuestionController::class, 'get_concent_choise']);
    Route::post('/med-questionaire/{id}/status', [DNMedicalQuestionController::class, 'changeStatus']);
    Route::get('/get_med-questionaire_list_spa', [DNMedicalQuestionController::class, 'get_concent_list_spa']);
    Route::post('/patient_med-questionaire_store', [DNMedicalQuestionController::class, 'consent_store'])->name('patient-med-quest.store');
    Route::get('/patient_med-questionaire/{id}', [DNMedicalQuestionController::class, 'client_concent']);
    Route::get('/patient_med-questionaire_form_info/{id}/{mode}/{type}', [DNMedicalQuestionController::class, 'client_concent_form_info']);
    Route::post('/med-questionaire_register_device', [DNMedicalQuestionController::class, 'register_device']);
    Route::get('/med-questionaire_question_option_info/{id}', [DNMedicalQuestionController::class, 'concent_question_option_info']);

    Route::get('/med-questionaire_services_list_spa', 'service_controller@services_list_spa');
    Route::get('/med-questionaire_category_list_spa', 'service_controller@catagory_list_spa');
    Route::get('/med-questionaire-data/{category?}/{service?}', [DNMedicalQuestionController::class, 'getConsentData']);
    Route::put('/verify-medical-questionaire/{id}', [DNMedicalQuestionController::class, 'verifyPatientMedicalQuestionaire'])->name('medical-questionaires.verify');
    Route::put('/back-to-draft-medical-questionaire/{id}/{reason}', [DNMedicalQuestionController::class, 'backToDraftPatientMedicalQuestionaire'])->name('medical-questionaires.back-to-draft');
    Route::put('/submit-medical-questionaire/{id}', [DNMedicalQuestionController::class, 'submitPatientMedicalQuestionaire'])->name('medical-questionaires.submit');
    Route::put('/back-to-verified-medical-questionaire/{id}/{reason}', [DNMedicalQuestionController::class, 'backToVerifiedPatientMedicalQuestionaire'])->name('medical-questionaires.back-to-verified');
    Route::delete('/void-medical-questionaire/{id}', [DNMedicalQuestionController::class, 'voidPatientMedicalQuestionaire'])->name('medical-questionaires.void');
    Route::put('/undovoid-medical-questionaire/{id}', [DNMedicalQuestionController::class, 'undoVoidPatientMedicalQuestionaire'])->name('medical-questionaires.undo-void');
    // -----

// start of pr route
    Route::get('pr','PurchaseRequestController@index');
    Route::get('ajj','AfmembersController@index');
    Route::get('showqrcode','AfmembersController@showqrcode');
    Route::get('aaqrcode','AfmembersController@aaqrcode');
    Route::get('ademaqrcode','AfmembersController@ademaqrcode');
// end of pr route
//sales hold Route start
Route::get('/sales','salesController@index');
Route::get('/showcustomer/{id}','salesController@showcustomer');
Route::post('/testd','salesController@testdata');
Route::get('/showItemInfo/{nm}/{storeid}','salesController@showItemInfoCon');
Route::get('/getsalesitemdetails/{nm}/{storeid}/{headerid}','salesController@getsalesitemdetails');
Route::delete('/saleUOMS/{id}','salesController@getAllUoms');
Route::delete('/getsaleUOMAmount/{id}/{nid}','salesController@getConversionAmount');
Route::post('/savehold','salesController@holdStore');
Route::get('/saleholdlist','salesController@salesholdlist');
Route::get('/showhold/{id}','salesController@show');
Route::get('/getcountable','salesController@getCountHold');
Route::get('/salechildholdlist/{id}','salesController@salesholdchildlist');
Route::get('/showholdItem/{id}','salesController@showholdItem');
Route::post('/saveholditem','salesController@saveholditem');
Route::delete('/saleholditemdelete/{id}','salesController@saleholditemdelete');
Route::delete('/saleholddelete/{id}','salesController@saleholddelete');
Route::post('/saveholdcopy','salesController@saveholdcopy');
Route::get('/saleinfodholdlist/{id}','salesController@saleinfodholdlist');
Route::get('/showVat/{id}','salesController@showVat');
Route::post('/updateVatNumber','salesController@updateVatNumber');
Route::post('/updateWitholdNumber','salesController@updateWitholdNumber');
// end sale hold route

//sale route statrt
Route::get('/userandstore','salesController@userandstore');
Route::get('salelist/{fy}','salesController@salelist');
Route::delete('/savesale','salesController@store');
Route::get('showSale/{id}','salesController@showSale');
Route::get('showSaleinfo/{id}','salesController@showSaleinfo');
Route::get('/salechildsalelist/{id}','salesController@salechildsalelist');
Route::get('/showsaleItem/{id}','salesController@showSaleItem');
Route::post('/savesaleitem','salesController@savesaleitem');
Route::delete('/saleitemdelete/{id}','salesController@saleitemdelete');
Route::get('/saleinfoslateitemlist/{id}','salesController@saleinfoslateitemlist');
Route::delete('/checkedsale/{id}','salesController@checkStatus');
Route::delete('/refundsale/{id}','salesController@refundsale');
Route::get('/changedefaultprice/{id}','salesController@changedefaultprice');
Route::get('/holdchangedefaultprice/{id}','salesController@holdchangedefaultprice');
Route::get('/getproformacustomer/{id}','salesController@getproformacustomer');
Route::get('/saleproformalist/{id}','salesController@saleproformalist');
Route::post('/proformasavesale','salesController@proformasavesale');
Route::get('/getwinnnerproforma','salesController@getwinnnerproforma');
Route::get('/getusermrcwithstore/{id}','salesController@getusermrcwithstore');
Route::post('/serialnumbersave','salesController@serialnumbersave');
Route::post('/salewithoutitems','salesController@salewithoutitems');
Route::post('/salewithitems','salesController@salewithitems');
Route::get('/getfsnumber/{store}/{mrc}/{paymentype}/{id}','salesController@getfsnumber');
Route::get('/getmanualnumber/{store}/{paymentype}/{id}','salesController@getmanualnumber');
Route::get('/cancelsaleconfirm/{id}','salesController@cancelsaleconfirm');
Route::get('/checkaftercancel/{store}/{mrc}','salesController@checkaftercancel');
Route::get('/checkaftercancelmanual/{store}','salesController@checkaftercancelmanual');
Route::get('canceconfirbeforecheck/{id}/{store}/{mrc}','salesController@canceconfirbeforecheck');
Route::get('canceconfirbeforecheckmanual/{id}/{store}','salesController@canceconfirbeforecheckmanual');
Route::get('testitem','salesController@testitem');
Route::get('showsaleswithold/{id}','salesController@showsaleswithold');
Route::get('settlereceipt/{checkid}/{notchecked}/{saleid}','salesController@settlereceipt');
Route::post('/salesetle/{id}','salesController@salesetle');
Route::get('settleremove/{checkid}/{notchecked}/{saleid}','salesController@settleremove');
Route::get('/canceltestconfirm/{id}','salesController@canceltestconfirm');
Route::get('/deletetestsales/{id}','salesController@deletetestsales');
Route::get('/undodeletetestsales/{id}','salesController@undodeletetestsales');
Route::get('/undocancelsales/{id}','salesController@undocancelsales');
Route::get('/showsalecancelled/{id}','salesController@showsalecancelled');
Route::get('/deletependingsales/{id}','salesController@deletependingsales');
Route::get('/deletependingsalescancel/{id}','salesController@deletependingsalescancel');
Route::get('/undodeletependingsales/{id}','salesController@undodeletependingsales');
Route::get('/deletetestholdsales/{id}','salesController@deletetestholdsales');
Route::get('salescount/{fiscalyear}','salesController@salescount');
Route::get('waitedpendingsales/{fiscalyear}','salesController@waitedpendingsales');
Route::get('salespermit/{checkid}','salesController@salespermit');
Route::get('reviewsalespermit/{checkid}','salesController@reviewsalespermit');
Route::get('editsales/{id}','salesController@editsales');
Route::get('checksync','salesController@checksync');

// end of sale route list
// start of pr route
    Route::get('pr','PurchaseRequestController@index');
    Route::get('ajj','AfmembersController@index');
    Route::get('memberlist','AfmembersController@memberlist');
    Route::get('showqrcode','AfmembersController@showqrcode');
    Route::get('showid','AfmembersController@showid');
    Route::get('purchaslist/{fy}','PurchaseRequestController@purchaslist');
    Route::get('checkreview/{fy}','PurchaseRequestController@checkreview');
    Route::get('reviewlist/{fy}','PurchaseRequestController@reviewlist');
    Route::get('prinfo/{id}','PurchaseRequestController@prinfo');
    Route::post('prsave','PurchaseRequestController@store');
    Route::get('purchaseinfoitemlist/{id}','PurchaseRequestController@purchaseinfoitemlist');
    Route::get('purchaseinfocomoditylist/{id}','PurchaseRequestController@purchaseinfocomoditylist');
    Route::get('predit/{id}','PurchaseRequestController@predit');
    Route::post('purchasevoid','PurchaseRequestController@purchasevoid');
    Route::get('purchaseaction/{id}/{status}','PurchaseRequestController@purchaseaction');
    Route::get('prpermit/{checkid}','PurchaseRequestController@prpermit');
    Route::get('undoprpermit/{checkid}','PurchaseRequestController@undoprpermit');
    Route::get('/prattachemnt/{id}','PurchaseRequestController@prattachemnt');
//end of pr route
// start of rfq route
    Route::get('rfq','RfqController@index');
    Route::get('rfqslist/{fyear}','RfqController@rfqslist');
    Route::post('rfqsave','RfqController@store');
    Route::get('rfqinfo/{id}','RfqController@rfqinfo');
    Route::get('showsupplier/{id}','RfqController@showsupplier');
    Route::post('rfqvoid','RfqController@rfqvoid');
    Route::get('rfqaction/{id}/{status}','RfqController@rfqaction');
    Route::get('rfqedit/{id}','RfqController@rfqedit');
    Route::get('/rfqattachemnt/{id}/{customercode}','RfqController@rfqattachemnt');
    Route::get('getstores/{id}','RfqController@getstores');
    Route::post('savesubmissionsupplier','RfqController@savesubmissionsupplier');
    Route::get('editcustomerfq/{id}','RfqController@editcustomerfq');
    Route::get('removesupplier/{id}','RfqController@removesupplier');
    Route::get('checkevalationisrtart/{id}/{supplierid}','RfqController@checkevalationisrtart');
    Route::get('checksubmissionstartornot/{id}','RfqController@checksubmissionstartornot');
//end of rfq route
// start of purchase evualation route
    Route::get('pe','PurchasevaulationController@index');
    Route::get('pevualationlist/{type}/{fy}','PurchasevaulationController@pevualationlist');
    Route::post('pesave','PurchasevaulationController@store');
    Route::post('peupdate','PurchasevaulationController@update');
    Route::get('getrfq/{type}','PurchasevaulationController@getrfq');
    Route::get('getprequestdata/{id}','PurchasevaulationController@getprequestdata');
    Route::get('peinfo/{id}','PurchasevaulationController@peinfo');
    Route::get('showsupplierforpe/{id}','PurchasevaulationController@showsupplierforpe');
    Route::get('peinfocomoditylist/{id}','PurchasevaulationController@peinfocomoditylist');
    Route::get('peinfoitemlist/{id}','PurchasevaulationController@peinfoitemlist');
    Route::get('pedit/{id}','PurchasevaulationController@edit');
    Route::get('specificsupplieredit/{id}/{supplierid}','PurchasevaulationController@specificsupplieredit');
    Route::post('supliersave','PurchasevaulationController@supliersave');
    Route::get('pevualationseaction/{id}/{status}','PurchasevaulationController@pevualationseaction');
    Route::post('purchasevaliotionvoid','PurchasevaulationController@purchasevaliotionvoid');
    Route::get('requesteditems/{id}/{reference}/{type}','PurchasevaulationController@requesteditems');
    Route::get('getallsuppliers','PurchasevaulationController@getallsuppliers');
    Route::get('getallproducts/{type}','PurchasevaulationController@getallproducts');
    Route::get('peinitationedit/{id}','PurchasevaulationController@peinitationedit');
    Route::get('getinitiationdata/{id}/{type}','PurchasevaulationController@getinitiationdata');
    Route::get('evualatedit/{id}','PurchasevaulationController@evualatedit');
    Route::post('technicalevsave','PurchasevaulationController@technicalevsave');
    Route::get('addrequesteditems/{rfq}/{reference}/{type}','PurchasevaulationController@addrequesteditems');
    Route::get('tecevualatedit/{id}','PurchasevaulationController@tecevualatedit');
    Route::post('financialsave','PurchasevaulationController@financialsave');
    Route::get('getpebysupplier/{headerid}/{id}','PurchasevaulationController@getpebysupplier');
    Route::get('peattachemnt/{headerid}/{id}','PurchasevaulationController@peattachemnt');
    Route::get('getinitationcommodity/{headerid}','PurchasevaulationController@getinitationcommodity');
//end of purchase evualation route
//srart porder route
    Route::get('purchaseorder','PurchaseOrderController@index');
    Route::get('purchaseordelist','PurchaseOrderController@purchaseordelist');
    Route::get('getpassedpev/{pe}','PurchaseOrderController@getpassedpev');
    Route::get('getpordersupplier/{pe}/{supplierid}','PurchaseOrderController@getpordersupplier');
    Route::get('getpordersupplierdatas/{pe}','PurchaseOrderController@getpordersupplierdatas');
    Route::get('poinfo/{pe}','PurchaseOrderController@poinfo');
    Route::get('showsupplierpo/{id}','PurchaseOrderController@showsupplierpo');
    Route::get('getwineditems/{header}/{id}','PurchaseOrderController@getwineditems');
    Route::get('infogetwineditems/{headerid}/{id}','PurchaseOrderController@infogetwineditems');
    Route::post('posuppliersave','PurchaseOrderController@posuppliersave');
    Route::post('posavedraftdata','PurchaseOrderController@posavedraftdata');
    Route::get('poedit/{id}','PurchaseOrderController@poedit');
    Route::get('suppliercommodity/{headerid}/{id}','PurchaseOrderController@suppliercommodity');
    Route::get('supplieraction/{headerid}/{id}/{status}','PurchaseOrderController@supplieraction');
    Route::get('podirectaction/{id}/{status}','PurchaseOrderController@podirectaction');
    Route::get('listallpologs/{id}','PurchaseOrderController@listallpologs');
    Route::get('addorderdata/{headerid}/{supplierid}','PurchaseOrderController@addorderdata');
    Route::get('directcommoditylist/{id}','PurchaseOrderController@directcommoditylist');
    Route::get('directgoodlist/{id}','PurchaseOrderController@directgoodlist');
    Route::get('directpoattachemnt/{id}','PurchaseOrderController@directpoattachemnt');
    Route::post('povoid','PurchaseOrderController@povoid');
    Route::get('checkfordupplication/{headerid}/{itemid}/{supplierid}','PurchaseOrderController@checkfordupplication');
    Route::post('supplierpovoid','PurchaseOrderController@supplierpovoid');
    Route::get('suppliierdirectpoattachemnt/{headerid}/{supplierid}','PurchaseOrderController@suppliierdirectpoattachemnt');
    Route::get('pocheckreview','PurchaseOrderController@pocheckreview');
    Route::get('poreviewlist','PurchaseOrderController@poreviewlist');
    Route::get('poreviewlisting','PurchaseOrderController@poreviewlisting');
    Route::get('poundoprpermit/{checkid}','PurchaseOrderController@poundoprpermit');
    Route::get('poprpermit/{checkid}','PurchaseOrderController@poprpermit');
    Route::get('purchaseordereport','PurchaseOrderController@purchaseordereport');
    Route::get('purchaseorderfiltersupplier/{from}/{to}','PurchaseOrderController@purchaseorderfiltersupplier');
    Route::post('purchaseordergetporeference','PurchaseOrderController@purchaseordergetporeference');
    Route::post('purchaseordergetcommodtyperpo','PurchaseOrderController@purchaseordergetcommodtyperpo');
    Route::post('purchaseordereportdispaly','PurchaseOrderController@purchaseordereportdispaly');
    Route::get('goodsuom/{item}','PurchaseOrderController@goodsuom');
    Route::get('getgoodstorebalance/{item}/{store}','PurchaseOrderController@getgoodstorebalance');
    Route::get('/purchase-order/get-items-ajax', [PurchaseOrderController::class, 'getItemsAjax'])->name('po.items.ajax');
// end porder route

//srart porder route
    Route::get('pc','PurchaseContractController@index');
    Route::get('contractlist','PurchaseContractController@contractlist');
    Route::post('pcsave','PurchaseContractController@store');
    Route::get('pcinfo/{id}','PurchaseContractController@pcinfo');
    Route::post('pcsavesupplier','PurchaseContractController@pcsavesupplier');
    Route::get('infogetsupllers/{headerid}/{id}','PurchaseContractController@infogetsupllers');
    Route::get('suppliercontractcommodity/{headerid}','PurchaseContractController@suppliercontractcommodity');
    Route::get('getsuplleritems/{headerid}','PurchaseContractController@getsuplleritems');
    Route::get('pcsupplieraction/{headerid}/{status}','PurchaseContractController@pcsupplieraction');
    Route::post('pcvoid','PurchaseContractController@pcvoid');
    Route::post('ajax-upload', [PurchaseContractController::class, 'uploadPDFViaAjax'])->name('ajax.upload.pdf');
    Route::get('downloadcontract/{headerid}','PurchaseContractController@downloadcontract');
// end porder route
//start payment request
    Route::get('paymentrequest','PaymentrequestController@index');
    Route::get('paymentrequestlist','PaymentrequestController@paymentrequestlist');
    Route::get('papoinfo/{id}/{suplier}','PaymentrequestController@papoinfo');
    Route::post('paymentrequestsavedata','PaymentrequestController@store');
    Route::get('payrinfo/{id}','PaymentrequestController@payrinfo');
    Route::get('payrequestcommoditylist/{id}','PaymentrequestController@payrequestcommoditylist');
    Route::get('payrequestpocommoditylist/{id}','PaymentrequestController@payrequestpocommoditylist');
    Route::get('payrdirectcommoditylist/{id}/{stat}','PaymentrequestController@payrdirectcommoditylist');
    Route::get('paymentrequestaction/{id}/{stat}','PaymentrequestController@paymentrequestaction');
    Route::get('getreference/{id}/{productype}','PaymentrequestController@getreference');
    Route::get('downloadpaymentrequest/{headerid}','PaymentrequestController@downloadpaymentrequest');
    Route::post('payrvoid','PaymentrequestController@payrvoid');
    Route::get('editepaymentrequest/{headerid}','PaymentrequestController@editepaymentrequest');
    Route::get('checkdirectexist/{suplier}','PaymentrequestController@checkdirectexist');
    Route::get('historypaymentrequestlist/{po}/{suplier}','PaymentrequestController@historypaymentrequestlist');
    Route::get('paymentrequestattachemnt/{id}','PaymentrequestController@paymentrequestattachemnt');
    Route::get('getotalpodetiails/{id}','PaymentrequestController@getotalpodetiails');
    Route::get('getpaymentreference/{id}/{reference}/{paymentreference}','PaymentrequestController@getpaymentreference');
    Route::post('/calcRemAmount','PaymentrequestController@calcRemAmount');
    Route::get('paymentrequestreport','PaymentrequestController@paymentrequestreport');
    Route::post('pofilter','PaymentrequestController@pofilter');
    Route::post('paymentrequestreportdispaly','PaymentrequestController@paymentrequestreportdispaly');
    Route::post('pofilteringstatus','PaymentrequestController@pofilteringstatus');
    Route::get('filtersupplier/{from}/{to}','PaymentrequestController@filtersupplier');
    Route::post('getcommodtyperpo','PaymentrequestController@getcommodtyperpo');
    Route::post('getporeference','PaymentrequestController@getporeference');
    Route::get('getgoodpurchaseorder/{poid}','PaymentrequestController@getgoodpurchaseorder');
    Route::get('getpaymentrequestgoods/{poid}','PaymentrequestController@getpaymentrequestgoods');
    Route::get('directwithitemsgood/{id}','PaymentrequestController@directwithitemsgood');
// end of payment request

//srart payment invoice
    Route::get('purchaseinvoice','PaymentInvoiceController@index');
    Route::get('pipoinfo/{id}/{type}','PaymentInvoiceController@pipoinfo');
    Route::get('getcustomermrc/{id}','PaymentInvoiceController@getcustomermrc');
    Route::post('purchaseinvoicesavedata','PaymentInvoiceController@store');
    Route::get('paymentinvloicelist/{fy}','PaymentInvoiceController@paymentinvloicelist');
    Route::get('purinvoinfo/{id}','PaymentInvoiceController@purinvoinfo');
    Route::get('purcachaseinvloicecommoditylist/{id}','PaymentInvoiceController@purcachaseinvloicecommoditylist');
    Route::get('editepurchaseeinvloice/{headerid}','PaymentInvoiceController@editepurchaseeinvloice');
    Route::get('pigetotalpodetiails/{id}','PaymentInvoiceController@pigetotalpodetiails');
    Route::get('pihistorypaymentrequestlist/{po}','PaymentInvoiceController@pihistorypaymentrequestlist');
    Route::get('pipaymentrequestaction/{id}/{stat}','PaymentInvoiceController@pipaymentrequestaction');
    Route::post('pipayrvoid','PaymentInvoiceController@pipayrvoid');
    Route::get('getrecivaledata/{headerid}','PaymentInvoiceController@getrecivaledata');
    Route::get('downloadpaymentinvoice/{headerid}','PaymentInvoiceController@downloadpaymentinvoice');
    Route::get('paymentinvoiceprint/{headerid}','PaymentInvoiceController@paymentinvoiceprint');
    Route::get('purchaseinvoicereport','PaymentInvoiceController@purchaseinvoicereport');
    Route::get('invoicefiltersupplier/{from}/{to}','PaymentInvoiceController@invoicefiltersupplier');
    Route::post('invloicepofilteringstatus','PaymentInvoiceController@invloicepofilteringstatus');
    Route::post('invoicegetcommodtyperpo','PaymentInvoiceController@invoicegetcommodtyperpo');
    Route::post('invoicereportdispaly','PaymentInvoiceController@invoicereportdispaly');
    Route::post('getinvoicereference','PaymentInvoiceController@getinvoicereference');
//end of payment invoice
//start sales order route
    Route::get('salesorder','SalesOrderController@index');
    Route::get('purchaslist','purchaseRecieveController@purchaslist');
    Route::get('salesorderlist','SalesOrderController@salesorderlist');
    Route::post('saveordersavedata','SalesOrderController@store');
    Route::get('infosalesorderlist/{recordid}','SalesOrderController@infosalesorderlist');
    Route::get('salesorderdetails/{recordid}','SalesOrderController@salesorderdetails');
    Route::get('salesorderaction/{id}/{status}','SalesOrderController@salesorderaction');
    Route::get('salesorderedit/{recordid}','SalesOrderController@salesorderedit');
    Route::post('sovoid','SalesOrderController@sovoid');
    Route::post('salesorderextends','SalesOrderController@salesorderextends');
    Route::get('salesgetgoodstorebalance/{item}/{store}','SalesOrderController@salesgetgoodstorebalance');
    Route::get('downloadsalesorderattachment/{headerid}','SalesOrderController@downloadsalesorderattachment');
    Route::get('salesgoodsuom/{item}/{store}','SalesOrderController@salesgoodsuom');
    Route::get('manageasset','SalesOrderController@manageasset');
// end sales order route

    //start sales order route
        Route::get('creditnote','CreditnoteController@index');
        Route::get('creditnotelist','CreditnoteController@creditnotelist');
        Route::post('creditnotesavedata','CreditnoteController@store');
        Route::get('infocreditnotelist/{recordid}/{source}','CreditnoteController@infocreditnotelist');
        Route::get('creditnotedetails/{recordid}/{source}','CreditnoteController@creditnotedetails');
        Route::get('creditnotederaction/{id}/{status}','CreditnoteController@creditnotederaction');
        Route::get('creditnoteedit/{recordid}','CreditnoteController@creditnoteedit');
        Route::post('creditnotevoid','CreditnoteController@creditnotevoid');
        Route::get('downloadcreditnoteattachment/{headerid}','CreditnoteController@downloadcreditnoteattachment');
        Route::get('creditorslist','CreditnoteController@creditorslist');
        Route::get('creditornotesalesgetgoodstorebalance/{item}/{store}','CreditnoteController@creditornotesalesgetgoodstorebalance');
        Route::get('getitemdetails/{item}','CreditnoteController@getitemdetails');
        Route::post('getstorebalancedynamic','CreditnoteController@getstorebalancedynamic');
        Route::get('creditnotesalesgoodsuom/{item}/{store}','CreditnoteController@creditnotesalesgoodsuom');
        Route::get('creditnoteattachment/{id}','CreditnoteController@creditnoteattachment');

//end of credit note


// proforma route start
Route::get('proforma','ProformaController@index');
Route::post('proformasave','ProformaController@store');
Route::get('proformalist/{fiscalyear}','ProformaController@proformalist');
Route::get('proformaedit/{id}','ProformaController@edit');
Route::get('proformachildlist/{id}','ProformaController@proformachildlist');
Route::post('proformasaveitem','ProformaController@proformasaveitem');
Route::delete('/proformadelete/{id}','ProformaController@destroy');
Route::delete('/wrapupcustomerdelete/{id}','ProformaController@wrapupcustomerdelete');
Route::get('showproformaitem/{id}','ProformaController@show');
Route::get('showwarapupcustomer/{id}','ProformaController@showwarapupcustomer');
Route::post('proformavoid','ProformaController@proformavoid');
Route::get('proformaunvoid/{id}','ProformaController@proformaunvoid');
Route::get('getproformastatus/{id}','ProformaController@getproformastatus');
Route::get('proformadetails/{id}','ProformaController@proformadetails');
Route::get('getwrapupcustomer/{id}','ProformaController@getwrapupcustomer');
Route::post('customerproforma','ProformaController@customerproforma')->name('customerproforma');
Route::get('proformaprint/{id}','ProformaController@proformaprint');
Route::get('proformadownload/{id}','ProformaController@proformadownload');
Route::get('customerproformadownload/{id}/{cid}','ProformaController@customerproformadownload');
Route::post('sendproforma','ProformaController@sendproforma');
Route::post('sendproformacustomer','ProformaController@sendproformacustomer');
Route::get('proformawrapuplist/{id}','ProformaController@proformawrapuplist');
Route::post('wrapupcustomersave','ProformaController@wrapupcustomersave');
Route::get('/winnnerstatus','ProformaController@winnnerstatus');
Route::get('/failstatus','ProformaController@failstatus');
Route::get('getproformainfo/{id}','ProformaController@getproformainfo');
Route::get('proformainfolist/{id}','ProformaController@proformainfolist');
Route::get('getmemoinfo/{id}/{itcode}','ProformaController@getItemMemo');
Route::get('proformahistory/{id}','ProformaController@proformahistory');
Route::post('proformaextends','ProformaController@proformaextends');
Route::get('proformahistorylist/{id}','ProformaController@proformahistorylist');
Route::get('showcustomerproforma/{id}','ProformaController@showcustomerproforma');
Route::get('proformahistorylistforadd/{id}','ProformaController@proformahistorylistforadd');
Route::get('customertreetables/{id}','ProformaController@customertreetables');
Route::get('undoproforma','ProformaController@undoproforma');
// end of proforma route

//-----------Start item route------------
Route::get('/items','ItemController@index');
Route::get('/pricehangelog','ItemController@pricehangelog');
Route::post('/getpricelog/{from}/{to}/{group}/{type}','ItemController@getpricelog');
Route::post('batchupdate','ItemController@batchupdate');
Route::post('getbatchitem','ItemController@getbatchitem');
Route::post('getbatchitemlog','ItemController@getbatchitemlog');
Route::delete('batchupdatepreview/{item}','ItemController@batchupdatepreview');
//Route::delete('/itemdata','ItemController@showItemData');
Route::delete('/itemdata/{type}', [ItemController::class, 'showItemData'])->name('itemdata');
Route::post('/saveitems','ItemController@store');
Route::get('/itemedit/{id}','ItemController@edit');
Route::post('/itemUpdate','ItemController@updateItem');
Route::delete('/itemdelete/{id}','ItemController@delete');
Route::get('/getimages/{id}','ItemController@getimage');
Route::get('/getbarcodes/{id}','ItemController@getbarcode');
Route::get('/getgeneratebarcode','ItemController@getgeneratebarcode');
Route::get('/getsknumber','ItemController@getsknumber');
Route::get('/showitem/{id}','ItemController@show');
Route::get('/printbarcodes/{id}','ItemController@printbarcodes');
Route::get('/printbar','ItemController@printbar');
Route::post('/printbarcodes/{id}','ItemController@printbarcodes');
Route::get('/printbar','ItemController@printbar');
Route::get('/geteset','ItemController@geteset');
Route::get('/getitemcodes','ItemController@getitemcodes');
Route::get('/getoldsknumber/{sku}','ItemController@getoldsknumber');
Route::post('dropzone/upload', 'ItemController@upload')->name('dropzone.upload');
Route::get('dropzone/fetch/{id}', 'ItemController@fetch')->name('dropzone.fetch');
Route::get('dropzone/delete', 'ItemController@destroy')->name('dropzone.delete');
Route::get('checkitemimage/{id}','ItemController@fetch');

Route::post('/showSupplierData/{id}','ItemController@showSupplierData');
Route::post('/showCompatibleData/{id}','ItemController@showCompatibleData');
Route::post('/fetchItemDoc','ItemController@fetchItemDoc');
Route::post('/uploadItemDocument','ItemController@uploadItemDocument');
Route::post('/showItemDocumentData/{recid}','ItemController@showItemDocumentData');
//-----------End item route------------


//Customer Route Start
Route::get('/customer','CustomerController@index');
Route::delete('/getcustomer','CustomerController@showCustomerData');
Route::post('savecustomer','CustomerController@store');
Route::get('/custometedit/{id}','CustomerController@edit');
Route::post('/customerUpdate','CustomerController@updateCutomer');
Route::delete('/deleteCustomer/{id}', 'CustomerController@delete');
Route::get('/showCustomerInfo/{id}','CustomerController@showCustomerInfoData');
Route::get('/showCustomerDetail/{id}','CustomerController@showCusDetailData');
Route::get('/showBlInfo/{id}','CustomerController@showBlInfoData');
Route::get('/showBlDetail/{name}','CustomerController@showBlDetailData');
Route::get('/getAllCustomers','CustomerController@getAllCustomerCon');
Route::get('/getCustomerCode','CustomerController@getCustomerCodeCon');
Route::get('checksyncustomer','CustomerController@checksyncustomer');
Route::get('showcreditlog/{id}','CustomerController@showcreditlog');
Route::get('checkdataexist/{id}','CustomerController@checkdataexist');

Route::post('/fetchTradeName','CustomerController@fetchTradeName');
Route::post('/fetchTradeNameVAT','CustomerController@fetchTradeNameVAT');
Route::post('/fetchMRCNumber','CustomerController@fetchMRCNumber');
Route::post('/fetchCustomerDoc','CustomerController@fetchCustomerDoc');
Route::post('/uploadCustomerDocument','CustomerController@uploadCustomerDocument');
Route::post('/showCustomerDocumentData/{recid}','CustomerController@showCustomerDocumentData');
//Customer Route End

//MRC route starts
Route::post('/savemrc','CustomerController@storeMRC');
Route::get('/showmrc/{id}','CustomerController@showMrcData');
Route::get('/mrcupdate/{id}','CustomerController@updateMRC');
Route::delete('/mrcdelete/{id}', 'CustomerController@deleteMRC');
//MRC route ends

//Blacklist route starts
Route::get('/showBlCustomerInfo/{nm}','CustomerController@showCustomerOnBl');
Route::get('/blacklistedit/{id}','CustomerController@editBlacklist');
Route::post('/saveblacklist','CustomerController@storeBlacklist');
Route::post('/updateblacklist','CustomerController@updateBlacklist');
Route::delete('/blacklistdelete/{id}', 'CustomerController@deleteBlackList');
Route::delete('/blacklistview','CustomerController@showBlacklistData');
//Blacklist route ends


//Account route
Route::get('/account','UserController@index');
Route::post('/saverole','RoleController@store');
Route::post('/saveaccount','UserController@store');


//end of account Route

//-------------------------Category Routes Start-------------------------
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/category','CategoryController@index');
Route::delete('/categorydata','CategoryController@showCategoryData');
Route::post('savecategory','CategoryController@store');
Route::get('/catedit/{id}','CategoryController@edit');
Route::delete('/delete/{id}', 'CategoryController@delete');
Route::PUT('/catupdate/{id}','CategoryController@update');
Route::get('/category/{id}','CategoryController@getbyid');
Route::post('/catupdate','CategoryController@update');
Route::Resource('cat','CategoryController');
Route::get('/catinfos/{id}','CategoryController@catinfos');
Route::post('/fetchParentCategory','CategoryController@fetchParentCategory');
//-------------------------Category Routes Ends-------------------------

//UOM Routes Start
Route::get('/uom','UomController@index');
Route::delete('/uomdata','UomController@showUOMData');
Route::post('saveuom','UomController@store');
Route::get('/oumedit/{id}','UomController@edit');
Route::get('/uom/{id}','UomController@getbyid');
Route::post('/uomupdate','UomController@update');
Route::delete('/deleteuom/{id}', 'UomController@delete');
//UOM Routes End


// conversion route start
Route::get('/conversion','ConversionController@index');
Route::delete('/conversiondata','ConversionController@showConversionData');
Route::post('/saveconversion','ConversionController@store');
Route::post('/updateconversion','ConversionController@update');
Route::delete('/deleteconversion/{id}','ConversionController@delete');
Route::get('/product','ConversionController@allpro');
Route::get('/getCoversionuom','ConversionController@getCoversionuom');
Route::get('/getConversionVal/{id}','ConversionController@getConversionVal');
// conversion route ends

// endofconversion route


//Store Routes Start
Route::get('/store','StoreController@index');
Route::delete('/storedata','StoreController@showStoreData');
Route::post('savestore','StoreController@store');
Route::get('/storeedit/{id}','StoreController@edit');
Route::get('/store/{id}','StoreController@getbyid');
Route::post('/storeupdate','StoreController@update');
Route::delete('/deletestore/{id}', 'StoreController@delete');
Route::get('/getmrc','StoreController@getmrc');
Route::get('/getstore/{id}','StoreController@getstore');
Route::get('getassignedmrc/{id}','StoreController@getassignedmrc');
Route::get('getdifferentmrc/{id}','StoreController@getdifferentmrc');
Route::get('/storemrc','StoreController@storemrc');
Route::get('/savestoremrc','StoreController@savestoremrc');
Route::post('/mrcstore','StoreController@mrcstore');
Route::get('getmrcedit/{id}','StoreController@getmrcedit');
Route::delete('mrcdelete/{id}','StoreController@mrcdelete');
Route::delete('mrcinfodata/{id}','StoreController@mrcinfodata');
//Store Routes End

//Location Route Start
Route::post('/savelocation','StoreController@storeLocation');
Route::get('/showloaction/{id}','StoreController@showLocationdata');
Route::get('/locationupdate/{id}','StoreController@updateLoc');
Route::delete('/deletelocation/{id}', 'StoreController@deleteLoc');
//Location Route End

//-------------------------Brand Routes Start-------------------------
Route::get('/brand','BrandController@index');
Route::delete('/branddata','BrandController@showBrandData');
Route::post('savebrand','BrandController@store');
Route::post('/brandupdate','BrandController@update');
Route::delete('/deletebrand/{id}', 'BrandController@delete');
Route::get('/getbrandmodel/{id}','BrandController@getbrandmodel');
Route::delete('brandinfodata/{id}','BrandController@brandinfodata');
//-------------------------Brand Routes End-------------------------

//-------------------------Model Route Start-------------------------
Route::post('/savemodel','BrandController@storeModel');
Route::get('/showmodel/{id}','BrandController@showModelData');
Route::get('/modelupdate/{id}','BrandController@updateModel');
Route::delete('/modeldelete/{id}', 'BrandController@deleteModel');
// -------------------------Model Route End-------------------------

//----------------------------Start Device---------------------------
Route::get('/device','DeviceController@index');
Route::delete('/devicelist','DeviceController@deviceListCon');
Route::post('testconn','DeviceController@testconn');
Route::post('savedevice','DeviceController@store');
Route::get('/showdevice/{id}','DeviceController@showdeviceCon');
Route::post('deletedevice','DeviceController@deletedeviceCon');
Route::post('testconninfo','DeviceController@testconninfo');
Route::post('opendoorinfo','DeviceController@opendoorinfo');
Route::post('restartdeviceinfo','DeviceController@restartdeviceinfo');
//----------------------------End Device-----------------------------

//---------Start Group-----------------
Route::get('/group','GroupController@index');
Route::delete('/grouplist','GroupController@groupListCon');
Route::post('savegroup','GroupController@store');
Route::get('/showgroup/{id}','GroupController@showgroup');
Route::post('deletegroup','GroupController@deletegroup');
//---------End Group----------------

//---------Start Payment Term-----------------
Route::get('/paymentterm','PaymenttermController@index');
Route::delete('/paymenttermlist','PaymenttermController@paymenttermList');
Route::post('savepayment','PaymenttermController@store');
Route::get('/showpaymentterm/{id}','PaymenttermController@showpaymentterm');
Route::post('deletepayment','PaymenttermController@deletepayment');
//---------End Payment Term-------------------

//---------Start Period-----------------
Route::get('/period','PeriodController@index');
Route::delete('/periodlist','PeriodController@periodlist');
Route::post('saveperiod','PeriodController@store');
Route::get('/showperiod/{id}','PeriodController@showperiod');
Route::post('deleteperiod','PeriodController@deleteperiod');
Route::delete('/perioddetaillist/{id}','PeriodController@perioddetaillist');
//---------End Period-------------------

//----------Start Application Form--------------
Route::get('/application','ApplicationFormController@index');
Route::post('/applicationlist','ApplicationFormController@applicationListCon');
Route::post('/memberlist','ApplicationFormController@memberListCon');
Route::post('/paymentlist','ApplicationFormController@getPaymentList');
Route::post('/paymentextendlist','ApplicationFormController@getExtendpaymentlist');
Route::post('/groupattr','ApplicationFormController@getGroupAttr');
Route::post('/ptermattr','ApplicationFormController@getPaymenntTermAttr');
Route::post('/memberListinfo','ApplicationFormController@getMemberList');
Route::post('/registrationDate','ApplicationFormController@regDateCon');
Route::post('saveApp','ApplicationFormController@store');
Route::post('/mrcList','ApplicationFormController@getMrcList');
Route::get('/showappedit/{id}','ApplicationFormController@showappeditCon');
Route::delete('/showmemservdata/{id}','ApplicationFormController@showEachMember');
Route::delete('/showmemprice/{id}','ApplicationFormController@showMemberPrice');
Route::delete('/showmempricetr/{id}','ApplicationFormController@showMemberPriceTr');
Route::get('/showvoidinfo/{id}','ApplicationFormController@showVoidInfo');
Route::post('/voidAppSett','ApplicationFormController@voidApplication');
Route::get('/showundovoidinfo/{id}','ApplicationFormController@showundoVoidInfo');
Route::post('/undoAppSett','ApplicationFormController@undoVoidAppliaction');
Route::post('/verifyAppStatus','ApplicationFormController@updateAppVerified');
Route::get('/showfreezeinfo/{id}','ApplicationFormController@showfreezeinfo');
Route::post('saveFreezeUnFreeze','ApplicationFormController@saveFreezeUnFreeze');
Route::post('/paymentlisttrn','ApplicationFormController@getPaymentListTrn');
Route::post('/getServicePeriod','ApplicationFormController@getServicePeriodTrn');
Route::post('/refundAppSett','ApplicationFormController@refundApplication');
Route::post('/undoRefundAppSett','ApplicationFormController@undoRefundAppliaction');
Route::delete('/showdetailservice/{id}','ApplicationFormController@showDetailService');
Route::post('/getPaymentTypeInfo','ApplicationFormController@getPaymentTypeInfo');
Route::get('/downloadingapp/{id}/{file}','ApplicationFormController@downloadapp');
Route::post('/getlatestapp','ApplicationFormController@getlatestapp');
Route::post('/sendToDevice','ApplicationFormController@sendToDevice');
Route::post('/syncClients','ApplicationFormController@syncClients');
Route::post('/syncToDevice','ApplicationFormController@syncToDevice');
//----------End Application Form----------------

//----------Start Fitness report-------------------
Route::get('/generalservice','FitnessReportController@generalServiceReport');
Route::get('/servicebyservice','FitnessReportController@serviceByServiceReport');
Route::get('/servicebyclient','FitnessReportController@serviceByClientReport');
Route::get('/invoicedetail','FitnessReportController@invoiceDetailReport');
Route::get('/servicestatus','FitnessReportController@serviceStatusReport');
//----------End Fitness report---------------------

//--------Start Fitness Data report-------------------
Route::post('/generalservicedata/{from}/{to}/{paymenttype}','FitnessReportController@generalServiceData');
Route::post('/servicebyservicedata/{from}/{to}/{paymenttype}/{invtype}','FitnessReportController@servicebyServiceData');
Route::post('/servicebyclientdata/{from}/{to}/{paymenttype}/{invtype}','FitnessReportController@servicebyClientData');
Route::post('/incomebyinvoicedata/{from}/{to}/{paymenttype}/{invtype}','FitnessReportController@incomebyInvoiceData');
Route::post('/servicestatusdata/{from}/{to}/{servstatus}/{invtype}','FitnessReportController@serviceStatusData');
//-------End Fitness Data report-------------------

//--------------Start Banks-----------------
Route::get('/bank','BankController@index');
Route::post('saveBank','BankController@store');
Route::delete('/banklist','BankController@banklistcon');
Route::post('/accNumberVal','BankController@getAccountNumber');
Route::get('/showbanks/{id}','BankController@showbankCon');
Route::delete('/banklistinfo/{id}','BankController@banklistinfoCon');
Route::post('deletebank','BankController@deleteBank');
Route::post('/conNumVal','BankController@getContactNumber');
//--------------Ends Banks-----------------

//----------------------------Start Branch--------------------------
Route::get('/branch','BranchController@index');
Route::delete('/branchlist','BranchController@branchlistcon');
Route::post('saveBranch','BranchController@store');
Route::get('/showbranch/{id}','BranchController@showbranchCon');
Route::post('deletebranch','BranchController@deleteBranch');
//----------------------------End Branch----------------------------

//----------------------------Start Department--------------------------
Route::get('/department','DepartmentController@index');
Route::delete('/departmentlist','DepartmentController@departmentlistcon');
Route::post('saveDepartment','DepartmentController@store');
Route::post('/getlastdepartment','DepartmentController@getlastdepartment');

//----------------------------Start Department--------------------------
Route::get('/department','DepartmentController@index');
Route::delete('/departmentlist','DepartmentController@departmentlistcon');
Route::post('saveDepartment','DepartmentController@store');
Route::post('/getlastdepartment','DepartmentController@getlastdepartment');
Route::get('/showdepartment/{id}','DepartmentController@showdepartmentCon');
Route::post('deletedep','DepartmentController@deletedepartment');
Route::get('/showdepartmenthier','DepartmentController@showDepartmentHier');
//----------------------------End Department----------------------------

//----------------------------Start Salary--------------------------
Route::get('/salary','SalaryController@index');
Route::delete('/salarylist','SalaryController@salarylistcon');
Route::post('saveSalary','SalaryController@store');
Route::get('/showsalary/{id}','SalaryController@showsalarycon');
Route::post('deletesalary','SalaryController@deletesalary');
Route::get('/salarytypelistdata','SalaryController@salarytypelistcon');
Route::post('/showSalaryDetails/{id}','SalaryController@showSalaryDetails');
Route::post('/getTaxRange','SalaryController@getTaxRange');
//----------------------------End Salary--------------------------

//----------------------------Start Position--------------------------
Route::get('/position','PositionController@index');
Route::delete('/positionlist','PositionController@positionlistcon');
Route::post('savePosition','PositionController@store');
Route::get('/showposition/{id}','PositionController@showpositioncon');
Route::post('deleteposition','PositionController@deleteposition');
//----------------------------End Position--------------------------

//----------------------------Start Shift--------------------------
Route::get('/shift','ShiftController@index');
Route::delete('/shiftlist','ShiftController@shiftlistcon');
Route::post('saveShift','ShiftController@store');
Route::get('/showshift/{id}','ShiftController@showshift');
Route::get('/timetablelists','ShiftController@timetablelistscon');
Route::get('/timetablealllists','ShiftController@timetablealllistscon');
Route::delete('/shiftdetlist/{id}','ShiftController@shiftdetlist');
Route::post('deleteshift','ShiftController@deleteshift');
Route::post('/showShiftData','ShiftController@showShiftData');
//----------------------------End Shift----------------------------

//---------------------Start Employee------------------------------
Route::get('/employee','EmployeeController@index');
Route::post('saveHrEmployee','EmployeeController@store');
Route::delete('/emplist','EmployeeController@employeelist');
Route::get('/showemployee/{id}','EmployeeController@showemployeecon');
Route::post('getSalaries','EmployeeController@getSalaries');
Route::post('getDayDiff','EmployeeController@getDayDiff');
Route::post('getEmployeeFaceid','EmployeeController@getEmployeeFaceid');
Route::post('getEmployeeFingerprint','EmployeeController@getEmployeeFingerprint');
Route::post('deleteEmployee','EmployeeController@deleteEmployee');
Route::get('/showemployeelist','EmployeeController@showemployeelist');
Route::post('/getlatestEmp','EmployeeController@getlatestEmp');
Route::get('/leavetypelist','EmployeeController@leavetypecon');
Route::post('/showfixedsalary/{id}','EmployeeController@showFixedSalary');
Route::post('/shownegsalary/{id}','EmployeeController@showNegSalary');
Route::post('/showEmpLeaveAlloc/{id}','EmployeeController@showEmpLeaveAlloc');

Route::post('showEmployeeLeaveAlloc','EmployeeController@showEmployeeLeaveAlloc');
Route::post('saveLeaveAllocation','EmployeeController@saveLeaveAllocation');
Route::get('/showleavealloc/{id}','EmployeeController@showleavealloc');
Route::post('voidLeaveAllocation','EmployeeController@voidLeaveAllocation');
Route::post('undoVoidLeaveAlloc','EmployeeController@undoVoidLeaveAlloc');
Route::post('changeToPendingLeaveAlloc','EmployeeController@changeToPendingLeaveAlloc');
Route::post('backToDraftLeaveAlloc','EmployeeController@backToDraftLeaveAlloc');
Route::post('verifyLeaveAlloc','EmployeeController@verifyLeaveAlloc');
Route::post('backToPendingLeaveAlloc','EmployeeController@backToPendingLeaveAlloc');
Route::post('approveLeaveAlloc','EmployeeController@approveLeaveAlloc');
Route::post('backToVerifyLeaveAlloc','EmployeeController@backToVerifyLeaveAlloc');
Route::post('saveEmpSalary','EmployeeController@saveEmpSalary');

Route::post('/getRoleData','EmployeeController@getRoleData');
Route::post('/getHrSetting','EmployeeController@getHrSetting');
Route::post('/getSelectedRoleAndAssign/{id}','EmployeeController@getSelectedRoleAndAssign');
Route::post('/getEmployeeDocuments','EmployeeController@getEmployeeDocuments');
Route::post('/getEmployeeSkillSet','EmployeeController@getEmployeeSkillSet');
Route::get('/openEmployeeDoc/{id}/{doc_name}/{type}','EmployeeController@openEmployeeDoc');

Route::post('showPayrollData','EmployeeController@showPayrollData');
Route::get('/showSalaryData/{id}','EmployeeController@showSalaryData');
Route::post('salaryForwardAction','EmployeeController@salaryForwardAction');
Route::post('salaryBackwardAction','EmployeeController@salaryBackwardAction');
Route::post('voidSalary','EmployeeController@voidSalary');
Route::post('undoVoidSalary','EmployeeController@undoVoidSalary');

Route::post('leaveAllocForwardAction','EmployeeController@leaveAllocForwardAction');
Route::post('leaveAllocBackwardAction','EmployeeController@leaveAllocBackwardAction');

Route::post('/getLeaveHistory','EmployeeController@getLeaveHistory');
Route::post('/resetEmpPass','EmployeeController@resetEmpPass');
Route::post('/countEmployeeStatus','EmployeeController@countEmployeeStatus');
Route::post('/countEmpLeaveAndSalary','EmployeeController@countEmpLeaveAndSalary');
//---------------------------End Employee--------------------------

//----------------------------Start Time Table--------------------------
Route::get('/timetable','TimetableController@index');
Route::delete('/timetablelist','TimetableController@timetablelistcon');
Route::post('saveTimetable','TimetableController@store');
Route::get('/showtimetable/{id}','TimetableController@showtimetablecon');
Route::post('deletetimetable','TimetableController@deletetimetablecon');
//----------------------------End Time Table----------------------------

//----------------------------Start Leave Management---------------
Route::get('/leavemgt','LeaveManagementController@index');
Route::delete('/leavelist','LeaveManagementController@leavelistcont');
Route::post('saveLeaveReq','LeaveManagementController@store');
Route::get('/showleave/{id}','LeaveManagementController@showleavecon');
Route::post('getLeaveDiff','LeaveManagementController@getLeaveDiff');
Route::post('getLeaveBalance','LeaveManagementController@getLeaveBalance');
Route::post('/approveLeaveReq','LeaveManagementController@approveLeaveReq');
Route::post('/rejLeaveReq','LeaveManagementController@rejectLeaveReq');
Route::post('/commLeaveReq','LeaveManagementController@commentLeaveReq');
Route::post('/voidLeaveReq','LeaveManagementController@voidLeaveReq');
Route::post('/undoVoidLeaveReq','LeaveManagementController@undoVoidLeaveReq');


Route::get('/showEmployeeData/{id}','LeaveManagementController@showEmployeeData');
Route::post('calcLeaveBalance','LeaveManagementController@calcLeaveBalance');
Route::post('calcEndDate','LeaveManagementController@calcEndDate');
Route::get('/downloadLeaveDoc/{id}/{file}','LeaveManagementController@downloadLeaveDoc');
Route::post('/showLeaveType','LeaveManagementController@showLeaveType');
Route::post('leaveReqForwardAction','LeaveManagementController@leaveReqForwardAction');
Route::post('leaveReqBackwardAction','LeaveManagementController@leaveReqBackwardAction');
//----------------------------End Leave Management-----------------

//----------------------------Start Shift Schedule-----------------
Route::get('/shiftsch','ShiftScheduleController@index');
Route::delete('/empshiftlist','ShiftScheduleController@employeeshiftlist');
Route::get('/deplist','ShiftScheduleController@departmentlist');
Route::get('/showshiftsch/{id}','ShiftScheduleController@showshiftschcon');
Route::post('saveShiftSchedule','ShiftScheduleController@store');
Route::post('saveIndShift','ShiftScheduleController@saveIndShift');
Route::post('/singletimetable','ShiftScheduleController@singletimetable');
Route::post('showShiftScheduleDetail','ShiftScheduleController@showShiftScheduleDetail');
Route::post('/getScheduleDetail','ShiftScheduleController@getScheduleDetail');
Route::post('/showTimetableData','ShiftScheduleController@showTimetableData');
Route::post('/voidSchedule','ShiftScheduleController@voidSchedule');
Route::post('/undoVoidSchedule','ShiftScheduleController@undoVoidSchedule');
//----------------------------End Shift Schedule-----------------

//----------------------------Start Holiday--------------------------
Route::get('/holiday','HolidayController@index');
Route::delete('/holidaylist','HolidayController@holidaylistcon');
Route::post('saveHoliday','HolidayController@store');
Route::get('/showholiday/{id}','HolidayController@showholidaycon');
Route::post('deleteholiday','HolidayController@deleteholidaycon');
//----------------------------End Holiday----------------------------

//----------------------------Start Leave Type--------------------------
Route::get('/leavetype','LeaveTypeController@index');
Route::delete('/leavetypelist','LeaveTypeController@leavetypelistcon');
Route::post('saveLeaveType','LeaveTypeController@store');
Route::get('/showleavetype/{id}','LeaveTypeController@showleavetypecon');
Route::post('deleteleavetype','LeaveTypeController@deleteleavetypecon');
//----------------------------End Leave Type----------------------------

//----------------------------Start Salary Type--------------------------
Route::get('/salarytype','SalaryTypeController@index');
Route::delete('/salarytypelist','SalaryTypeController@salarytypelistcon');
Route::post('saveSalaryType','SalaryTypeController@store');
Route::get('/showsalarytype/{id}','SalaryTypeController@showsalarytypecon');
Route::post('deletesalarytype','SalaryTypeController@deletesalarytypecon');
//----------------------------End Salary Type----------------------------

//----------------------------Start Attendance--------------------------
Route::get('/attendance','AttendanceController@index');
Route::delete('/attendancelists/{mn}','AttendanceController@attendancelists');
Route::post('saveAttendance','AttendanceController@store');
Route::post('updateAttendance','AttendanceController@updateAtt');
Route::post('importAttendance','AttendanceController@importAtt');
Route::post('importExcelAtt','AttendanceController@importExcelAtt');
Route::get('/employeelists','AttendanceController@employeelists');
Route::post('/getalldays','AttendanceController@getAllDays');
Route::post('/getActivity','AttendanceController@getActivity');
Route::post('/getAttInfo','AttendanceController@attInfo');
Route::post('/getOffShift','AttendanceController@getOffShift');
Route::post('/offShiftConfirmation','AttendanceController@offShiftConfirmation');
Route::post('/checkLogRecords','AttendanceController@checkLogRecords');
Route::post('/getActivityDetail','AttendanceController@getActivityDetail');
//----------------------------End Attendance--------------------------

//----------------------------Start Overtime--------------------------
Route::get('/overtime','OvertimeController@index');
Route::delete('/overtimelist','OvertimeController@overtimeList');
Route::post('saveOvertime','OvertimeController@store');
Route::get('/showOvertime/{id}','OvertimeController@showOvertimeCon');
Route::post('deleteotlevel','OvertimeController@deleteotlevelcon');
//----------------------------End Overtime----------------------------

//----------------------------Start Payroll--------------------------
Route::get('/payroll','PayrollController@index');
Route::post('/payrollList','PayrollController@payrollList');
Route::get('/payrolldep','PayrollController@departmentlist');
Route::get('/showPayrollData/{id}','PayrollController@showPayrollData');
Route::delete('/showEmployeePayroll/{id}','PayrollController@showEmployeePayroll');
Route::post('getPayrollFromMonthRange','PayrollController@getPayrollFromMonthRange');
Route::post('getPayrollToMonthRange','PayrollController@getPayrollToMonthRange');
Route::post('savePayroll','PayrollController@store');
Route::post('calcPayroll','PayrollController@calcPayroll');
Route::post('payrollDetail','PayrollController@payrollDetail');
Route::post('approvePayroll','PayrollController@approvePayroll');
Route::post('voidPayroll','PayrollController@voidPayroll');
Route::post('undovoidPayroll','PayrollController@undovoidPayroll');
Route::post('rejectPayroll','PayrollController@rejectPayroll');
Route::post('/getEmployeeTree','PayrollController@getEmployeeTree');
Route::post('/getPayrollColumns','PayrollController@getPayrollColumns');

Route::post('/getEmployeeSalaryList','PayrollController@getEmployeeSalaryList');
Route::post('/getEmployeeSalaryListInfo','PayrollController@getEmployeeSalaryListInfo');
Route::post('payrollForwardAction','PayrollController@payrollForwardAction');
Route::post('payrollBackwardAction','PayrollController@payrollBackwardAction');
Route::post('/getOtDetailData','PayrollController@getOtDetailData');
//----------------------------End Payroll----------------------------

//----------------------------Start Payroll Addition--------------------------
Route::get('/payrolladd','PayrollAdditionController@index');
Route::delete('/payrolladdlist','PayrollAdditionController@payrolladdlist');
Route::get('/payrolladdep','PayrollAdditionController@paydepartmentlist');
Route::post('getFromMonthRange','PayrollAdditionController@getFromMonthRange');
Route::post('getToMonthRange','PayrollAdditionController@getToMonthRange');
Route::post('savePayrollAdd','PayrollAdditionController@store');
Route::get('/showPayrollAdd/{id}','PayrollAdditionController@showPayrollAddCon');
Route::delete('/showEmployeeLists/{id}','PayrollAdditionController@showEmployeeListData');
Route::delete('/showSalaryCompLists/{id}','PayrollAdditionController@showSalaryCompListData');
Route::post('approvePayrollAddDed','PayrollAdditionController@approvePayrollAddDed');
Route::post('voidPayrollAddDed','PayrollAdditionController@voidPayrollAddDed');
Route::post('undovoidPayrollAddDed','PayrollAdditionController@undovoidPayrollAddDed');
Route::post('rejectPayrollAddDed','PayrollAdditionController@rejectPayrollAddDed');
//----------------------------End Payroll Addition----------------------------

//----------------------------Start HR Report---------------------------------
Route::get('/general_att_report','HRReportController@generalAttReportIndex');
Route::post('fetchGeneralAttRep','HRReportController@fetchGeneralAttRep');
Route::post('fetchGeneralAtt','HRReportController@fetchGeneralAtt');

Route::get('/detailed_att_report','HRReportController@detailedAttReportIndex');
Route::post('fetchDetailedAttRep','HRReportController@fetchDetailedAttRep');
Route::post('fetchDetailedAtt','HRReportController@fetchDetailedAtt');
//----------------------------End HR Report-----------------------------------

//----------------------------Production Starts-----------------------------
//----------------------------BOM Starts-----------------------------
Route::get('/bom','BomController@index');
Route::delete('/bomlist','BomController@bomlist');
Route::post('saveBom','BomController@store');
Route::post('saveChildBom','BomController@saveChildBom');
Route::get('/showBom/{id}','BomController@showBom');
Route::get('/showChBom/{id}','BomController@showChBom');
Route::delete('/showBomDetail/{id}','BomController@showBomDetail');
Route::delete('/showChBomDetail/{id}','BomController@showChBomDetail');
Route::delete('/showChildBom/{id}','BomController@showChildBom');
Route::post('deleteBom','BomController@deleteBom');
//----------------------------BOM Ends-----------------------------

//----------------------------Production Order Starts-----------------------------
Route::get('/prdorder','ProductionOrderController@index');
Route::delete('/prdorderlist/{fy}','ProductionOrderController@prdorderlist');
Route::get('/showPoBom/{id}','ProductionOrderController@showPoBom');
Route::post('/calcComBalance','ProductionOrderController@calcComBalance');
Route::post('savePrdOrder','ProductionOrderController@store');
Route::get('/showPrdOrder/{id}','ProductionOrderController@showPrdOrder');
Route::get('/downloadPrOrder/{id}/{file}','ProductionOrderController@downloadPrOrder');
Route::delete('/showPrdOrderDetail/{id}','ProductionOrderController@showPrdOrderDetail');
Route::post('prdChangeToPending','ProductionOrderController@prdChangeToPending');
Route::post('prdBackToDraft','ProductionOrderController@prdBackToDraft');
Route::post('prdChangeToReady','ProductionOrderController@prdChangeToReady');
Route::post('prdOrderVoid','ProductionOrderController@prdOrderVoid');
Route::post('prdOrderUndoVoid','ProductionOrderController@prdOrderUndoVoid');
Route::post('/calcPrepComBalance','ProductionOrderController@calcPrepComBalance');
Route::post('/getCommodityData','ProductionOrderController@getCommodityData');
Route::post('saveProduction','ProductionOrderController@saveProduction');
Route::post('prdOrderAbort','ProductionOrderController@prdOrderAbort');
Route::post('prdOrderUndoAbort','ProductionOrderController@prdOrderUndoAbort');
Route::post('prdStartProcess','ProductionOrderController@prdStartProcess');
Route::post('prdPauseProcess','ProductionOrderController@prdPauseProcess');
Route::post('prdCompleteProcess','ProductionOrderController@prdCompleteProcess');
Route::delete('/showPrdProcess/{id}','ProductionOrderController@showPrdProcess');
Route::delete('/showPrdDuration/{id}','ProductionOrderController@showPrdDuration');
Route::post('prdBackToProduction','ProductionOrderController@prdBackToProduction');
Route::post('submitExport','ProductionOrderController@submitExport');
Route::post('submitReject','ProductionOrderController@submitReject');
Route::post('submitWastage','ProductionOrderController@submitWastage');
Route::post('prdCompleteOutput','ProductionOrderController@prdCompleteOutput');
Route::delete('/showExportData/{id}','ProductionOrderController@showExportData');
Route::delete('/showRejectData/{id}','ProductionOrderController@showRejectData');
Route::delete('/showWastageData/{id}','ProductionOrderController@showWastageData');
Route::post('prdBackToPending','ProductionOrderController@prdBackToPending');
Route::post('saveRatio','ProductionOrderController@saveRatio');
Route::post('prdBackToCloseProduction','ProductionOrderController@prdBackToCloseProduction');
Route::post('verifyProduction','ProductionOrderController@verifyProduction');
Route::post('prdBackToProductionVer','ProductionOrderController@prdBackToProductionVer');
Route::post('completeProductions','ProductionOrderController@completeProductions');
Route::post('prdCompleteOrderVoid','ProductionOrderController@prdCompleteOrderVoid');
Route::post('compPrdOrderUndoVoid','ProductionOrderController@compPrdOrderUndoVoid');
Route::post('prdChangeToReview','ProductionOrderController@prdChangeToReview');
Route::post('prdBackToReady','ProductionOrderController@prdBackToReady');
Route::post('approveProduction','ProductionOrderController@approveProduction');
Route::post('prdBackToVerify','ProductionOrderController@prdBackToVerify');
//----------------------------Production Order Ends-----------------------

//----------------------------Production Order Starts---------------------
Route::get('/prdcost','ProductionCostController@index');
Route::post('/showPrdCommodity','ProductionCostController@showPrdCommodity');
Route::post('/getPrdCostCommData','ProductionCostController@getPrdCostCommData');
Route::post('/getCommtDateDiff','ProductionCostController@getCommtDateDiff');
Route::post('/getPrdExpCostCommData','ProductionCostController@getPrdExpCostCommData');
//----------------------------Production Order Ends-----------------------

//----------------------------Production Ends-----------------------------

//----------------------------INVENTORY-----------------------------

//--------------------------Start Commodity Beginning---------------
Route::get('/commoditybeg','CommodityController@index');
Route::delete('/commbeglist/{fy}','CommodityController@commbeglist');
Route::delete('/cuscommbeglist/{fy}','CommodityController@cuscommbeglist');
Route::post('saveCommodityBeg','CommodityController@store');
Route::get('/showCommBeg/{id}','CommodityController@showCommBeg');
Route::delete('/showOriginData/{id}','CommodityController@showOriginData');
Route::post('/doneCommCount','CommodityController@doneCommCount');
Route::post('/commentCommCount','CommodityController@commentCommCount');
Route::post('/verifyCommCount','CommodityController@verifyCommCount');
Route::post('/postCommCount','CommodityController@postCommCount');
Route::get('/commbegnote/{id}','CommodityController@commBegNote');

Route::post('fetchEndingBalance','CommodityController@fetchEndingBalance');
Route::post('saveCommEnding','CommodityController@saveCommEnding');
Route::get('/showCommEnd/{id}','CommodityController@showCommEnd');
Route::post('/showCommEnding','CommodityController@showCommEnding');
Route::post('endingForwardAction','CommodityController@endingForwardAction');
Route::post('endingBackwardAction','CommodityController@endingBackwardAction');
//--------------------------End Commodity Beginning---------------

//--------------------------Start Commodity StockBalance-------------
Route::get('/comstockbalance','CommodityStockBalance@index');
Route::delete('/combalancelist','CommodityStockBalance@comStockBalanceData');
Route::delete('/cuscombalancelist','CommodityStockBalance@cusComStockBalanceData');
Route::get('/showComStockBalance/{id}/{cusid}','CommodityStockBalance@showComStockBalance');
Route::delete('/showComStockBalanceDetail/{id}/{cusid}','CommodityStockBalance@showComStockBalanceDetail');
Route::delete('/showProductionQnt/{comm}/{str}/{flrmap}/{commtype}/{grade}/{prctype}/{crpyr}/{uomid}/{cusid}','CommodityStockBalance@showProductionQnt');
Route::delete('/showDispatchData/{comm}/{str}/{flrmap}/{commtype}/{grade}/{prctype}/{crpyr}/{uomid}/{cusid}','CommodityStockBalance@showDispatchData');
//--------------------------End Commodity StockBalance-------------

//----------------------Receiving Route Start----------------------
Route::get('/receiving','ReceivingController@index');
Route::delete('/holdtable/{fy}','ReceivingController@showHoldData');
// Route::delete('/receivingtable/{fy}','ReceivingController@showRecevingData');
Route::delete('/receivingtable/{ct}/{fy}','ReceivingController@showRecevingData');
Route::get('/showSupplierInfo/{nm}','ReceivingController@showSupplierInfoCon');
Route::delete('/showMRCInfo/{nm}','ReceivingController@showMRCSCon');
Route::get('/showItemInfo/{nm}','ReceivingController@showItemInfoCon');
Route::post('saveReceiving','ReceivingController@store');
Route::post('saveHolding','ReceivingController@holdstore');
Route::get('/getHoldNumber','ReceivingController@getHoldNumberData');
Route::get('/holdedit/{id}','ReceivingController@editHold');
Route::get('/recevingedit/{id}','ReceivingController@editReceiving');
Route::delete('/showholDetail/{id}','ReceivingController@showHoldDetailData');
Route::delete('/showrReceivingDetail/{id}','ReceivingController@showReceivingDetailData');
Route::post('savenewhold','ReceivingController@storeNewholdItem');
Route::post('savenewitemrec','ReceivingController@storeNewRecItem');
Route::get('/holditemedit/{id}','ReceivingController@editHoldItem');
Route::get('/recitemedit/{id}','ReceivingController@editReceivingItem');
Route::delete('/deleteholditemdata/{id}', 'ReceivingController@deleteHoldItem');
Route::delete('/deleteholddataw/{id}', 'ReceivingController@deleteHoldData');
Route::get('/getNewHoldNumber','ReceivingController@getNewHoldNumberData');
Route::get('/showHoldData/{nm}','ReceivingController@showHoldDataCon');
Route::get('/showRecDataRec/{nm}','ReceivingController@showRecDataCon');
Route::get('/showRecDataRecSettle/{nm}/{sids}','ReceivingController@showRecDataConSett');
Route::get('/showRecDataRecUnSettle/{nm}/{sids}','ReceivingController@showRecDataConUnSett');
Route::get('/getWithNumber','ReceivingController@getWitholdNumberData');

Route::post('saveHoldRec','ReceivingController@saveHoldReceiving');
Route::delete('/deletereceivingitemdata/{id}', 'ReceivingController@deleteReceivingItem');
Route::delete('/showrecDetail/{id}','ReceivingController@showRecDetailData');
Route::post('/checkStatus','ReceivingController@updateChecked');
Route::post('/pendingStatus','ReceivingController@updatePending');
Route::post('/confirmStatus','ReceivingController@updateConfimed');
Route::post('/voidReceiving','ReceivingController@receivingVoid');
Route::post('/voidRec','ReceivingController@receivingRecVoid');
Route::post('/undoVoid','ReceivingController@undoReceivingVoid');
Route::post('/undoVd','ReceivingController@undoRecVoid');
Route::delete('/getUOMS/{id}','ReceivingController@getAllUoms');
Route::delete('/getUOMAmount/{id}/{nid}','ReceivingController@getConversionAmount');
Route::post('/hideReceiving','ReceivingController@updateHide');
Route::post('/showReceiving','ReceivingController@updateShow');

Route::delete('/showwitholdDt/{cid}/{trd}','ReceivingController@showWitholdingDataTable');
Route::delete('/showwitholdDtsep/{cid}/{trd}','ReceivingController@showWitholdingDataTableSep');
Route::delete('/showwitholdDtSelected/{cid}/{trd}/{ids}','ReceivingController@showWitholdingDataTableSepSelected');
Route::post('settleWitholdFn','ReceivingController@SettleWitholdCon');
Route::get('/showRecDataRecSep/{nm}','ReceivingController@showRecDataConSep');
Route::post('sepsettleWitholdFn','ReceivingController@SettleWitholdConSep');
Route::post('/unsettleWithold','ReceivingController@unsettledControl');

Route::delete('/showModelsRec/{nm}','ReceivingController@showModelsConRec');
Route::get('/showSerialNmRec/{cmn}/{nid}','ReceivingController@showSerialNumbersRec');
Route::post('addSerialnumbersRec','ReceivingController@addSerialnumberConRec');
Route::get('/serialnumbereditRec/{id}','ReceivingController@editSerialNumberConRec');
Route::delete('/serialdeleteRec/{id}', 'ReceivingController@deleteSerialNumRec');

Route::get('/showSerialNmRecStatic/{cmn}/{nid}','ReceivingController@showSerialNumbersRecStatic');
Route::post('addSerialnumbersRecStatic','ReceivingController@addSerialnumberConRecStatic');
Route::get('/serialnumbereditRecStatic/{id}','ReceivingController@editSerialNumberConRecStatic');
Route::delete('/serialdeleteRecStatic/{id}', 'ReceivingController@deleteSerialNumRecStatic');

Route::delete('/receivingtablefy/{fy}','ReceivingController@receivingtablefy');
Route::delete('/holdtablefy/{fy}','ReceivingController@holdtablefy');

Route::post('/getPoData','ReceivingController@getPoData');
Route::post('/getPoNumberList','ReceivingController@getPoNumberList');
Route::post('/calcReqAmount','ReceivingController@calcReqAmount');
Route::post('saveProcReceiving','ReceivingController@saveProcReceiving');
Route::delete('/showRecCommodity/{id}','ReceivingController@showRecCommodity');
Route::post('recBackToDraft','ReceivingController@recBackToDraft');
Route::post('recBackToPending','ReceivingController@recBackToPending');
Route::get('/downloadGrvDoc/{id}/{file}','ReceivingController@downloadGrvDoc');

Route::delete('/showReturnedCommodity/{id}','ReceivingController@showReturnedCommodity');

Route::post('/countReceivingStatus','ReceivingController@countReceivingStatus');
Route::post('receivingForwardAction','ReceivingController@receivingForwardAction');
Route::post('receivingBackwardAction','ReceivingController@receivingBackwardAction');

Route::post('/fetchReceivingRefDoc','ReceivingController@fetchReceivingRefDoc');
Route::post('/fetchReceivingRefData','ReceivingController@fetchReceivingRefData');
Route::post('/fetchItemInfo','ReceivingController@fetchItemInfo');
Route::post('/uploadDocument','ReceivingController@uploadDocument');
Route::post('/fetchReceivingDoc','ReceivingController@fetchReceivingDoc');
Route::post('/showDocumentData/{recid}','ReceivingController@showDocumentData');

Route::post('saveBatchAndSerial','ReceivingController@saveBatchAndSerial');
Route::post('getBatchAndSerial','ReceivingController@getBatchAndSerial');

Route::post('getItemBactchData','ReceivingController@getItemBactchData');
Route::post('getItemSerialData','ReceivingController@getItemSerialData');
//----------------------Receiving Route Ends----------------------

//----------------------Stock balance route starts----------------------
Route::get('/stockbalance','StockBalanceController@index');
Route::delete('/stockbalancedata','StockBalanceController@showStockBalanceData');
Route::delete('/showStockDetail/{id}','StockBalanceController@showStockDetailData');
Route::delete('/showdeliveredqty/{itid}/{stid}','StockBalanceController@showDeliveredQty');
Route::post('fetchItemAndStore','StockBalanceController@fetchItemAndStore');
Route::post('fetchBatchSerialData','StockBalanceController@fetchBatchSerialData');
//----------------------Stock balance route ends----------------------

//----------------------Store Requistion Starts----------------------
Route::get('/requisition','StoreRequisition@index');
Route::get('/getreqnumber','StoreRequisition@getRequisitionNumber');
Route::delete('/getstoreItem/{id}','StoreRequisition@getstoreItem');
Route::delete('/getItemBalance/{id}','StoreRequisition@getItemQuantity');
Route::delete('/getEditItemBalance/{id}','StoreRequisition@getItemEditQuantity');
Route::post('saveRequisition','StoreRequisition@store');
Route::delete('/requisitiondata/{ct}/{fy}','StoreRequisition@showRequisitionData');
Route::get('/requisitionedit/{id}','StoreRequisition@editRequisition');
Route::delete('/reqdata/{fy}','StoreRequisition@reqdata');
Route::delete('/showrRequisitionDetail/{id}','StoreRequisition@showRequisitionDetailData');
Route::get('/reqitemedit/{id}','StoreRequisition@editRequisitionItem');
Route::post('savenewReqItem','StoreRequisition@storeNewReqItem');
Route::delete('/deleteReqItem/{id}','StoreRequisition@deleteRequisitionItem');
Route::delete('/deleteReqData/{id}','StoreRequisition@deleteRequisitionData');
Route::get('/showReqData/{id}','StoreRequisition@showReqDataCon');
Route::delete('/showReqDetail/{id}','StoreRequisition@showReqDetailData');
Route::delete('/requisitiondatafy/{fy}','StoreRequisition@requisitiondatafy');
Route::post('syncDynamicTable','StoreRequisition@syncDynamicTable');
Route::post('undorequistion','StoreRequisition@undorequistion');

Route::post('/calcReqBalance','StoreRequisition@calcReqBalance');
Route::post('/storeComm','StoreRequisition@storeComm');
Route::delete('/showCommData/{id}','StoreRequisition@showCommData');
Route::post('/pendingReqStatus','StoreRequisition@pendingReqStatus');
Route::post('/backToDraftReq','StoreRequisition@backToDraftReq');
Route::post('/approveCommReq','StoreRequisition@approveCommReq');
Route::post('reqBackToPending','StoreRequisition@reqBackToPending');
Route::post('/reqRejectComm','StoreRequisition@reqRejectComm');
Route::delete('/reqVoidComm/{id}','StoreRequisition@reqVoidComm');
Route::post('reqUndoVoidComm','StoreRequisition@reqUndoVoidComm');
Route::post('/issReqComm','StoreRequisition@issueRequisitionComm');

Route::post('/fetchDispatchInfo','StoreRequisition@fetchDispatchInfo');
Route::post('/calcRemAmnt','StoreRequisition@calcRemAmnt');
Route::post('/saveDispatchData','StoreRequisition@saveDispatchData');
Route::delete('/showDispatchData/{id}','StoreRequisition@showDispatchData');
Route::post('/fetchDispatchData','StoreRequisition@fetchDispatchData');
Route::delete('/showDispatchDetailData/{id}','StoreRequisition@showDispatchDetailData');
Route::post('/voidDispatchData','StoreRequisition@voidDispatchData');
Route::post('/undoVoidDispatchData','StoreRequisition@undoVoidDispatchData');
Route::delete('/showInfoDispatchData/{id}','StoreRequisition@showInfoDispatchData');
Route::post('/verifyDispatch','StoreRequisition@verifyDispatch');
Route::post('/BacktoPendingDispatch','StoreRequisition@BacktoPendingDispatch');
Route::post('/approveDispatch','StoreRequisition@approveDispatch');
Route::post('/verifyCommReq','StoreRequisition@verifyCommReq');
Route::post('/backToVerifyReq','StoreRequisition@backToVerifyReq');
Route::post('reqChangeToReview','StoreRequisition@reqChangeToReview');
Route::post('/backToReviewReq','StoreRequisition@backToReviewReq');

Route::post('/calcReqStBalance','StoreRequisition@calcReqStBalance');
Route::post('/fetchitembalance','StoreRequisition@fetchitembalance');
Route::post('/countRequisitionStatus','StoreRequisition@countRequisitionStatus');
Route::post('requisitionForwardAction','StoreRequisition@requisitionForwardAction');
Route::post('requisitionBackwardAction','StoreRequisition@requisitionBackwardAction');
//----------------------Store Requistion Ends----------------------

//----------------------Approver route starts----------------------
Route::get('/approver','ApproverController@index');
Route::delete('/requisitiondataapp','ApproverController@showRequisitionDataApp');
Route::get('/showReqDataapp/{id}','ApproverController@showReqDataConApp');
Route::delete('/showReqDetailapp/{id}','ApproverController@showReqDetailDataApp');
Route::post('/approveReq','ApproverController@approveRequisition');
Route::post('/commentReq','ApproverController@commentRequisition');
Route::post('/rejReq','ApproverController@rejectRequisition');

Route::delete('/transferDataShow','ApproverController@showTransferDataApp');
Route::get('/showTrAppData/{id}','ApproverController@showTrDataConApp');
Route::delete('/showTrAppDetail/{id}','ApproverController@showTrAppDetailData');
Route::post('/approveTr','ApproverController@approveTransfer');
Route::post('/commentTr','ApproverController@commentTransfer');
Route::post('/rejTr','ApproverController@rejectTransfer');

Route::delete('/requisitiondataappfy/{fy}','ApproverController@requisitiondataappfy');
Route::delete('/transferDataShowfy/{fy}','ApproverController@transferDataShowfy');
//--------------------Approver route ends----------------------

//--------------------Issue route starts----------------------
Route::get('/issue','IssueController@index');
Route::delete('/issuedataapp','IssueController@showIssueDataApp');
Route::delete('/issuedatastiv','IssueController@showIssueDataStiv');
Route::delete('/showDetailiss/{id}','IssueController@showIssueDetailDataIss');
Route::get('/showReqDataiss/{id}','IssueController@showReqDataConIss');
Route::delete('/issuedataiss','IssueController@showRequisitionDataIss');
Route::get('/showReqDataapproving/{id}','IssueController@showReqDataConApproving');
Route::post('/issReq','IssueController@issueRequisition');

Route::delete('/transferIssDataShow','IssueController@showTransferIssDataApp');
Route::get('/showTrIssData/{id}','IssueController@showTrIssDataCon');
Route::delete('/showTrIssAppDetail/{id}','IssueController@showTrIssAppDetailData');
Route::post('/issTr','IssueController@issueTransfer');
Route::get('/showTrIssueUser/{str}','IssueController@showIssueUser');

Route::delete('/getIssueSerNum/{itid}/{stid}/{serid}','IssueController@getIssueSerNum');
Route::delete('/getIssueSerNumSl/{itid}/{stid}/{serid}','IssueController@getIssueSerNumSl');
Route::post('/saveserialnum','IssueController@saveIssueSerialnumber');
Route::get('/showTransferSerialNum/{str}','IssueController@showTransferSerialNum');

Route::delete('/issuedataissfy/{fy}','IssueController@issuedataissfy');
Route::delete('/issuedataappfy/{fy}','IssueController@issuedataappfy');
Route::delete('/issuedatastivfy/{fy}','IssueController@issuedatastivfy');
Route::delete('/transferIssDataShowfy/{fy}','IssueController@transferIssDataShowfy');
Route::post('/receiveTr','IssueController@receiveTransfer');
//--------------------Issue route ends-----------------------

//--------------------Adjustment route starts----------------
Route::get('/adjustment','AdjustmentController@index');
Route::get('/getadjnumber','AdjustmentController@getAdjustmentNumber');
Route::get('/getadjstoreItem/{id}','AdjustmentController@getAdjustmentStoreItem');
Route::delete('/getAdjItemBalance/{id}','AdjustmentController@getAdjItemQuantity');
Route::post('saveAdjustment','AdjustmentController@store');
Route::delete('/adjustmentdata','AdjustmentController@showAdjustmentData');
Route::delete('/showAdjDetailapp/{id}','AdjustmentController@showAdjDetailDataApp');
Route::get('/showAdjDataHeader/{id}','AdjustmentController@showAdjDataHeaderCon');
Route::get('/adjustmentedit/{id}','AdjustmentController@editAdjustmentCon');
Route::get('/serialnumbereditAdj/{id}','AdjustmentController@editSerialNumberConAdj');
Route::post('addSerialnumbersAdj','AdjustmentController@addSerialnumberConAdj');
Route::get('/showSerialNmAdj/{cmn}/{nid}','AdjustmentController@showSerialNumbersAdj');
Route::delete('/serialdeleteAdj/{id}', 'AdjustmentController@deleteSerialNumAdj');
Route::delete('/adjustmentdatafy/{fy}','AdjustmentController@adjustmentdatafy');
Route::post('syncDynamicTablead','AdjustmentController@syncDynamicTable');
Route::get('/showRecDataAdj/{nm}','AdjustmentController@showRecDataCon');
Route::post('/checkStatusAdj','AdjustmentController@updateChecked');
Route::post('/confirmStatusAdj','AdjustmentController@updateConfimed');
Route::post('/pendingStatusAdj','AdjustmentController@updatePending');
Route::post('/voidAdjustment','AdjustmentController@adjustmentVoid');
Route::post('/voidAdj','AdjustmentController@adjustmentPenVoid');
Route::post('/undoAdjVoid','AdjustmentController@undoAdjustmentVoid');
Route::post('/undoPenVoid','AdjustmentController@undoRecVoid');

Route::post('storeadj','AdjustmentController@storeadj');
Route::delete('/commadjlist/{fy}','AdjustmentController@commadjlist');
Route::delete('/cuscommadjlist/{fy}','AdjustmentController@cuscommadjlist');
Route::get('/showAdjData/{id}','AdjustmentController@showAdjData');
Route::delete('/showAdjDetailData/{id}','AdjustmentController@showAdjDetailData');
Route::post('/calcAdjBalance','AdjustmentController@calcAdjBalance');
Route::post('/voidCommAdj','AdjustmentController@voidCommAdj');
Route::post('/undoVoidCommAdj','AdjustmentController@undoVoidCommAdj');
Route::post('adjForwardAction','AdjustmentController@adjForwardAction');
Route::post('adjBackwardAction','AdjustmentController@adjBackwardAction');
Route::get('/adjcomm/{id}','AdjController@adjcomm');
//-----------------Adjustment route ends---------------

//----------------Transfer route starts---------------
Route::get('/transfer','TransferController@index');
Route::post('/transferdata','TransferController@showTransferData');
Route::get('/gettransfernumber','TransferController@getTransferNumber');
Route::post('saveTransfer','TransferController@store');
Route::get('/showTrData/{id}','TransferController@showTrDataCon');
Route::delete('/showTrDetail/{id}','TransferController@showTrDetailData');
Route::get('/transferedit/{id}','TransferController@editTransferCon');
Route::get('/transferstatus/{id}','TransferController@editTransferConStatus');
Route::delete('/showrtransferDetail/{id}','TransferController@showTransferDetailData');
Route::delete('/getTransferStoreItem/{id}','TransferController@getTransferStoreItemCon');
Route::post('savenewTransferItem','TransferController@storeNewTrItem');
Route::get('/transferitemedit/{id}','TransferController@editTransferItem');
Route::post('getEditTrItemBalance','TransferController@getTrItemEditQuantity');
Route::delete('/deleteTrItem/{id}', 'TransferController@deleteTransferItem');
Route::delete('/deleteTrData/{id}','TransferController@deleteTransferData');
Route::delete('/getstoreItemTr/{id}','TransferController@getstoreItemCon');
Route::delete('/transferdatafy/{fy}','TransferController@showTransferDataFy');
Route::post('syncDynamicTabletr','TransferController@syncDynamicTable');
Route::post('undotransfer','TransferController@undotransfer');
Route::post('/calcTrnBalance','TransferController@calcTrnBalance');
Route::post('approveTransfer','TransferController@approveTransfer');
Route::post('/pendingTransfer','TransferController@pendingTransfer');
Route::post('/backToDraftTrn','TransferController@backToDraftTrn');
Route::post('/verifyTransfer','TransferController@verifyTransfer');
Route::post('trnBackToPending','TransferController@trnBackToPending');
Route::post('/backToVerifyTrn','TransferController@backToVerifyTrn');
//-------------Transfer route ends---------------

//-------------Begining route starts-------------
Route::get('/begining','BeginingController@index');
Route::delete('/beginingDataApp','BeginingController@showBeginingData');
Route::get('/getbgnumber','BeginingController@getBgNumber');
Route::post('savebg','BeginingController@store');
Route::get('/beginingedit/{id}','BeginingController@editBegining');
Route::post('/startCount','BeginingController@startCountingCon');
Route::get('/showBgData/{id}','BeginingController@showBgHeader');
Route::delete('/showDetailBg/{id}','BeginingController@showBeginingDetailData');
Route::post('syncItem','BeginingController@syncBgItems');
Route::get('updateQ/{id}/{data}','BeginingController@quantityUpdate');
Route::get('updateUp/{id}/{data}','BeginingController@unitcostUpdate');
Route::post('/doneCount','BeginingController@countDone');
Route::post('/verifyCount','BeginingController@countVerify');
Route::post('/commentCount','BeginingController@countComment');
Route::post('/postCount','BeginingController@countPost');
Route::delete('/showDetailBgPosted/{id}','BeginingController@showBeginingDetailPostedData');
Route::delete('/showAdjData/{id}','BeginingController@showAdjustmentData');
Route::post('syncCost','BeginingController@syncBgCost');
Route::get('/showBgItemInfo/{nm}/{strid}/{headerid}','BeginingController@showBgItemInfoCon');
Route::post('/postSingleItem','BeginingController@postItem');
Route::get('/editPostedItem/{id}','BeginingController@editSingleItem');
Route::post('/editPostedSingleItem','BeginingController@editPostedSingleItem');
Route::post('/deletePostedItem','BeginingController@deletePostedSingleItem');

Route::get('/showSerialNumberBg/{nm}','BeginingController@showSerialNumberConBg');
Route::post('addSerialnumbersBg','BeginingController@addSerialnumberConBg');
Route::delete('/showModels/{nm}','BeginingController@showModelsCon');
Route::get('/showSerialNmBg/{id}/{nid}/{trtype}','BeginingController@showSerialNumbersBg');
Route::get('/serialnumbereditBg/{id}','BeginingController@editSerialNumberConBg');
Route::delete('/serialdeleteBg/{id}', 'BeginingController@deleteSerialNumBg');

Route::delete('/showBeginingDataFy/{fy}', 'BeginingController@showBeginingDataFy');
//--------------Begining route ends----------

//-------------Dead Stock Route Starts--------
Route::get('/deadstock','DeadStockController@index');
Route::get('/getDeadStockNum','DeadStockController@getDeadStockNumber');
Route::post('saveDeadStock','DeadStockController@store');
Route::delete('/deadstocktable','DeadStockController@showDeadStockRecevingData');
Route::get('/deadstockedit/{id}','DeadStockController@editDeadStock');
Route::delete('/showrDeadStockDetail/{id}','DeadStockController@showDeadStockDetailData');
Route::get('/deadstockitemedit/{id}','DeadStockController@editDeadStockItem');
Route::delete('/getDeadStockUOM/{id}','DeadStockController@getAllDeadStockUoms');
Route::delete('/getDeadStockUOMAmount/{id}/{nid}','DeadStockController@getDeadStockConversionAmount');
Route::post('savenewdeadstockitem','DeadStockController@storeNewDeadStockItems');
Route::post('savenewdeadstockitempen','DeadStockController@storeNewDeadStockItemsPen');
Route::delete('/deletedeadstockitemdata/{id}','DeadStockController@deleteDeadStockItem');
Route::delete('/deletedeadstockitemdatapen/{id}','DeadStockController@deleteDeadStockItemPen');
Route::get('/showDeadStockData/{nm}','DeadStockController@showDeadStockDataCon');
Route::delete('/showDeadStockDetail/{id}','DeadStockController@showDeadStockDetailDataCon');
Route::post('/voidDeadStockReceiving','DeadStockController@receivingDeadStockVoid');
Route::post('/voidDeadStockReceivingPen','DeadStockController@receivingDeadStockVoidPen');
Route::get('/showDeadStockRec/{nm}','DeadStockController@showDeadStockRecCon');
Route::post('/undoDeadStockVoid','DeadStockController@undoDeadStockVoidCon');
Route::post('/undoDeadStockVoidPen','DeadStockController@undoDeadStockVoidPen');
Route::delete('/deadstockbalance','DeadStockController@showDeadStockBalanceData');
Route::delete('/showDeadStockDetailInfo/{id}','DeadStockController@showDeadStockDetailDataInfo');
Route::get('/showdsItemInfo/{nm}','DeadStockController@showDeadStockItemCon');
Route::delete('/getDsItemBalance/{id}','DeadStockController@getDeadStockItemQuantity');
Route::post('/updateSellingPr','DeadStockController@updateSellingPrice');
Route::post('/confirmHandInStatus','DeadStockController@updateHandInConfimed');
//-------------------route added by red----------------------------
Route::get('/deadstocksale','DeadStockController@deadstocksale');
Route::get('/getSalesDeadStockNum','DeadStockController@getSalesDeadStockNumber');
Route::get('/showItemInfodead/{itemid}/{storeval}','DeadStockController@showItemInfodead');
Route::delete('/saleUOMSdead/{id}','DeadStockController@saleUOMSdead');
Route::post('/deadstocksavesale','DeadStockController@deadstocksavesale');
Route::get('/deadstocksalelist','DeadStockController@deadstocksalelist');
Route::get('/deadshowSale/{id}','DeadStockController@deadshowSale');
Route::get('/deadsalechildsalelist/{id}','DeadStockController@deadsalechildsalelist');
Route::get('/deadshowItemInfo/{nm}/{storeid}','DeadStockController@deadshowItemInfo');
Route::delete('/deadgetsaleUOMAmount/{id}/{nid}','DeadStockController@getConversionAmount');
Route::post('/deadsavesaleitem','DeadStockController@deadsavesaleitem');
Route::post('/deadsavesaleitempen','DeadStockController@deadsavesaleitempen');
Route::get('/deadshowsaleItem/{id}','DeadStockController@deadshowsaleItem');
Route::delete('/deadsaleholddelete/{id}','DeadStockController@deadsaleholddelete');
Route::delete('/deadcheckedsale/{id}','DeadStockController@deadcheckedsale');
Route::post('/confirmpullout','DeadStockController@confirmPullOut');

Route::delete('/getItemsByDsStore','DeadStockController@getItemsByDsStore');
Route::delete('/getItemsByStore/{sid}','DeadStockController@getItemsByStore');
Route::post('syncDynamicTableds','DeadStockController@syncDynamicTable');
Route::post('syncDynamicTabledspo','DeadStockController@syncDynamicTablepo');

Route::get('/dspo/{id}','DsReportController@index');
Route::get('/dshi/{id}','DsReportController@indexhi');

Route::get('/dsgenpo','DsPoHiReportController@dspoReport');
Route::delete('/dspogenreport/{from}/{to}/{store}/{paymenttype}/{group}/{potype}','DsPoHiReportController@DSPOReportCon');

Route::get('/dsgenhi','DsPoHiReportController@dshiReport');
Route::delete('/dshigenreport/{from}/{to}/{store}/{paymenttype}/{hitype}','DsPoHiReportController@DSHIReportCon');
//----------------End of route added by red-------------------------

//---------------Start DS StockIN-----------------------------
Route::get('/dstockin','DStockInController@index');
Route::post('/getDStockInData/{fy}','DStockInController@getDStockInData');
Route::post('/countDStockInStatus','DStockInController@countDStockInStatus');
Route::post('/calcDSRemBalance','DStockInController@calcDSRemBalance');
Route::post('/saveDStockIn','DStockInController@store');
Route::post('/fetchDStockInData','DStockInController@fetchDStockInData');
Route::delete('/getDStockInDetailData/{id}','DStockInController@getDStockInDetailData');
Route::post('/voidDStockInData','DStockInController@voidDStockInData');
Route::post('/undoVoidDStockIn','DStockInController@undoVoidDStockIn');
Route::post('dstockInForwardAction','DStockInController@dstockInForwardAction');
Route::post('dstockInBackwardAction','DStockInController@dstockInBackwardAction');
//--------------End DS StockIN-------------------------------

//---------------Start DS StockOUT-----------------------------
Route::get('/dstockout','DStockOutController@index');
Route::post('/getDStockOutData/{fy}','DStockOutController@getDStockOutData');
Route::post('/countDStockOutStatus','DStockOutController@countDStockOutStatus');
Route::post('/calcDStockOutRemBalance','DStockOutController@calcDStockOutRemBalance');
Route::post('/saveDStockOut','DStockOutController@store');
Route::post('/fetchDStockOutData','DStockOutController@fetchDStockOutData');
Route::delete('/getDStockOutDetailData/{id}','DStockOutController@getDStockOutDetailData');
Route::post('/voidDStockOutData','DStockOutController@voidDStockOutData');
Route::post('/undoVoidDStockOut','DStockOutController@undoVoidDStockOut');
Route::post('dstockOutForwardAction','DStockOutController@dstockOutForwardAction');
Route::post('dstockOutBackwardAction','DStockOutController@dstockOutBackwardAction');
//---------------End DS StockOUT-----------------------------

//---------------Start DS Balance-----------------------------
Route::get('/dstockbalance','DSBalanceController@index');
Route::post('/getDSBalanceData','DSBalanceController@getDSBalanceData');
Route::post('/showDStockDetail/{id}','DSBalanceController@showDStockDetail');
Route::post('/showAllocationData','DSBalanceController@showAllocationData');
Route::post('/updateItemPrice','DSBalanceController@updateItemPrice');
Route::get('/showItemData/{id}','DSBalanceController@showItemData');
//---------------End DS Balance-----------------------------

//---------------Ending Controller Starts------------------------
Route::get('/ending','EndingController@index');
Route::post('saveend','EndingController@store');
Route::delete('/endingDataApp','EndingController@showEndingData');
Route::get('/endingedit/{id}','EndingController@editEnding');
Route::post('/startEndingCount','EndingController@startEndingCountingCon');
Route::get('/showEndingData/{id}','EndingController@showEndingHeader');
Route::get('/showResEndingData/{id}','EndingController@startResumeEndingCountingCon');
Route::delete('/showDetailEnding/{id}','EndingController@showEndingDetailData');
Route::get('updateEndingUp/{id}/{data}','EndingController@unitcostEndingUpdate');
Route::get('updateEndingQ/{id}/{data}','EndingController@quantityEndingUpdate');
Route::post('/doneEndCount','EndingController@countEndDone');
Route::post('/verifyEndCount','EndingController@countEndVerify');
Route::post('/postEndCount','EndingController@countEndPost');
Route::post('syncEndItem','EndingController@syncBgEndItems');
Route::post('/commentEndCount','EndingController@countEndComment');
Route::get('/showSerialNumberEnding/{nm}','EndingController@showSerialNumberConEnding');
Route::get('/showSerialNmEnding/{id}/{nid}','EndingController@showSerialNumbersEnding');
Route::post('addSerialnumbersEnding','EndingController@addSerialnumberConEnding');
Route::get('/showEndData/{id}','EndingController@showEndHeader');
Route::delete('/showDetailEndPosted/{id}','EndingController@showEndingDetailPostedData');

Route::delete('/showEndingDataFy/{fy}','EndingController@showEndingDataFy');
//-----------------Ending controller ends-------------------

//-------------Ds Begining route starts-------------
Route::get('/dsbegining','DsBeginingController@index');
Route::delete('/dsbeginingDataApp','DsBeginingController@showBeginingData');
Route::get('/getdsbgnumber','DsBeginingController@getBgNumber');
Route::post('dssavebg','DsBeginingController@store');
Route::get('/dsbeginingedit/{id}','DsBeginingController@editBegining');
Route::post('/dsstartCount','DsBeginingController@startCountingCon');
Route::get('/dsshowBgData/{id}','DsBeginingController@showBgHeader');
Route::delete('/dsshowDetailBg/{id}','DsBeginingController@showBeginingDetailData');
Route::post('dssyncItem','DsBeginingController@syncBgItems');
Route::get('dsupdateQ/{id}/{data}','DsBeginingController@quantityUpdate');
Route::get('dsupdateUp/{id}/{data}','DsBeginingController@unitcostUpdate');
Route::post('/dsdoneCount','DsBeginingController@countDone');
Route::post('/dsverifyCount','DsBeginingController@countVerify');
Route::post('/dscommentCount','DsBeginingController@countComment');
Route::post('/dspostCount','DsBeginingController@countPost');
Route::delete('/dsshowDetailBgPosted/{id}','DsBeginingController@showBeginingDetailPostedData');
Route::delete('/dsshowAdjData/{id}','DsBeginingController@showAdjustmentData');
Route::post('dssyncCost','DsBeginingController@syncBgCost');
Route::get('/dsshowBgItemInfo/{nm}/{strid}/{headerid}','DsBeginingController@showBgItemInfoCon');
Route::post('/dspostSingleItem','DsBeginingController@postItem');
Route::get('/dseditPostedItem/{id}','DsBeginingController@editSingleItem');
Route::post('/dseditPostedSingleItem','DsBeginingController@editPostedSingleItem');
Route::post('/dsdeletePostedItem','DsBeginingController@deletePostedSingleItem');

Route::get('/dsshowSerialNumberBg/{nm}','DsBeginingController@showSerialNumberConBg');
Route::post('dsaddSerialnumbersBg','DsBeginingController@addSerialnumberConBg');
Route::delete('/dsshowModels/{nm}','DsBeginingController@showModelsCon');
Route::get('/dsshowSerialNmBg/{id}/{nid}/{trtype}','DsBeginingController@showSerialNumbersBg');
Route::get('/dsserialnumbereditBg/{id}','DsBeginingController@editSerialNumberConBg');
Route::delete('/dsserialdeleteBg/{id}', 'DsBeginingController@deleteSerialNumBg');

Route::delete('/dsshowBeginingDataFy/{fy}', 'DsBeginingController@showBeginingDataFy');
//--------------Ds Begining route ends----------

//---------------INVENTORY ENDED-------------------

//---------------Start Logistic--------------------

//---------------Start Dispatch--------------------
Route::get('/dispatch','DispatchController@index');
Route::delete('/getDispatchData/{fy}','DispatchController@getDispatchData');
Route::post('/calcRemTransfer','DispatchController@calcRemTransfer');
Route::post('/calcRemSales','DispatchController@calcRemSales');
Route::post('/saveDispatchTransfer','DispatchController@store');
Route::post('/fetchTransferDispData','DispatchController@fetchTransferDispData');
Route::delete('/getDispatchDetailData/{id}','DispatchController@getDispatchDetailData');
Route::post('/verifyTransferDispatch','DispatchController@verifyTransferDispatch');
Route::post('/BacktoTrnPendingDispatch','DispatchController@BacktoTrnPendingDispatch');
Route::post('/approveTransferDispatch','DispatchController@approveTransferDispatch');
Route::post('/voidTrnDispatchData','DispatchController@voidTrnDispatchData');
Route::post('/undoVoidTrnDispatchData','DispatchController@undoVoidTrnDispatchData');
Route::post('/pendingTransferDispatch','DispatchController@pendingTransferDispatch');
Route::post('backToDraftTrnDispatch','DispatchController@backToDraftTrnDispatch');
Route::post('/receiveTransferDispatch','DispatchController@receiveTransferDispatch');
Route::get('/disptr/{id}','DispatchController@disptr');
Route::get('/showDisData/{id}/{dtype}','DispatchController@showDisData');
Route::delete('/showSalesDetailData/{id}','DispatchController@showSalesDetailData');

Route::post('/countDispatchStatus','DispatchController@countDispatchStatus');
Route::post('dispatchForwardAction','DispatchController@dispatchForwardAction');
Route::post('dispatchBackwardAction','DispatchController@dispatchBackwardAction');
//---------------End Dispatch--------------------
//---------------End Logistic--------------------

//---------------Start DO--------------------
Route::get('/deliveryorder','DeliveryOrderController@index');
Route::post('/showDOData/{fy}','DeliveryOrderController@showDOData');
Route::post('/fetchReferenceDoc','DeliveryOrderController@fetchReferenceDoc');
Route::post('/fetchReferenceData','DeliveryOrderController@fetchReferenceData');
Route::post('/fetchDOItemInfo','DeliveryOrderController@fetchDOItemInfo');
Route::post('/calcDOBalance','DeliveryOrderController@calcDOBalance');
Route::post('/getDOStoreBalance','DeliveryOrderController@getDOStoreBalance');
Route::post('/fetchLastPrice','DeliveryOrderController@fetchLastPrice');

Route::post('saveDeliveryOrder','DeliveryOrderController@store');
Route::get('/getDOData/{id}','DeliveryOrderController@getDOData');
Route::post('/showDODetailData/{id}','DeliveryOrderController@showDODetailData');
Route::post('voidDeliveryOrder','DeliveryOrderController@voidDeliveryOrder');
Route::post('undoVoidDeliveryOrder','DeliveryOrderController@undoVoidDeliveryOrder');
Route::post('doForwardAction','DeliveryOrderController@doForwardAction');
Route::post('doBackwardAction','DeliveryOrderController@doBackwardAction');

Route::post('/fetchDODoc','DeliveryOrderController@fetchDODoc');
Route::post('/uploadDODocument','DeliveryOrderController@uploadDODocument');
Route::post('/showDODocument/{recid}','DeliveryOrderController@showDODocument');

Route::post('/countDOStatus','DeliveryOrderController@countDOStatus');

Route::post('getBatchAndSerialIssued','DeliveryOrderController@getBatchAndSerialIssued');
Route::post('/getBatchQuantity','DeliveryOrderController@getBatchQuantity');
Route::post('issueBatchAndSerial','DeliveryOrderController@issueBatchAndSerial');

Route::post('getItemBactchDataIssue','DeliveryOrderController@getItemBactchDataIssue');
Route::post('getItemSerialDataIssue','DeliveryOrderController@getItemSerialDataIssue');

Route::get('/doatt/{id}/{type}','DeliveryOrderController@doattachment');
//---------------End DO--------------------

//---------------Start finance closing------------------
Route::get('/closing','ClosingController@index');
Route::delete('/closinglist/{fy}','ClosingController@closinglistCon');
Route::delete('/showMrcList/{nm}','ClosingController@showMrcListCon');
Route::get('/showallpr/{mrc}/{pid}','ClosingController@showAllPrices');
Route::post('/getposdata','ClosingController@getposdatacon');
Route::post('/getrevenues','ClosingController@getrevenuescon');
Route::delete('/showfiscash/{posid}/{stdate}/{endate}','ClosingController@showfiscash');
Route::delete('/showfiscredit/{posid}/{stdate}/{endate}','ClosingController@showfiscredit');
Route::delete('/showcashmanual/{posid}/{stdate}/{endate}','ClosingController@showcashmanual');
Route::delete('/showcreditmanual/{posid}/{stdate}/{endate}','ClosingController@showcreditmanual');
Route::delete('/showsettincdata/{posid}/{stdate}/{endate}','ClosingController@showsettincdata');
Route::post('/bankdetinfo','ClosingController@bankdetinfo');
Route::post('saveIncome','ClosingController@store');
Route::post('/ZnumVal','ClosingController@ZnumVal');
Route::post('/SlipNumVal','ClosingController@SlipNumVal');
Route::get('/showclosingdata/{id}','ClosingController@showclosingdata');
Route::get('/downloadzdoc/{id}/{file}','ClosingController@downloadzdoc');
Route::get('/downloadsldoc/{id}/{file}','ClosingController@downloadsldoc');
Route::delete('/mrcdetaildata/{id}','ClosingController@mrcdetaildata');
Route::delete('/bankdetaildata/{id}','ClosingController@bankdetaildata');
Route::post('/verfyinc','ClosingController@verfyinc');
Route::post('/pendinginc','ClosingController@pendinginc');
Route::post('/confirminc','ClosingController@confirminc');
Route::post('/voidincfollowup','ClosingController@voidincfollowup');
Route::post('/undovoidfollowup','ClosingController@undovoidfollowup');
Route::get('/incatt/{id}','ClosingController@IncomeAttachment');

Route::get('/bankrep','ClosingController@indexrep');//bank report index
Route::post('/bankreplist/{from}/{to}','ClosingController@bankreplist');//bank report data
//---------------End finance closing--------------------

//---------------Start Settlement-----------------------
Route::get('/settlement','SettlementController@index');
Route::delete('/settlementList/{fy}','SettlementController@settlementListCon');
Route::delete('/salessettlementlist/{fy}','SettlementController@salesSettlementListCon');
Route::get('/showCreditSales/{cid}/{sid}/{fiscalyr}','SettlementController@showCreditSalesCon');
Route::get('/showallcreditsl/{fy}','SettlementController@totalcreditsales');
Route::get('/showallcreditpr','SettlementController@totalcreditpurchase');
Route::delete('/showDetailCreditSales/{id}','SettlementController@showDetailCreditSalesCon');
Route::post('settleSales','SettlementController@settleSalesCon');
Route::post('settleSalesupd','SettlementController@settleSalesupdCon');
Route::post('voidSettlement','SettlementController@voidSettlementCon');
Route::delete('/showSettledList/{id}','SettlementController@showSettledListCon');
Route::get('/getSettlementEdit/{id}','SettlementController@getSettlementCon');
Route::delete('/showDetailTransaction/{id}','SettlementController@showDetailTransactionCon');
Route::get('/getSettlementSales/{id}','SettlementController@getSettlementSalesCon');
Route::post('/getcreditcustomer/{id}','SettlementController@getCreditCustomers');
Route::post('/getfsnumber/{id}/{cusid}','SettlementController@getSalesDocNumber');
Route::get('/showSettlementInfo/{id}/{sid}','SettlementController@showSettlementInfoCon');
Route::post('saveSettlement','SettlementController@store');
Route::get('/salessettedit/{id}','SettlementController@editSettlements');
Route::get('/showdocinfos/{pos}/{cus}','SettlementController@showdocinfos');
Route::delete('/showdocinfodata/{pos}/{cus}','SettlementController@showDocinformations');
Route::get('/showsettlementrec/{id}','SettlementController@showsettlementrec');
Route::delete('/showdetailtransactions/{id}','SettlementController@showdetailtransactions');
Route::post('/verifyStatus','SettlementController@updateVerified');
Route::post('/pendingsettStatus','SettlementController@updateSettPending');
Route::post('/confirmSettStatus','SettlementController@updateSettConfirmed');
Route::post('/voidSett','SettlementController@settlementVoid');
Route::post('/undovoidSett','SettlementController@undoSettlement');
Route::get('/showcrsales/{fyear}','SettlementController@showcreditsalesett');
Route::get('/showcrsalescus/{cus}/{fyear}','SettlementController@showcreditsalecussett');
Route::delete('/showcussett/{id}','SettlementController@showcustomersettlement');
Route::get('/settatt/{id}','SettlementController@Settlementattachment');
Route::get('/showsalesinfo/{vnum}/{stid}','SettlementController@showsalesinfo');
Route::delete('/showcrvdetaildata/{vnum}/{stid}','SettlementController@showcrvdetaildata');
Route::post('/slipnumVal','SettlementController@slipnumVal');
//---------------End Settlement------------------

//-----------Start Inventory Note-----------
Route::get('/salereport/{id}','ReportController@index');
Route::get('/test','ReportController@tt');

Route::get('/grv/{id}','GRVController@index');
Route::get('/grv_batch/{id}','GRVController@grvBatch');
Route::get('/grv_prd/{id}','GRVController@grvprd');
Route::get('/grvComm/{id}','GRVController@grvComm');
Route::get('/req/{id}','ReqController@index');
Route::get('/reqcomm/{id}','ReqController@reqcomm');
Route::get('/dispcomm/{id}','ReqController@dispcomm');
Route::get('/rref/{id}','ReqController@reqref');
Route::get('/tr/{id}','TrController@index');
Route::get('/tref/{id}','TrController@transferref');
Route::get('/iss/{id}','IssController@index');
Route::get('/isstr/{id}','TrIssueController@index');
Route::get('/adj/{id}','AdjController@index');
Route::get('/bg/{id}','BgController@index');
Route::get('/bgp/{id}','BgPostedController@index');

Route::get('/dsbg/{id}','BgController@indexds');
Route::get('/dsbgp/{id}','BgPostedController@indexds');

Route::get('/en/{id}','BgController@indexen');
Route::get('/enp/{id}','BgPostedController@indexen');


Route::post('balance','StoreBalanceReportController@pdfStoreBalance');
Route::post('balances/{fr}/{tr}/{storeval}/{fiscalyears}','StoreBalanceReportController@pdfStoreBalances');//-----------------1
Route::post('valuereports/{fr}/{tr}/{storeval}/{fiscalyears}','InventoryValueController@valueReport');//------------3
Route::post('/getItemsBySelectedStore/{sid}/{fy}','StoreBalanceReportController@getItemsBySelectedStore');
Route::post('/getStoreBySelectedFyear/{fy}','StoreBalanceReportController@getStoreBySelectedFyear');
//-----------End Inventory Note---------

//-----------Start Report UI------------
Route::get('/movementui','StoreMovementController@index');
Route::post('movement/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}','StoreMovementController@pdfFiless');//------------2
Route::post('itemmovementreport','StoreMovementController@pdfFiless')->name('itemmovementreport');

Route::post('fetchMovementRep','StoreMovementController@fetchMovementRep');

Route::get('/balanceui','StoreBalanceReportController@index');
Route::get('/value','InventoryValueController@index');


Route::get('/dsmovement','DsStoreMovementController@index');
Route::post('dsmovementshow/{fr}/{tr}/{storeval}/{fyear}/{trtype}','DsStoreMovementController@pdfFiless');//-------------------4
Route::post('/getDsItemsBySelectedStore/{sid}/{fyear}','DsStoreMovementController@getDsItemsBySelectedStore');
Route::post('fetchDSMovementRep','DsStoreMovementController@fetchDSMovementRep');
Route::post('/getDSStoreBySelectedFyear/{fy}','DsStoreMovementController@getDSStoreBySelectedFyear');

Route::get('/dsbalance','DsStoreBalanceReportController@index');
Route::post('fetchDSBalanceRep','DsStoreBalanceReportController@fetchDSBalanceRep');
Route::post('dsbalances/{fr}/{tr}/{storeval}','DsStoreBalanceReportController@pdfStoreBalances');//-------------5

Route::get('/dsvalue','DsInventoryValueController@index');
Route::post('dsvaluereports/{fr}/{tr}/{storeval}','DsInventoryValueController@valueReport');//---------------6
//-----------End Report UI--------------

//-------------Purchase Report-----------------
Route::get('/purchaseuitest','PurchaseController@PurchaseReportContest');
Route::get('/purchaseui','PurchaseController@purchaseReport');
Route::get('/purchasebysupplierui','PurchaseController@purchasebySuppReport');
Route::get('/purchasebyitemui','PurchaseController@purchasebyItemReport');
Route::get('/purchasedetailui','PurchaseController@detailPurchase');
Route::post('/purchasereport/{from}/{to}/{store}/{paymenttype}','PurchaseController@PurchaseReportCon');
Route::post('/purchasebysupplier/{from}/{to}/{store}/{paymenttype}','PurchaseController@PurchaseBySupplier');//------------------7
Route::post('/purchasebyitem/{from}/{to}/{store}/{paymenttype}','PurchaseController@PurchasebyItem');
Route::get('/purchasedetail/{from}/{to}/{store}/{paymenttype}/{itemgroup}','PurchaseController@PurchaseDetailCon');
//-------------End Purchase Report----------------

//-------------Reorder Report-----------------
Route::get('/reorder','ReorderReportController@index');
Route::delete('/reorderrep','ReorderReportController@reorderrep');
//-------------End Reorder Report-----------------

//-----------Start PL report----------------
Route::get('/plreport','ProfitLossController@index');
Route::get('/plreportsum','ProfitLossController@indexsum');
Route::get('/plreportitm','ProfitLossController@indexitm');
Route::get('/plreportcus','ProfitLossController@indexcus');
Route::delete('/getSalesStore/{fy}','ProfitLossController@getSalesStore');
Route::delete('/getItemsBySelectedStorePl/{sid}/{fy}','ProfitLossController@getItemsBySelectedStorePl');
Route::delete('/getCusBySelectedStorePl/{sid}/{fy}','ProfitLossController@getCusBySelectedStorePl');
Route::post('plreportbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','ProfitLossController@plreportcon');
Route::post('plreporsumtbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','ProfitLossController@plreportconsum');
Route::post('plreporitmtbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','ProfitLossController@plreportconitm');
Route::post('plreportcustbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','ProfitLossController@plreportconcus');
Route::post('plreporsumtblch/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}','ProfitLossController@plreportconsumch');
//-----------End PL report------------------

//----------Start Rank report----------------------
Route::get('/itemrank','RankController@index');
Route::get('/cusrank','RankController@indexrcus');
Route::post('itemranktbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{rval}/{sval}/{nitm}','RankController@itemrankreportcon');
Route::post('cusranktbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{rval}/{sval}/{nitm}','RankController@cusrankreportcon');
//----------End Rank report-----------------------

//---------Start FSN report------------------------
Route::get('/fsn','FSNController@index');
Route::post('fsnreport/{fr}/{tr}/{storeval}/{fiscalyears}','FSNController@fsnReportCon');
Route::delete('/getItemsBySelectedStoreFsn/{sid}/{fy}','FSNController@getItemsBySelectedStoreFsn');
Route::delete('/getStoreBySelectedFyearFsn/{fy}','FSNController@getStoreBySelectedFyearFsn');
//--------End FSN report--------------------------

//----------Start DS PL report---------------------
Route::get('/dsplreport','DSProfitController@index');
Route::get('/dsplreportsum','DSProfitController@indexdssum');
Route::get('/dsplreportcus','DSProfitController@indexdscus');
Route::get('/dsplreportitm','DSProfitController@indexdsitm');
Route::delete('/getdspostore/{fy}','DSProfitController@getdspostore');
Route::delete('/getDsCusBySelectedStorePl/{sid}/{fy}','DSProfitController@getDSCusBySelectedStorePl');
Route::delete('/getDSItemsBySelectedStorePl/{sid}/{fy}','DSProfitController@getDSItemsBySelectedStorePl');
Route::post('dsplreportbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','DSProfitController@dsplreportcon');
Route::post('dsplreporsumtbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','DSProfitController@dsplreportconsum');
Route::post('dsplreportcustbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','DSProfitController@dsplreportconcus');
Route::post('dsplreporitmtbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{pltype}','DSProfitController@dsplreportconitm');
//----------End DS PL report-----------------------

//-----------Start DS FSN report-------------------
Route::get('/dsfsn','DSFSNController@index');
Route::post('dsfsnreport/{fr}/{tr}/{storeval}/{fiscalyears}','DSFSNController@dsfsnReportCon');
Route::delete('/dsgetItemsBySelectedStoreFsn/{sid}/{fy}','DSFSNController@dsgetItemsBySelectedStoreFsn');
Route::delete('/dsgetStoreBySelectedFyearFsn/{fy}','DSFSNController@dsgetStoreBySelectedFyearFsn');
//-----------Start DS FSN report-------------------

//-----------Start DS Rank report------------------
Route::get('/dsitemrank','DSRankController@index');
Route::get('/dscusrank','DSRankController@indexdscusrank');
Route::post('dsitemranktbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{rval}/{sval}/{nitm}','DSRankController@dsitemrankreportcon');
Route::post('dscusranktbl/{fr}/{tr}/{storeval}/{fiscalyears}/{trtype}/{ptype}/{rval}/{sval}/{nitm}','DSRankController@dscusrankreportcon');
//-----------End DS Rank report--------------------

//----------Start Custom report--------------------
Route::get('/custom','CustomReportController@index');
Route::post('custdata/{fr}/{tr}/{storeval}','CustomReportController@custdata');

Route::get('/prcustom','CustomReportController@prindex');
Route::post('prdata/{fr}/{tr}/{storeval}','CustomReportController@suppdata');
//----------End Custom report---------------------

//----------Start User---------------------
Route::get('/user','UserController@index');
Route::get('/getUserNumber','UserController@getUserNumbers');
Route::post('/saveUsers','UserController@store');
Route::get('/userdata','UserController@showUserData');
Route::delete('/getRec/{id}','UserController@getReceivingStore');
Route::delete('/getIssue/{id}','UserController@getIssueStore');
Route::delete('/getApprover/{id}','UserController@getApproverStore');
Route::delete('/getTransferRec/{id}','UserController@getTransferReceiveStore');
Route::delete('/getSales/{id}','UserController@getSalesStore');
Route::delete('/getStoreB/{id}','UserController@getStoreBalance');
Route::delete('/getStoreR/{id}','UserController@getReqStore');
Route::delete('/getStoreTrS/{id}','UserController@getTrSrcStore');
Route::delete('/getStoreTrD/{id}','UserController@getTrDesStore');
Route::delete('/getStoreAd/{id}','UserController@getAdjustmentStore');
Route::delete('/getStoreBeg/{id}','UserController@getBeginningStore');
Route::delete('/getSalesRep/{id}','UserController@getSalesRepStore');
Route::delete('/getPurRep/{id}','UserController@getPurRepStore');
Route::delete('/getInvRep/{id}','UserController@getInvRepStore');
Route::delete('/getFinRep/{id}','UserController@getFinRepStore');
Route::delete('/getMrcs/{id}','UserController@getMrcNumber');
Route::delete('/getProforma/{id}','UserController@getProformaNumber');
Route::get('/useredit/{id}','UserController@editUserData');
Route::delete('/showSalesStores/{id}','UserController@showSalesStoreData');
Route::delete('/showProformaStores/{id}','UserController@showProformaStores');
Route::delete('/showMrcdata/{id}','UserController@showUserMrcData');
Route::delete('/showRecData/{id}','UserController@showReceivingStoreData');
Route::delete('/showIssueStore/{id}','UserController@showIssueStoreData');
Route::delete('/showApproverData/{id}','UserController@showApproverStoreData');
Route::post('/resetPassW','UserController@ResetUserPassword');
// added route
Route::get('/getmrcstores','UserController@getmrcstores');
Route::get('/getmrcassignedtousers/{id}','UserController@getmrcassignedtousers');
Route::get('/getstoresmrc/{id}','UserController@getstoresmrc');
Route::get('/getstoresmrcft/{id}','UserController@getstoresmrcft');
Route::get('/getAssignedMrc/{storeid}/{userid}','UserController@getAssignedMrc');
Route::get('/getAssignedMrcFt/{storeid}/{userid}','UserController@getAssignedMrcFt');

Route::delete('/getFitness/{id}','UserController@getFitnessPos');

// roles and permission route
Route::get('/role','RoleController@index');
Route::delete('/rolelist','RoleController@getRoleList');
Route::put('/updaterole/{id}','RoleController@update');
Route::get('/editrole/{id}','RoleController@edit');
Route::delete('/getPermission','RoleController@getPermission');
Route::delete('/deleterole/{id}','RoleController@deleterole');
// end of role and permission

//start profile route
Route::get('/profile','ProfileController@index');
Route::post('/changepassword','ProfileController@store');
Route::post('/changepasswordefault','ProfileController@changepasswordefault');
Route::post('/userinfoupdate','ProfileController@userinfoupdate');
//end profile route

//----------Start Setting ----------------
Route::get('/setting','SettingController@index');
Route::delete('/showsettingmrc','SettingController@showCompMrcData');
Route::post('/savecompanymrc','SettingController@storeCompanyMRC');
Route::get('/mrcupdatecompany/{id}','SettingController@updateCustomerMRC');
Route::delete('/mrccompanydelete/{id}', 'SettingController@deleteCompanyMRC');
Route::post('savesetting','SettingController@store');
Route::get('getCompLogo','SettingController@getlogo');

Route::delete('/showfiscalperiods','SettingController@showFiscalYearPeriods');
Route::post('changeFiscalYear','SettingController@changeFiscalYear');

Route::get('storewithmrcset','SettingController@storewithmrcset');
Route::get('manualstore','SettingController@manualstore');
Route::post('savepos','SettingController@savepos');
Route::post('savemanualpos','SettingController@savemanualpos');
Route::get('/getmrcwithstore/{id}','SettingController@getmrcwithstore');
Route::get('/updatefsnumber/{id}','SettingController@updatefsnumber');
Route::get('/deletefsnumber/{id}','SettingController@deletefsnumber');
Route::get('/editmanualnumber/{id}','SettingController@editmanualnumber');
Route::get('/deletemanulnumber/{id}','SettingController@deletemanulnumber');

//----------End Setting--------------------
});
