<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DN_SponsorCompany;
use App\Models\DN_SponsoredCustomer;
use App\Models\actions;
use Illuminate\Http\Request;
use App\Http\Requests\SponsoredCustomerSaveRequest;
use Carbon\Carbon;

class DNSponsoredCustomerController extends Controller
{
    public function sponsoredCustomers(Request $request)
    {
        return view('registry.dn-sponsored-customer');
    }
    public function listSponsoredCustomers(Request $request)
    {
        $records = DN_SponsoredCustomer::orderBy('created_at', 'DESC')->get();
        return datatables()->of($records)
            ->editColumn('sponsor_company_id', function ($data) {
                return $data->sponsor_company->company_name;
            })
            ->addIndexColumn()->toJson();
    }

    public function saveSponsoredCustomer(SponsoredCustomerSaveRequest $request)
    {
        try {
            $pairs = [
                'full_name' => $request->full_name,
                'mobile_no' => $request->mobile_no,
                'customer_id' => $request->customer_id,
                'id_expiry_date' => $request->id_expiry_date,
                'sponsor_company_id' => $request->sponsor_company_id,
                'status' => $request->customer_status,
            ];

            // if (!$request->sponsoredCustomerID) {
            //     $pairs['contract_attachment'] = null;
            // }

            if ($request->file('id_attachment')) {
                // Define the upload path in the `public` folder
                $photoDestinationPath = public_path(config('dn_paths.customer_id_attachment_path')); // 'public/'
                $photo = $request->file('id_attachment');
                // Ensure the folder exist
                if (!file_exists($photoDestinationPath)) {
                    mkdir($photoDestinationPath, 0755, true);
                }
                // Generate a unique file name
                $photo_filename = time() . '_' . $photo->getClientOriginalName();
                // Move the file to the public folder
                $photo->move($photoDestinationPath, $photo_filename);
                $photo_path = config('dn_paths.customer_id_attachment_path') . '/' . $photo_filename;
                // save uploaded file path
                $pairs['id_attachment'] = $photo_path;
            }
            // dd($pairs);
            $record = DN_SponsoredCustomer::updateOrCreate(['id' => $request->sponsoredCustomerID], $pairs);

            if ($request->sponsoredCustomerID) {
                // update action log
                $findid = $record->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsored_customer", 'action' => "Edited", 'status' => "Edited", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            } else {
                // save action log
                $findid = $record->id;
                $userid = Auth()->user()->id;
                actions::insert(['user_id' => $userid, 'pageid' => $findid, 'pagename' => "sponsored_customer", 'action' => "Created", 'status' => "Created", 'time' => Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'), 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            }

            $sponCompany = DN_SponsorCompany::find($request->sponsor_company_id);
            $sponsoredCustomers = $sponCompany->sponsored_customers;

            // response content
            $result['success'] = true;
            $result['data'] = $record;
            $result['sponsored_customers'] = $sponsoredCustomers;
            $result['status'] = "Sponsored customer saved successfully";

            return response()->json($result);
        } catch (\Throwable $th) {
            return response()->json(["error" => $th->getMessage()]);
        }
    }

    public function getSponsoredCustomer(Request $request, $id)
    {
        $record = DN_SponsoredCustomer::find($id);

        return response()->json([
            'success' => 200,
            'sponsored_customer' => $record,
            'sponsor_company' => $record->sponsor_company,
            'actions' => $record->actions(),
        ]);
    }

    public function getSponsoredCustomers(Request $request, $id)
    {
        $spdCusts = DN_SponsoredCustomer::where('sponsor_company_id', '=', $id)
            ->where('status', '=', config('dn_constants.active_sponsored_customer_status'))
            ->get();
        return response()->json(['data' => $spdCusts]);
    }
}
