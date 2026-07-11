<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\paymentterm;
use Response;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Exception;

class PaymenttermController extends Controller
{
    public function index(Request $request)
    {
        if($request->ajax()) {
            return view('registry.paymentterm')->renderSections()['content'];
        }
        else{
            return view('registry.paymentterm');
        }
    }

    public function paymenttermList()
    {
        $paymentterm=DB::select('SELECT * FROM paymentterms ORDER BY paymentterms.id DESC');
        if(request()->ajax()) {
            return datatables()->of($paymentterm)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $paymenttermeditln='';
                $paymenttermdeleteln='';

                if($user->can('PaymentTerm-Edit')){
                    $paymenttermeditln='<a class="dropdown-item editpayment" data-id="'.$data->id.'" id="smallButtoned" title="Edit">
                        <i class="fa fa-edit"></i><span> Edit</span>  
                    </a>';
                }
                if($user->can('PaymentTerm-Delete')){
                    $paymenttermdeleteln='<a class="dropdown-item deletepayment" data-id="'.$data->id.'" data-toggle="modal" id="smallButtondel" title="Delete">
                        <i class="fa fa-trash"></i><span> Delete</span>  
                    </a>';
                }

                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item paymentInfo" data-id="'.$data->id.'" id="paymentinfo" title="Open payment term information page">
                        <i class="fa fa-info"></i><span> Info</span>  
                    </a>
                    '.$paymenttermeditln.'
                    '.$paymenttermdeleteln.'
                    
                </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function store(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->paymenttermId;
        if($findid!=null){
            $validator = Validator::make($request->all(), [
                
                'PaymentTerm'=>"required|unique:paymentterms,PaymentTermName,$findid",
                'PaymentTermSize' => ['required'],
                'Description' => ['nullable'],
                'status' => ['required'],
            ]);

            if ($validator->passes()){
                try
                {
                    $paymentterm=paymentterm::updateOrCreate(['id' => $request->paymenttermId], [
                        'PaymentTermName' => $request->PaymentTerm,
                        'PaymentTermAmount' => $request->PaymentTermSize,
                        'Description' => $request->Description,
                        'LastEditedBy' => $user,
                        'LastEditedDate' =>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                        'Status' => $request->status,
                    ]);
                    return Response::json(['success' =>1]);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }

            if($validator->fails())
            {
                return Response::json(['errors'=> $validator->errors()]);
            }
        }

        if($findid==null){
            $validator = Validator::make($request->all(), [
                'PaymentTerm' => ['required','unique:paymentterms,PaymentTermName'],
                'PaymentTermSize' => ['required'],
                'Description' => ['nullable'],
                'status' => ['required'],
            ]);

            if ($validator->passes()){
                try
                {
                    $paymentterm=paymentterm::updateOrCreate(['id' => $request->paymenttermId], [
                        'PaymentTermName' => $request->PaymentTerm,
                        'PaymentTermAmount' => $request->PaymentTermSize,
                        'Description' => $request->Description,
                        'CreatedBy' => $user,
                        'CreatedDate' =>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),
                        'Status' => $request->status,
                    ]);
                    return Response::json(['success' =>1]);
                }
                catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }

            if($validator->fails())
            {
                return Response::json(['errors'=> $validator->errors()]);
            }
        }
    }

    public function showpaymentterm($id){
        $paymenttermcnt=0;
        $data = paymentterm::where('paymentterms.id', $id)->get();
        $checkgroupcnt=DB::select('SELECT COUNT(servicedetails.paymentterms_id) AS ServiceCount FROM servicedetails WHERE servicedetails.paymentterms_id='.$id);   
        foreach($checkgroupcnt as $row){
            $paymenttermcnt=$row->ServiceCount;
        } 
        return response()->json(['paymenttermlist'=>$data,'paymenttermcnt'=>$paymenttermcnt]);
    }

    public function deletepayment(Request $request){
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->paymentDelId;
        $findid=$request->paymentDelId;
        $paymenttermcnt=0;
        $checkgroupcnt=DB::select('SELECT COUNT(servicedetails.paymentterms_id) AS ServiceCount FROM servicedetails WHERE servicedetails.paymentterms_id='.$findid);   
        foreach($checkgroupcnt as $row){
            $paymenttermcnt=$row->ServiceCount;
        } 
        if($paymenttermcnt>=1){
            return Response::json(['errors'=>1]);
        }
        else if($paymenttermcnt==0){
            paymentterm::where('id',$request->paymentDelId)->delete();
            return Response::json(['success' =>1]);
        }
    }

}
