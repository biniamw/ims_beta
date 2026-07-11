<?php

namespace App\Http\Controllers;

use App\Models\{rfq,purchaseRequest,customer,setting,rfqaction,actions,purchaseDetails,companyinfo,store,customerfq,Purchasevaulation,User,Pesuplliers};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Response;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RfqController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rfqid[]=1;
        $rfq=rfq::where('status','!=',4)->get(['purequest_id']);
        foreach($rfq as $key){
            $rfqid[]=$key->purequest_id;
        }
        $data=['Supplier','Customer&Supplier'];
        $purchase = purchaseRequest::where('status',2)->orWhere('status',3)->orderby('id','desc')->get();
        $customer=customer::whereIn('CustomerCategory',$data)->get();
        $settingsval = DB::table('settings')->latest()->first();
        $fiscalyr=$settingsval->FiscalYear;
        $fiscalyears=DB::select('select * from fiscalyear where fiscalyear.FiscalYear<='.$fiscalyr.' order by fiscalyear.FiscalYear DESC');
        $currentdate = Carbon::today()->toDateString();
        return view('pr.rfq',[
            'purchase'=>$purchase,
            'customer'=>$customer,
            'fiscalyears'=>$fiscalyears,
            'todayDate'=>$currentdate
        ]);
    }
    function rfqslist($fiscalyr){
        $rfq=rfq::join('purequests','rfqs.purequest_id','=','purequests.id')
                ->join('stores','purequests.store_id','=','stores.id')
                ->where('rfqs.fiscalyear',$fiscalyr)
                ->orderBy('rfqs.id','DESC')
                ->get(['purequests.docnumber as PR','purequests.type as PRTYPE','rfqs.documentumber as RFQ','rfqs.id','rfqs.date','rfqs.lastsubmittiondate','rfqs.type','rfqs.status','rfqs.supplier','stores.Name as storename']);
                return datatables()->of($rfq)->addIndexColumn()->toJson();
    }

    public function rfqattachemnt($id,$customercode){
        $prid=rfq::where('id',$id)->first()->purequest_id;
        $samplerequore=rfq::where('id',$id)->first()->samplerequire;
        $type=purchaseRequest::where('id',$prid)->first()->type;
        $settingsval = DB::table('settings')->latest()->first();
        switch ($type) {
            case 'Goods':
            $pr=purchaseDetails::join('regitems','regitems.id','=','purdetails.regitem_id')
                ->where('purequest_id',$prid)->get(['regitems.Code','regitems.Name','regitems.SKUNumber','purdetails.qty','purdetails.price','purdetails.totalprice','purdetails.remark']);
                break;
            default:
                    $pr=purchaseDetails::join('woredas','woredas.id','=','purdetails.woreda_id')
                                            ->join('zones','woredas.zone_id','=','zones.id')
                                            ->join('regions','zones.Rgn_Id','=','regions.id')
                                            ->where('purequest_id',$prid)
                                            ->get([DB::raw('CONCAT(regions.Rgn_Name," ",zones.Zone_Name," ",woredas.Woreda_Name) as RZW'),
                                                    'purdetails.id as prid','woredas.id','woredas.Woreda_Name as Name','purdetails.proccesstype','purdetails.cropyear',
                                                    'purdetails.grade','purdetails.proccesstype','purdetails.uomamount','purdetails.qty','purdetails.totalkg','purdetails.ton',
                                                    'purdetails.price','purdetails.totalprice','purdetails.feresula','purdetails.remark'
                                                ]);
                    break;
        }
        switch ($customercode) {
            case 0:
                $customername=-1;
                break;
            
            default:
                $customername=customer::where('Code',$customercode)->first()->Name;
                break;
        }
        $totalprice=purchaseRequest::find($prid);
        $rfq=rfq::find($id);
        $due_date=Carbon::now();
        $count=0;
        $compInfo=companyinfo::find(1);
        $watermark='RFQ';
        $approveby=actions::where([['pageid',$id],['action','Approve']])->latest()->first();
        $preparedby=actions::where([['pageid',$id],['action','Prepared']])->latest()->first()->user_id;
        $preparedby=User::where('id',$preparedby)->first()->FullName;
        $preparedate=actions::where([['pageid',$id],['action','Prepared']])->latest()->first()->time;

        $approveby=actions::where([['pageid',$id],['action','Approve']])->latest()->first()->user_id;
        $approveby=User::where('id',$approveby)->first()->FullName;
        $approvedate=actions::where([['pageid',$id],['action','Approve']])->latest()->first()->time;

        $data=[
                'pr'=>$pr,
                'rfq'=>$rfq,
                'totalprice'=>$totalprice,
                'count'=>$count,
                'due_date'=>$due_date,
                'compInfo'=>$compInfo,
                'customername'=>$customername,
                'settingsval'=>$settingsval,
                // 'percent'=>$percent,
                // 'user'=>$user,
                'preparedby'=>$preparedby,
                'preparedate'=>$preparedate,
                'approveby'=>$approveby,
                'approvedate'=>$approvedate,
                //'verifyby'=>$verifyby,
                // 'aothorizeby'=>$aothorizeby,
                // 'reviewby'=>$reviewby,
                'approveby'=>$approveby,
                'samplerequore'=>$samplerequore,
            ];
                $mpdf=new \Mpdf\Mpdf([
                    'margin_left' => 10,
                    'margin_right' => 10,
                    'margin_top' => 32,
                    'margin_bottom' => 25,
                    'margin_header' => 10,
                    'margin_footer' => 1
                ]);
            $date = Carbon::now('Africa/Addis_Ababa')->format('Y-m-d @ H:i:s');
            $html=\View::make('pr.rfqattachment')->with($data);
            $html=$html->render();
            $mpdf->SetProtection(array('print'));
            $mpdf->SetTitle("RFQ Attachment");
            $mpdf->SetAuthor("Designed By RAK Computer Technology");
            $mpdf->SetWatermarkText($watermark);
            $mpdf->watermark_font = 'DejaVuSansCondensed';
            $mpdf->showWatermarkText = true;
            $mpdf->WriteHTML($html);
            $mpdf->Output('rfqattachment.pdf','I');
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase'=>"required|unique:rfqs,purequest_id,$request->rfqid",
            'type' => ['required'],
            'evualationrequire' => ['required'],
            'samplerequire' => ['required'],
            'date' => ['required','before:now'],
            'lastsubmittiondate' => ['required'],
            'supplier' => ['required_if:type,Proforma'],
            'description' => ['required_if:type,Bid'],
        ]);
        if ($validator->passes()){
            try {
                    $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                    $userby=Auth()->user()->FullName;
                    $settingsval = DB::table('settings')->latest()->first();
                    $fiscalyr=$settingsval->FiscalYear;
                    $lasteditedby='';
                    $preparedby='';
                    $rfqaction=new actions();
                    if($request->rfqid!=null){
                        $lasteditedby=$userby.' on '.$day;
                        $preparedby=rfq::where('id',$request->rfqid)->first()->preparedby;
                    } else{
                        $preparedby=$userby.' on '.$day;
                    }
                    if($request->documentnumber==null){
                        $year=$fiscalyr-2000;
                        $addyear=$year+1;
                        $docPrefix=$settingsval->rfqseprefix;
                        $docNum=$settingsval->rfqno;
                        $numberPadding=sprintf("%06d", $docNum);
                        $docNumber=$docPrefix.$numberPadding;
                        $docNumber=$docNumber.'/'.$year.'-'.$addyear;
                        $inc=$settingsval->rfqno+1;
                        $settingUpdate=setting::where('id',1)->update(['rfqno'=>$inc]);
                    } else{
                        $docNumber=$request->documentnumber;
                    }
                    $rfq=rfq::updateOrCreate(['id' =>$request->rfqid], [
                            'purequest_id' => $request->purchase,
                            'documentumber' =>$docNumber,
                            'date' =>$request->date,
                            'type'=>$request->type,
                            'preparedby' => $preparedby,
                            'lasteditedby' => $lasteditedby,
                            'fiscalyear' => $fiscalyr,
                            'reason' => $request->description,
                            'lastsubmittiondate' => $request->lastsubmittiondate,
                            'evrequire' => $request->evualationrequire,
                            'samplerequire' => $request->samplerequire,

                        ]);
                    if ($request->rfqid!=null) {
                        $status=rfq::where('id',$request->rfqid)->first()->status;
                        switch ($status) {
                            case 0:
                                $stat='Pending';
                                break;
                            case 1:
                                $stat='Verify';
                                break;
                                case 2:
                                $stat='Authorize';
                                break;
                            default:
                                $stat='--';
                                break;
                        }
                        
                        $rfqaction->action='Edited';
                        $rfqaction->status=$stat;
                        $rfqaction->pagename='rfq';
                        $rfqaction->user_id=Auth()->user()->id;
                        $rfqaction->time=$day;
                        $rfq->actions()->save($rfqaction);
                    } else{
                        $rfqaction->action='Prepared';
                        $rfqaction->status='Pending';
                        $rfqaction->pagename='rfq';
                        $rfqaction->user_id=Auth()->user()->id;
                        $rfqaction->time=$day;
                        $rfq->actions()->save($rfqaction);
                    }
                switch ($request->type) {
                    case 'Proforma':
                        $rfq->customers()->sync($request->supplier);
                        break;
                    default:
                        break;
                }
                return Response::json(['success' => 200]);
            } catch (\Throwable $th) {
                return Response::json(['dberrors' =>  $th->getMessage()]);
            }
        }
        if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\rfq  $rfq
     * @return \Illuminate\Http\Response
     */
    public function savesubmissionsupplier(Request $request){
                $rfqid=$request->supplierrfqid;
                $id=$request->rfqcustomerid;
                $validator = Validator::make($request->all(), [
                'customer_id' => ['required',Rule::unique('customer_rfq')->where(function ($query) use($rfqid) {
                    return $query->where('rfq_id', $rfqid);
                    })->ignore($id)],
                'submitdate'=>['required'],
                'supplierstatus'=>['required'],
            ]);
            if($validator->passes()){
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $rfq=rfq::find($request->supplierrfqid);
                $rfqaction=new actions();
                if (empty($request->rfqcustomerid)) {
                    $isorder=1;
                } else{
                    $isorder=customerfq::where('id',$request->rfqcustomerid)->first()->isaddorder;
                }

                $customerfq=customerfq::updateOrCreate(['id' =>$request->rfqcustomerid], [
                            'customer_id' => $request->customer_id,
                            'rfq_id' => $request->supplierrfqid,
                            'status' =>$request->supplierstatus,
                            'date' =>$request->submitdate,
                            'phonenumber'=>$request->phone,
                            'contactperson' => $request->name,
                            'isaddorder' => $isorder,
                        ]);

                        $status=rfq::where('id',$request->supplierrfqid)->first()->status;
                        switch ($status) {
                            case 0:
                                $status='Pending';
                                break;
                            case 1:
                                $status='Verify';
                                break;
                            case 2:
                                $status='Authorize';
                            break;
                            case 3:
                                $status='Approve';
                            break;
                            default:
                                $status='--';
                                break;
                        }
                        switch ($request->rfqcustomerid) {
                            case null:
                                $rfqaction->action='Submission Add';
                                $rfqaction->status=$status;
                                $rfqaction->pagename='rfq';
                                $rfqaction->user_id=Auth()->user()->id;
                                $rfqaction->time=$day;
                                $rfq->actions()->save($rfqaction);
                                break;
                            default:
                                $rfqaction->action='Submission Edit';
                                $rfqaction->status=$status;
                                $rfqaction->pagename='rfq';
                                $rfqaction->user_id=Auth()->user()->id;
                                $rfqaction->time=$day;
                                $rfq->actions()->save($rfqaction);
                                break;
                        }
                        
                        $actions=actions::join('users','actions.user_id','=','users.id')
                        ->where([['pageid',$request->supplierrfqid],['actions.pagename','rfq']])
                        ->orderBy('actions.id','DESC')
                        ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);

                return Response::json([
                        'success' => 200,
                        'actions' => $actions,
                    ]);
            }
            if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
    }
    public function checksubmissionstartornot($id){
        $exist=Purchasevaulation::where('rfq',$id)->exists();
        $status=rfq::where('id',$id)->first()->status;
            return Response::json([
                        'success' => 200,
                        'exist' => $exist,
                        'status' => $status,
                    ]);
    }
    public function checkevalationisrtart($id,$supplier){
        $exist=Purchasevaulation::where('rfq',$id)->exists();
        $isaddorder=customerfq::where('id',$supplier)->first()->isaddorder;
        $status=rfq::where('id',$id)->first()->status;
            return Response::json([
                        'success' => 200,
                        'exist' => $exist,
                        'status' => $status,
                        'isaddorder'=>$isaddorder,
                    ]);
                    
    }
    public function editcustomerfq($id){
        $customerid=customerfq::where('id',$id)->first()->customer_id;
        $rfqid=customerfq::where('id',$id)->first()->rfq_id;
        $evaliationexiat=Purchasevaulation::where('rfq',$rfqid)->exists();
        $data=customerfq::where('id',$id)->get();
        $exist=Purchasevaulation::where('rfq',$id)->exists();
        return Response::json([
                        'success' => 200,
                        'exist' => $exist,
                        'data' => $data
                    ]);
    }
    public function removesupplier($id){

            $rfid=customerfq::where('id',$id)->first()->rfq_id;
            $rfq=rfq::find($rfid);
            $rfqaction=new actions();
            $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
            $status=rfq::where('id',$rfid)->first()->status;
                        switch ($status) {
                            case 0:
                                $status='Pending';
                                break;
                            case 1:
                                $status='Verify';
                                break;
                            case 2:
                                $status='Authorize';
                            break;
                            case 3:
                                $status='Approve';
                            break;
                            default:
                                $status='--';
                                break;
                        }
            
            $delete=customerfq::where('id',$id)->delete();
            $rfqaction->action='Submission Delete';
            $rfqaction->status=$status;
            $rfqaction->pagename='rfq';
            $rfqaction->user_id=Auth()->user()->id;
            $rfqaction->time=$day;
            $rfq->actions()->save($rfqaction);
        

            $actions=actions::join('users','actions.user_id','=','users.id')
                ->where([['pageid',$rfid],['actions.pagename','rfq']])
                ->orderBy('actions.id','DESC')
                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);
        return Response::json([
                        'success' => 200,
                        'actions' => $actions,
                        'message'=>'Suucesfulyy removed the supplier',
                    ]);
    }
    
    public function getstores($id){
        $storeid=purchaseRequest::where('id',$id)->first()->store_id;
        $type=purchaseRequest::where('id',$id)->first()->type;
        $storename=store::where('id',$storeid)->first()->Name;
        return Response::json([
                                'success' => 200,
                                'storename' => $storename,
                                'type' => $type,
                            ]);
    }
    public function rfqinfo($id){
        $disabledbutton='No';
        $rfq=rfq::with('customers:id,Name,Code')->where('id',$id)->get();
        $prid=rfq::where('id',$id)->first()->purequest_id;
        $type=purchaseRequest::where('id',$prid)->first()->type;
        $prno=purchaseRequest::where('id',$prid)->first()->docnumber;
        $storeid=purchaseRequest::where('id',$prid)->first()->store_id;
        $storename=store::where('id',$storeid)->first()->Name;
        $exists =Purchasevaulation::where('rfq',$id)->exists();
        if ($exists) {
            $status=Purchasevaulation::where('rfq',$id)->first()->status;
            switch ($status) {
                case 0:
                    $disabledbutton='No';
                    break;
                case 1:
                    $disabledbutton='No';
                break;
                case 4:
                    $disabledbutton='No';
                break;
                case 7:
                    $disabledbutton='No';
                break;
                default:
                    $disabledbutton='Yes';
                    break;
            }
        }else{
                $disabledbutton='No';
        }
        $actions=actions::join('users','actions.user_id','=','users.id')
                ->where([['pageid',$id],['actions.pagename','rfq']])
                ->orderBy('actions.id','DESC')
                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);
        return Response::json([
                                'success' => 200,
                                'disabledbutton'=>$disabledbutton,
                                'rfq' => $rfq,
                                'type' => $type,
                                'storename' => $storename,
                                'prno' => $prno,
                                'actions' => $actions,
                            ]);
    }
    public function rfqedit($id){
            $rfq=rfq::with('customers:id,Name,Code')->where('id',$id)->get();
            $prid=rfq::where('id',$id)->first()->purequest_id;
            $type=purchaseRequest::where('id',$prid)->first()->type;
            $storeid=purchaseRequest::where('id',$prid)->first()->store_id;
            $storename=store::where('id',$storeid)->first()->Name;
            return Response::json([
                                'success' => 200,
                                'rfq' => $rfq,
                                'storename' => $storename,
                            ]);
    }
    public function showsupplier($id){

                $supplier=rfq::join('customer_rfq','rfqs.id','=','customer_rfq.rfq_id')
                ->join('customers','customer_rfq.customer_id','=','customers.id')
                ->orderby('customer_rfq.id','DESC')
                ->where('customer_rfq.rfq_id',$id)
                ->get(['customers.Name','customers.Code','customers.TinNumber','customer_rfq.phonenumber','customer_rfq.phonenumber',
                        'customer_rfq.contactperson','customer_rfq.status','customer_rfq.date','customer_rfq.isaddorder','customer_rfq.id','customer_rfq.rfq_id as rfqid']);
                
        return datatables()->of($supplier)->addIndexColumn()->toJson();
    }

    public function rfqvoid(Request $request){
        $validator = Validator::make($request->all(), [
                'Reason' => ['required'],
            ]);
            if ($validator->passes()){
                $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
                $userby=Auth()->user()->FullName;
                $voidby=$userby.' on '.$day;
                $oldstatus=rfq::where('id',$request->rfqvoidid)->first()->status;
                $rfqaction=new actions();
                try {
                    switch ($request->rfqtype) {
                        case 'Void':
                                $ac='Void';
                                $stat='Void';
                                $status=4;
                        break;

                        case 'Reject':
                            $ac='Reject';
                            $stat='Reject';
                            $status=5;
                        break;

                        case 'Verify':
                            $ac='Back To Verify';
                            $stat='Verify';
                            $status=1;
                        break;
                        
                        case 'Draft':
                            $ac='Back To Draft';
                            $stat='Draft';
                            $status=0;
                        break;
                        
                        default:
                                $ac='Back to Pending';
                                $stat='Pending';
                                $status=1;
                        break;
                    }
                    $rfq=rfq::updateOrCreate(['id' =>$request->rfqvoidid], [
                    'status' => $status,
                    'oldstatus' =>$oldstatus,
                    'reason' => $request->Reason,
                    'voidby' => $voidby,
                    ]);
                $rfqaction->action=$ac;
                $rfqaction->status=$stat;
                $rfqaction->pagename='rfq';
                $rfqaction->reason=$request->Reason;
                $rfqaction->user_id=Auth()->user()->id;
                $rfqaction->time=$day;
                $rfq->actions()->save($rfqaction);
                $actions=actions::join('users','actions.user_id','=','users.id')
                        ->where([['pageid',$request->rfqvoidid],['actions.pagename','rfq']])
                        ->orderBy('actions.id','DESC')
                        ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);
                    return Response::json([
                        'success' => 200,
                        'actions' => $actions,
                    ]);
                } catch (\Throwable $th) {
                    return Response::json(['dberrors' =>  $th->getMessage()]);
                }
                
            }
            if($validator->fails()){
                return Response::json(['errors' => $validator->errors()]);
            }
    }
    public function rfqaction($id,$status){
        $day = Carbon::createFromFormat('Y-m-d H:i:s', Carbon::now())->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $userby=Auth()->user()->FullName;
        $actionby=$userby.' on '.$day;
        $ac='';
        $stat='';
        $rfq=rfq::find($id);
        $rfqaction=new actions();
        switch ($status) {
            case 1:
                $rfqupdate=rfq::where('id',$id)->update(['status'=>1]);
                $ac='Change To Pending';
                $stat='Pending';
                $message='Successfully changed to pending';
                $status=1;
                break;
            case 2:
                $rfqupdate=rfq::where('id',$id)->update(['status'=>2,'verifiedby'=>$actionby]);
                $ac='Verify';
                $stat='Verify';
                $message='Successfully verified';
                $status=2;
                break;
                case 6:
                    $rfqupdate=rfq::where('id',$id)->update(['status'=>2,'verifiedby'=>$actionby]);
                    $ac='Back To Verify';
                    $stat='Verify';
                    $message='Successfully verified';
                    $status=1;
                break;
                case 8:
                
                $totalsupplier=customerfq::where('rfq_id',$id)->count();
                $totalsubmission=customerfq::whereIn('status',[1,2])->where('rfq_id',$id)->count();
                    switch ($totalsupplier) {
                        case $totalsubmission:
                            $ac='Submitted';
                            $stat='Approve/Submitted';
                            $message='Successfully Submitted';
                            $status=8;
                            $rfqupdate=rfq::where('id',$id)->update(['status'=>8]);
                            break;
                        
                        default:
                            $message='unable to submit this. please fill all the submission feild';
                            return Response::json([
                                'success' => 300,
                                'message'=>$message,
                                'totalsupplier'=>$totalsupplier,
                                'totalsubmission'=>$totalsubmission,
                                
                                    ]);
                            break;
                    }
                
                break;
                case 9:
                        $rfqupdate=rfq::where('id',$id)->update(['status'=>3]);
                        $ac='Undo Submitted';
                        $stat='Approve';
                        $message='Successfully Undo Submitted';
                        $status=3;
                    break;
                case 3:
                $rfqupdate=rfq::where('id',$id)->update(['status'=>3,'approveby'=>$actionby]);
                $ac='Approve';
                $stat='Approve';
                $message='Successfully approved';
                $status=3;
                
                break;
                case 4:
                    $oldstatus=rfq::where('id',$id)->first()->oldstatus;
                    $rfqupdate=rfq::where('id',$id)->update(['status'=>$oldstatus,'undovoidby'=>$actionby]);
                    $ac='Undo void';
                    $message='Successfully undo void';
                    $status=$oldstatus;
                    switch ($oldstatus) {
                        case 0:
                            $stat='Pending';
                        
                        break;
                        case 1:
                            $stat='Verify';
                            
                        break;
                        case 2:
                            $stat='Authorize';
                            
                        break;
                        case 3:
                            $stat='Approve';
                        break;
                        default:
                            $stat='--';
                            break;
                    }
                break;
                case 5:
                    $oldstatus=rfq::where('id',$id)->first()->oldstatus;
                    $rfqupdate=rfq::where('id',$id)->update(['status'=>$oldstatus,'undovoidby'=>$actionby]);
                    $ac='Undo Reject';
                    $message='Successfully undo void';
                    $status=$oldstatus;
                    switch ($oldstatus) {
                        case 0:
                            $stat='Pending';
                        break;
                        case 1:
                            $stat='Verify';
                            
                        break;
                        case 2:
                            $stat='Authorize';
                            
                        break;
                        case 3:
                            $stat='Approve';
                        break;
                        default:
                            $stat='--';
                            break;
                    }
                    
                break;
            default:
                $message=-1;
                $status=-1;
                break;
        }
        
        $rfqaction->action=$ac;
        $rfqaction->status=$stat;
        $rfqaction->pagename='rfq';
        $rfqaction->user_id=Auth()->user()->id;
        $rfqaction->time=$day;
        $rfq->actions()->save($rfqaction);
        $actions=actions::join('users','actions.user_id','=','users.id')
                ->where([['pageid',$id],['actions.pagename','rfq']])
                ->orderBy('actions.id','DESC')
                ->get(['users.FullName as user','actions.action','actions.status','actions.time','actions.reason']);
        return Response::json([
                                'success' => 200,
                                'message'=>$message,
                                'status'=>$status,
                                'actions'=>$actions,
                            ]);
    }
    public function show(rfq $rfq)
    {
        //
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\rfq  $rfq
     * @return \Illuminate\Http\Response
     */
    public function edit(rfq $rfq)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\rfq  $rfq
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, rfq $rfq)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\rfq  $rfq
     * @return \Illuminate\Http\Response
     */
    public function destroy(rfq $rfq)
    {
        //
    }
}
