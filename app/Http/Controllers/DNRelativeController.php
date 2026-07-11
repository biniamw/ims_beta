<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DN_Patient;
use App\Models\DN_Relative;
use App\Models\employe;
use App\Models\actions;
use Illuminate\Http\Request;

use App\Http\Requests\RelativesSaveRequest;
use Carbon\Carbon;

class DNRelativeController extends Controller
{
    function searchRelative(Request $request)
    {
        $keyword = $request->search_relative;

        $patients = DN_Patient::where('first_name', 'LIKE', "%$keyword%")
            ->orWhere('phone_no1', 'LIKE', "%$keyword%")
            ->orWhere('phone_no2', 'LIKE', "%$keyword%")
            ->get();

        $employees = employe::where('Name', 'LIKE', "%$keyword%")
            ->orWhere('Mobile', 'LIKE', "%$keyword%")
            ->get();

        $result = [];

        if (count($patients) > 0) {
            foreach ($patients as $ptItem) {
                array_push($result, [
                    'type' => 'patient',
                    'id' => $ptItem->id,
                    'label' => $ptItem->first_name . ' ' . $ptItem->middle_name . ' ' . $ptItem->last_name,
                ]);
            }
        }

        if (count($employees) > 0) {
            foreach ($employees as $empItem) {
                array_push($result, [
                    'type' => 'employee',
                    'id' => $empItem->id,
                    'label' => $empItem->Name,
                ]);
            }
        }

        // response
        return response()->json($result);

    }

    public function saveRelatives(RelativesSaveRequest $request, $id)
    {

        foreach ($request->rel_type as $key => $value) {

            $relative = DN_Relative::updateOrCreate(
                ['id' => $request->ptRelativeID[$key]],
                [
                    'patient_id' => $id,
                    'relative_id' => $request->rel_id[$key],
                    'type' => $request->rel_type[$key],
                    'relation' => $request->rel_relation[$key],
                    'status' => config('dn_constants.active_relative_status'),
                ]
            );
            // --
            if ($request->ptRelativeID[$key]) {
                // update action log
                $findid = $relative->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "relative", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            } else {
                // save action log
                $findid = $relative->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "relative", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

        }

        $relatives = DN_Relative::where('patient_id', '=', $id)->get();
        $rels = [];
        foreach ($relatives as $rel) {
            $pers = DN_Relative::person($rel->relative_id, $rel->type);
            $rel['person'] = $pers;
            array_push($rels, $rel);
        }

        // response content
        $result['success'] = true;
        $result['relatives'] = $rels;
        $result['status'] = "Patient relative saved successfully";

        return response()->json($result);
    }
    public function getRelatives(Request $request, $id)
    {
        $relatives = DN_Relative::where('patient_id', '=', $id)->get();
        $rels = [];
        foreach ($relatives as $rel) {
            $pers = DN_Relative::person($rel->relative_id, $rel->type);
            $rel['person'] = $pers;
            array_push($rels, $rel);
        }

        return response()->json([
            'success' => 200,
            'relatives' => $rels,
        ]);
    }
    public function getRelative(Request $request, $id)
    {
        $relative = DN_Relative::find($id);

        return response()->json([
            'success' => 200,
            'relative' => $relative,
            'actions' => $relative->actions(),
            'person' => DN_Relative::person($relative->relative_id, $relative->type),
        ]);
    }

    public function voidRelative(Request $request, $id)
    {
        $rel = DN_Relative::find($id);
        $rel->status = config('dn_constants.void_relative_status');
        $rel->save();

        // void action log
        $findid = $id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "relative", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);

        $relatives = DN_Relative::where('patient_id', '=', $rel->patient_id)
                                    ->where('status', '!=', config('dn_constants.void_relative_status'))
                                    ->get();
        $rels = [];
        foreach ($relatives as $rel) {
            $pers = DN_Relative::person($rel->relative_id, $rel->type);
            $rel['person'] = $pers;
            array_push($rels, $rel);
        }

        // response content
        $result['success'] = true;
        $result['relatives'] = $rels;
        $result['status'] = "Patient relative void successfully";

        return response()->json($result);
    }

}
