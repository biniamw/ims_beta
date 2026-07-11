<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\actions;
use App\Models\DN_SponsorCompany;
use Illuminate\Http\Request;
use App\Http\Requests\SponsorCompanySaveRequest;
use Carbon\Carbon;

class DNSponsorCompanyController extends Controller
{
    public function sponsorCompanies(Request $request)
    {
        return view('registry.dn-sponsor-company');
    }
    public function listSponsorCompanies(Request $request)
    {
        $sponsorCompanies = DN_SponsorCompany::orderBy('created_at', 'DESC')->get();
        return datatables()->of($sponsorCompanies)->addIndexColumn()->toJson();
    }

    public function saveSponsorCompany(SponsorCompanySaveRequest $request)
    {
        try {
            $pairs = [
                'sponsor_type' => $request->sponsor_type,
                'company_name' => $request->company_name,
                'contract_no' => $request->contract_no,
                'contract_duration' => $request->contract_duration,
                'contract_start_date' => $request->contract_start_date,
                'contract_end_date' => $request->contract_end_date,
                'status' => $request->company_status,
            ];

            // if (!$request->sponsorCompanyID) {
            //     $pairs['contract_attachment'] = null;
            // }

            if ($request->file('contract_attachment')) {
                // Define the upload path in the `public` folder
                $photoDestinationPath = public_path(config('dn_paths.sponsor_contract_attachment_path')); // 'public/'
                $photo = $request->file('contract_attachment');
                // Ensure the folder exist
                if (!file_exists($photoDestinationPath)) {
                    mkdir($photoDestinationPath, 0755, true);
                }
                // Generate a unique file name
                $photo_filename = time() . '_' . $photo->getClientOriginalName();
                // Move the file to the public folder
                $photo->move($photoDestinationPath, $photo_filename);
                $photo_path = config('dn_paths.sponsor_contract_attachment_path') . '/' . $photo_filename;
                // save uploaded file path
                $pairs['contract_attachment'] = $photo_path;
            }
            // dd($pairs);
            $record = DN_SponsorCompany::updateOrCreate(['id' => $request->sponsorCompanyID], $pairs);

            if ($request->sponsorCompanyID) {
                // update action log
                $findid = $record->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsor_company", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            } else {
                // save action log
                $findid = $record->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsor_company", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

            // response content
            $result['success'] = true;
            $result['data'] = $record;
            $result['status'] = "Sponsor company saved successfully";

            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }

    public function getSponsorCompany(Request $request, $id)
    {
        $record = DN_SponsorCompany::find($id);

        return response()->json([
            'success' => 200,
            'sponsor_company' => $record,
            'sponsored_customers' => $record->sponsored_customers,
            'actions' => $record->actions(),
        ]);
    }

    public function getSponsorCompanies(Request $request, $id)
    {
        $spComps = DN_SponsorCompany::where('sponsor_type', '=', $id)
            ->where('status', '=', config('dn_constants.active_sponsor_company_status'))
            ->get();
        return response()->json(['data' => $spComps]);
    }
}
