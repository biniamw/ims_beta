<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\actions;
use App\Models\overtime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Carbon\Carbon;

class OvertimeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            return view('hr.setup.overtime')->renderSections()['content'];
        }
        else{
            return view('hr.setup.overtime');
        }
    }

    public function overtimeList()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $overtimelist=DB::select('SELECT * FROM overtimes WHERE id>1 ORDER BY overtimes.id DESC');
        if(request()->ajax()) {
            return datatables()->of($overtimelist)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $overtimeedit='';
                $overtimedelete='';
                if($user->can('Overtime-Level-Edit')){
                    $overtimeedit=' <a class="dropdown-item overtimeEdit" onclick="overtimeEditFn('.$data->id.')" data-id="'.$data->id.'" id="dteditbtn'.$data->id.'" title="Open overtime edit page">
                            <i class="fa fa-edit"></i><span> Edit</span>  
                        </a>';
                }
                if($user->can('Overtime-Level-Delete')){
                    $overtimedelete='<a class="dropdown-item overtimeDelete" onclick="overtimeDeleteFn('.$data->id.')" data-id="'.$data->id.'" id="dtdeletebtn'.$data->id.'" title="Open overtime delete confirmation">
                            <i class="fa fa-trash"></i><span> Delete</span>  
                        </a>';
                }
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item overtimeInfo" onclick="overtimeInfoFn('.$data->id.')" data-id="'.$data->id.'" id="dtinfobtn'.$data->id.'" title="Open overtime information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$overtimeedit.'
                        '.$overtimedelete.'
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
        $action="";

        $validator = Validator::make($request->all(), [
            'OvertimeLevelName' => ['required', 'string', 'max:255',Rule::unique('overtimes')->ignore($findid)],
            'WorkHourRate' => 'required',
            'status' => 'required|string',
        ]);

        if ($validator->passes()){
            try
            {
                $BasicVal = [
                    'OvertimeLevelName' => $request->OvertimeLevelName,
                    'WorkhourRate' => $request->WorkHourRate,
                    'Description' => $request->Description,
                    'Status' => $request->status,
                ];

                $DbData = overtime::where('id', $findid)->first();
                $CreatedBy = ['CreatedBy' => $user];
                $LastUpdatedBy = ['LastEditedBy' => $user];

                $otime = overtime::updateOrCreate(['id' => $findid],
                    array_merge($BasicVal, $DbData ? $LastUpdatedBy : $CreatedBy),
                );

                if($findid==null){
                    $actions="Created";
                }
                else if($findid!=null){
                    $actions="Edited";
                }

                actions::insert(['user_id'=>$userid,'pageid'=>$otime->id,'pagename'=>"ot",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);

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

    public function showOvertimeCon($id){
        $countdata=0;
        $recdata=overtime::findorFail($id);

        $overtimecount = DB::table('holidays')->where('overtime_id','=',$id)->get();
        $countdata = $overtimecount->count();

        $createddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $updateddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $data = overtime::where('overtimes.id', $id)->get(['overtimes.*',DB::raw("'$createddate' AS CreatedDateTime"),DB::raw("'$updateddate' AS UpdatedDateTime")]);

        $activitydata=actions::join('users','actions.user_id','users.id')
        ->where('actions.pagename',"ot")
        ->where('pageid',$id)
        ->orderBy('actions.id','DESC')
        ->get(['actions.*','users.FullName','users.username']);

        return response()->json(['overtimesdata'=>$data,'countdata'=>$countdata,'activitydata'=>$activitydata]);       
    }

    public function deleteotlevelcon(Request $request){
        try{
            overtime::where('id',$request->delRecId)->delete();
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
