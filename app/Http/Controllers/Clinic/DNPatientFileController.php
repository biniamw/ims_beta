<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DN_PatientFile;
use App\Models\actions;
use App\Http\Requests\FileSaveRequest;
use Carbon\Carbon;

class DNPatientFileController extends Controller
{
    public function saveFile(FileSaveRequest $request, $id)
    {
        try {
            $pairs = [
                'patient_id' => $id,
                'description' => $request->file_description,
                'upload_date' => $request->upload_date,
            ];

            if ($request->patientFileID == 0) {
                $pairs['status'] = config('dn_constants.draft_file_status');
            }

            if ($request->file('file_attachment')) {
                // Define the upload path in the `public` folder
                $photoDestinationPath = public_path(config('dn_paths.file_attachment_path')); // 'public/'
                $photo = $request->file('file_attachment');
                // Ensure the folder exist
                if (!file_exists($photoDestinationPath)) {
                    mkdir($photoDestinationPath, 0755, true);
                }
                // Generate a unique file name
                $photo_filename = time() . '_' . $photo->getClientOriginalName();
                // Move the file to the public folder
                $photo->move($photoDestinationPath, $photo_filename);
                $photo_path = config('dn_paths.file_attachment_path') . '/' . $photo_filename;
                // save uploaded file path
                $pairs['path'] = $photo_path;
            }

            $rec = DN_PatientFile::updateOrCreate(['id' => $request->patientFileID], $pairs);

            // --
            if ($request->patientFileID) {
                // update action log
                $findid = $rec->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "file", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            } else {
                // save action log
                $findid = $rec->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "file", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

            $files = DN_PatientFile::where('patient_id', '=', $id)->orderBy('created_at', 'desc')->get();

            // response content
            $result['success'] = true;
            $result['files'] = $files;
            $result['status'] = "Patient file saved successfully";

            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }
    public function getFile(Request $request, $id)
    {
        $record = DN_PatientFile::find($id);

        return response()->json([
            'success' => 200,
            'file' => $record,
            'actions' => $record->actions(),
        ]);

    }

    public function verifyFile(Request $request, $id)
    {
        $rec = DN_PatientFile::find($id);
        $rec->status = config('dn_constants.verified_file_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "file", 'action' => "Verify", 'status' => "Verify", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        $files = DN_PatientFile::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();

        // response content
        $result['success'] = true;
        $result['files'] = $files;
        $result['status'] = "File Verified successfully";

        return response()->json($result);
    }

    public function voidFile(Request $request, $id)
    {
        $rec = DN_PatientFile::find($id);
        $rec->temp_status = $rec->status;
        $rec->status = config('dn_constants.void_file_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "file", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);

        $files = DN_PatientFile::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();

        // response content
        $result['success'] = true;
        $result['files'] = $files;
        $result['status'] = "File void successfully";

        return response()->json($result);
    }

    public function undoVoidFile(Request $request, $id)
    {
        $rec = DN_PatientFile::find($id);
        $rec->status = $rec->temp_status;
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "file", 'action' => "Undo Void", 'status' => "Undo Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        $files = DN_PatientFile::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();

        // response content
        $result['success'] = true;
        $result['files'] = $files;
        $result['status'] = "File Undo void successfully";

        return response()->json($result);
    }

    public function backToDraftFile(Request $request, $id)
    {
        $rec = DN_PatientFile::find($id);
        $rec->status = config('dn_constants.draft_file_status');
        $rec->save();

        // save action log
        $findid = $rec->id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "file", 'action' => "Back to Draft", 'status' => "Back to Draft", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);

        $files = DN_PatientFile::where('patient_id', '=', $rec->patient_id)->orderBy('created_at', 'desc')->get();

        // response content
        $result['success'] = true;
        $result['files'] = $files;
        $result['status'] = "File Back to Draft successfully";

        return response()->json($result);
    }

}
