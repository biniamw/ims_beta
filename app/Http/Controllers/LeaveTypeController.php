<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\hr_leavetype;
use App\Models\actions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Carbon\Carbon;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            return view('hr.setup.leavetype')->renderSections()['content'];
        }
        else{
            return view('hr.setup.leavetype');
        }
    }

    public function leavetypelistcon()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $leavetypelist=DB::select('SELECT * FROM hr_leavetypes ORDER BY hr_leavetypes.id DESC');
        if(request()->ajax()) {
            return datatables()->of($leavetypelist)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $leavetypedit='';
                $leavetypedelete='';
                if($user->can('Leave-Type-Edit')){
                    $leavetypedit=' <a class="dropdown-item leaveTypeEdit" onclick="leaveTypeEditFn('.$data->id.')" data-id="'.$data->id.'" id="dteditbtn" title="Open leave type edit page">
                            <i class="fa fa-edit"></i><span> Edit</span>  
                        </a>';
                }
                if($user->can('Leave-Type-Delete')){
                    $leavetypedelete='<a class="dropdown-item leaveTypeDelete" onclick="leaveTypeDeleteFn('.$data->id.')" data-id="'.$data->id.'" id="dtdeletebtn" title="Open leave type delete confirmation">
                            <i class="fa fa-trash"></i><span> Delete</span>  
                        </a>';
                }
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item leaveTypeInfo" onclick="leaveTypeInfoFn('.$data->id.')" data-id="'.$data->id.'" id="dtinfobtn" title="Open leave type information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$leavetypedit.'
                        '.$leavetypedelete.'
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->recId;
        $findid=$request->recId;
        $curdate=Carbon::today()->toDateString();

        $validator = Validator::make($request->all(), [
            'LeaveType' => ['required', 'string', 'max:255',Rule::unique('hr_leavetypes')->ignore($findid)],
            'RequiresBalance' => 'required',
            'LeavePaymentType' => 'required',
            'status' => 'required|string',
        ]);

        if ($validator->passes()){
            try
            {
                $BasicVal = [
                    'LeaveType' => $request->LeaveType,
                    'RequiresBalance' => $request->RequiresBalance,
                    'LeavePaymentType' => $request->LeavePaymentType,
                    'Description' => $request->Description,
                    'Status' => $request->status,
                ];

                $DbData = hr_leavetype::where('id', $findid)->first();
                $CreatedBy = ['CreatedBy' => $user];
                $LastUpdatedBy = ['LastEditedBy' => $user];

                $leavetype = hr_leavetype::updateOrCreate(['id' => $findid],
                    array_merge($BasicVal, $DbData ? $LastUpdatedBy : $CreatedBy),
                );

                $actions = $findid == null ? "Created" : "Edited";
                actions::insert(['user_id'=>$userid,'pageid'=>$leavetype->id,'pagename'=>"leavetype",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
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

    public function showleavetypecon($id){

        $recdata=hr_leavetype::findorFail($id);

        $createddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $updateddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $data = hr_leavetype::where('hr_leavetypes.id', $id)->get(['hr_leavetypes.*',DB::raw("'$createddate' AS CreatedDateTime"),DB::raw("'$updateddate' AS UpdatedDateTime")]);

        $activitydata=actions::join('users','actions.user_id','users.id')
            ->where('actions.pagename',"leavetype")
            ->where('pageid',$id)
            ->orderBy('actions.id','DESC')
            ->get(['actions.*','users.FullName','users.username']);

        return response()->json(['leavetypedata'=>$data,'activitydata'=>$activitydata]);       
    }

    public function deleteleavetypecon(Request $request){
        try{
            hr_leavetype::where('id',$request->delRecId)->delete();
            return Response::json(['success' =>1]);
        }
        catch(Exception $e){
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
