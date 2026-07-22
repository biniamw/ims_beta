<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Clinic\{TreatmentController,LaboratoryController,DNQueueController,RadiographyRequestController,
LabRequestController,DNAppointmentController,PrescriptionController,DNMedicalQuestionController};
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/debug-open', function (Illuminate\Http\Request $request) {
    return response()->json([
        'message' => 'This route is public, so we can see what is arriving.',
        'has_session_cookie' => $request->hasCookie('laravel_session'),
        'all_cookies' => $request->cookies->all(),
        'bearer_token_exists' => $request->bearerToken() ? 'Yes' : 'No',
        'origin_header' => $request->header('Origin'),
        'user_agent' => $request->userAgent(),

    ]);
});

// 1. Keep your existing user route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('treatments')->group(function () {
        Route::post('/save', [TreatmentController::class, 'saveTreatments'])->name('treatments.save');
        Route::get('/{appointmentId}', [TreatmentController::class, 'getTreatments'])->name('treatments.get');
        Route::get('/{appointmentId}/{type}', [TreatmentController::class, 'getTreatmentsByType'])->name('treatments.get-by-type');
        Route::delete('/{treatmentId}', [TreatmentController::class, 'deleteTreatment'])->name('treatments.delete');
        Route::post('/storechiefofcomplaint', [TreatmentController::class, 'storeChiefOfComplaint']);
        Route::put('/updatechiefofcomplaint/{id}', [TreatmentController::class, 'updateChiefOfComplaint']);
        Route::post('/batch-store-complaints', [TreatmentController::class, 'batchStoreComplaints']);
        Route::get('/chief-complaint/{id}/edit', [TreatmentController::class, 'edit']);
        Route::get('/chief-complaint/{id}/info', [TreatmentController::class, 'getLogInfo']);
        Route::get('/info/{id}', [TreatmentController::class, 'getLogInfo']);
        Route::delete('/void/{id}', [TreatmentController::class, 'voidRecord']);
        Route::post('/unvoid/{id}', [TreatmentController::class, 'unvoidRecord']);
        Route::get('/treatement_plan/{id}/edit', [TreatmentController::class, 'editTreatmentPlan']);
    });

    Route::post('/radiography/store', [RadiographyRequestController::class, 'storeOrUpdate']);
    Route::put('/radiography/update/{id}', [RadiographyRequestController::class, 'storeOrUpdate']);
    Route::get('/radiography/{appointmentId}', [RadiographyRequestController::class, 'getByAppointment'])->name('getradiography');
    Route::get('/getradiographysingle/{id}', [RadiographyRequestController::class, 'getradiogrpahy'])->name('singleradiography');
    Route::get('/request-radio-grapy/{id}', [RadiographyRequestController::class, 'requestRadiography'])->name('requestradiography');
    Route::get('/submit-radio-grapy/{id}', [RadiographyRequestController::class, 'submitRadiography'])->name('submitradiography');
    Route::get('/get-files', [RadiographyRequestController::class, 'getFilesList']);
    Route::get('/finish-radio-grapy/{id}', [RadiographyRequestController::class, 'finishRadiography'])->name('finishradiography');
    Route::get('/back-to-request-radio-grapy/{id}', [RadiographyRequestController::class, 'BackToRequest'])->name('backtorequest');
    Route::get('/back-to-draft-radio-grapy/{id}', [RadiographyRequestController::class, 'BackToDraft'])->name('backtodraft');
    Route::get('/void-radio-grapy/{id}', [RadiographyRequestController::class, 'VoidRadio'])->name('voidradio');
    Route::get('/undovoid-radio-grapy/{id}', [RadiographyRequestController::class, 'UndoVoidRadio'])->name('undovoidradio');
    Route::get('/back-to-finding-radio-grapy/{id}', [RadiographyRequestController::class, 'backtofinding'])->name('backtofinding');
    Route::get('/back-to-submit-radio-grapy/{id}', [RadiographyRequestController::class, 'backtosubmt'])->name('backtosubmt');
    Route::post('/radiography/analyze-ai', [RadiographyRequestController::class, 'analyzeImage'])->name('analyze-ai');
    Route::get('/submit-radio-grapy/{id}', [RadiographyRequestController::class, 'submitRadiography'])->name('submitradiography');
    Route::get('/call-radio-grapy/{id}', [RadiographyRequestController::class, 'callRadiography'])->name('callradiography');
    Route::get('/absent_on_call-radio-grapy/{id}', [RadiographyRequestController::class, 'absentOncallRadiography'])->name('oncallradiography');

    Route::get('/inchair-radio-grapy/{id}', [RadiographyRequestController::class, 'inChairRadiography'])->name('onchairadiography');
    Route::post('/laboratory/store', [LabRequestController::class, 'storeOrUpdate']);
    Route::put('/laboratory/update/{id}', [LabRequestController::class, 'storeOrUpdate']);
    // Ensure the name matches exactly what you call in the JS
    Route::get('/lab-requests/appointment/{appointmentId}', [LabRequestController::class, 'getByAppointment'])->name('lab.getByAppointment');
    Route::get('/single-laboratory/{id}', [LabRequestController::class, 'getSingleLaboratory'])->name('singlelaboratory'); // Match this exactly to the JS route() call
    Route::get('/request-laboratory/{id}', [LabRequestController::class, 'requestLaboratory'])->name('requestlaboratory');
    Route::get('/verify-laboratory/{id}', [LabRequestController::class, 'VerifyLaboratory'])->name('verifylaboratory');
    Route::get('/submit-laboratory/{id}', [LabRequestController::class, 'submitLaboratory'])->name('submitlaboratory');
    Route::get('/back-to-request-laboratory/{id}', [LabRequestController::class, 'BackToRequest'])->name('backtorequestlaboratory');
    Route::get('/back-to-request-submit/{id}', [LabRequestController::class, 'BackToSubmit'])->name('backtosubmitlaboratory');
    Route::get('/back-to-draft-laboratory/{id}', [LabRequestController::class, 'BackToDraft'])->name('backtodraftlaboratory');
    Route::get('/call-laboratory/{id}', [LabRequestController::class, 'callLaboratory'])->name('calllaboratory');
    Route::get('/absent-on-call-laboratory/{id}', [LabRequestController::class, 'absentOncallLaboratory'])->name('absentoncalllaboratory');
    Route::get('/appointment/details/{id}', [DNAppointmentController::class, 'getVitalSigns'])->name('appointment.getDetails');
    Route::get('/inchair-laboratory/{id}', [LabRequestController::class, 'inChairLaboratory'])->name('inchairlaboratory');
    Route::get('/complete-laboratory/{id}', [LabRequestController::class, 'completeLaboratory'])->name('completelaboratory');

    Route::get('/void-laboratory/{id}', [LabRequestController::class, 'VoidLaboratory'])->name('voidlaboratory');
    Route::get('/undovoid-laboratory/{id}', [LabRequestController::class, 'undoVoidLaboratory'])->name('undovoidlaboratory');
    Route::post('/lab-request/{id}/submit-date', [LabRequestController::class, 'updateSubmissionDate'])->name('lab.submit-date');

    Route::post('/check-duplicate-appointment', [DNAppointmentController::class, 'checkDuplicateAppointment'])->name('check-duplicate-appointment');
    Route::get('/lab-requests/{id}/details',[LabRequestController::class, 'getDetails'])->name('getdetails');

    // Grouping for better organization and prefixing
    Route::prefix('prescription-requests')->group(function () {
        // 1. Table Data: Get all for an appointment
        Route::get('/appointment/{appointmentId}', [PrescriptionController::class, 'getByAppointment'])->name('prescription.getByAppointment');
        // 2. View/Edit Data: Get single record info
        Route::get('/{id}', [PrescriptionController::class, 'show'])->name('prescription.show');
        // 3. The "Workhorse": Handles both Save and Update (Multiple Rows)
        Route::post('/sync/{appointmentId}', [PrescriptionController::class, 'syncByAppointment'])->name('prescription.sync');
        // 4. Workflow: Change Status (Draft -> Active)
        Route::post('/change-status', [PrescriptionController::class, 'changeStatus'])->name('prescription.changeStatus'); // 5. Cleanup: Delete a single record
        Route::delete('/delete/{id}', [PrescriptionController::class, 'destroy'])->name('prescription.delete');
        // 3. NEW: Get all specific medication items for a prescription (for the Detail DataTable)
        Route::get('/items/{prescriptionId}', [PrescriptionController::class, 'getItemsByPrescription'])->name('prescription.items');

    });
    Route::post('/request-triage/{id}', [DNAppointmentController::class, 'requestTriage'])->name('requesttriage');
    Route::get('/request-medquestionary/{id}', [DNAppointmentController::class, 'requestMedicalQuestionnaire'])->name('requestmedquestionary');
    // routes/api.php
    Route::get('/queue-data', [DNQueueController::class, 'getQueueData'])->name('api.queue.data');
    Route::get('/list-queue-data', [DNQueueController::class, 'getListQueueData'])->name('api.list-queue.data');

    Route::get('/patients/search', [DNAppointmentController::class, 'searchAjax'])->name('api.patients.search');
    // This results in the route: /api/spa-settings/questions/{spaId}

});

Route::get('spa-settings/questions/{appointmentId}/{membershipId}', [DNMedicalQuestionController::class, 'getMedicalQuestionnaireApi']);

Route::get('/laboratories/schema', [LabRequestController::class, 'getInvestigationsSchema'])
         ->name('api.laboratories.schema');


Route::get('/laboratories/print/{id}', [LabRequestController::class, 'Labprint'])->name('api.laboratories.print');
Route::get('prescription-requests/print/{id}', [PrescriptionController::class, 'print'])->name('prescription.print');
Route::get('/patient-queue-history', [DNQueueController::class, 'getPatientQueueHistoryData'])->name('api.patient-queue.history');
Route::get('/regitems/search', [DNAppointmentController::class, 'searchRegitems'])->name('api.regitems.search');
Route::post('/appointments/generate-case', [DNAppointmentController::class, 'generateCase'])->name('appointments.generate-case');
Route::get('/medications/search', [DNAppointmentController::class, 'searchMedications']);