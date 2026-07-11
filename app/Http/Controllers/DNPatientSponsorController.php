<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DN_Patient;
use App\Models\DN_PatientSponsor;
use App\Models\DN_Relative;
use App\Models\employe;
use App\Models\actions;
use Illuminate\Http\Request;

use App\Http\Requests\SponsorsSaveRequest;
use Carbon\Carbon;

class DNPatientSponsorController extends Controller
{
    public function saveSponsors(SponsorsSaveRequest $request, $id)
    {

        foreach ($request->spon_id as $key => $value) {

            $sponsor = DN_PatientSponsor::updateOrCreate(
                ['id' => $request->ptSponsorID[$key]],
                [
                    'patient_id' => $id,
                    'sponsored_id' => $request->spon_id[$key],
                    'status' => config('dn_constants.active_sponsor_status'),
                ]
            );
            // --
            if ($request->ptSponsorID[$key]) {
                // update action log
                $findid = $sponsor->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsor", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            } else {
                // save action log
                $findid = $sponsor->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsor", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

        }

        $sponsors = DN_PatientSponsor::where('patient_id', '=', $id)->get();
        $spons = [];
        foreach ($sponsors as $spon) {
            $spon['sponsored_customer'] = $spon->sponsored_customer;
            $spon['sponsored_customer']['sponsor_company'] = $spon->sponsored_customer->sponsor_company;
            array_push($spons, $spon);
        }

        // response content
        $result['success'] = true;
        $result['sponsors'] = $spons;
        $result['status'] = "Patient sponsor saved successfully";

        return response()->json($result);
    }
    public function getSponsors(Request $request, $id)
    {
        $sponsors = DN_PatientSponsor::where('patient_id', '=', $id)->get();
        $spons = [];
        foreach ($sponsors as $spon) {
            $spon['sponsored_customer'] = $spon->sponsored_customer;
            $spon['sponsored_customer']['sponsor_company'] = $spon->sponsored_customer->sponsor_company;
            array_push($spons, $spon);
        }

        return response()->json([
            'success' => 200,
            'sponsors' => $spons,
        ]);
    }
    public function getSponsor(Request $request, $id)
    {
        $sponsor = DN_PatientSponsor::find($id);
        $spon = $sponsor->toArray();
        $spon['sponsored_customer'] = $sponsor->sponsored_customer;
        $spon['sponsored_customer']['sponsor_company'] = $sponsor->sponsored_customer->sponsor_company;

        return response()->json([
            'success' => 200,
            'sponsor' => $spon,
            'actions' => $sponsor->actions(),
        ]);
    }

    public function voidSponsor(Request $request, $id)
    {
        $spon = DN_PatientSponsor::find($id);
        $spon->status = config('dn_constants.void_sponsor_status');
        $spon->save();

        // void action log
        $findid = $id;
        $userid = Auth()->user()->id;
        actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsor", 'action' => "Void", 'status' => "Void", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(), 'reason' => $request->reason]);

        $sponsors = DN_PatientSponsor::where('patient_id', '=', $spon->patient_id)
            ->where('status', '!=', config('dn_constants.void_sponsor_status'))
            ->get();
        $spons = [];
        foreach ($sponsors as $spo) {
            $spon = $spo->toArray();
            $spon['sponsored_customer'] = $spo->sponsored_customer;
            $spon['sponsored_customer']['sponsor_company'] = $spo->sponsored_customer->sponsor_company;
            array_push($spons, $spon);
        }

        // response content
        $result['success'] = true;
        $result['sponsors'] = $spons;
        $result['status'] = "Patient sponsor void successfully";

        return response()->json($result);
    }

}
