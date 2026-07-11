<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\groupmember;
use Response;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Exception;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            return view('registry.group')->renderSections()['content'];
        }
        else{
            return view('registry.group');
        }
    }

    public function groupListCon()
    {
        $groups=DB::select('SELECT * FROM groupmembers ORDER BY groupmembers.id DESC');
        if(request()->ajax()) {
            return datatables()->of($groups)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $groupeditln='';
                $groupdeleteln='';

                if($user->can('Group-Edit')){
                    $groupeditln='<a class="dropdown-item editgroup" data-id="'.$data->id.'" id="smallButtoned" title="Edit">
                        <i class="fa fa-edit"></i><span> Edit</span>  
                    </a>';
                }
                if($user->can('Group-Delete')){
                    $groupdeleteln='<a class="dropdown-item deletegroup" data-id="'.$data->id.'" data-toggle="modal" id="smallButtondel" title="Delete">
                        <i class="fa fa-trash"></i><span> Delete</span>  
                    </a>';
                }

                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item groupInfo" data-id="'.$data->id.'" id="catinfo" title="Open group information page">
                        <i class="fa fa-info"></i><span> Info</span>  
                    </a>
                    '.$groupeditln.'
                    '.$groupdeleteln.'
                    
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
        $findid=$request->groupId;
        if($findid!=null){
            $validator = Validator::make($request->all(), [
                'GroupName' => ['required',Rule::unique('groupmembers')->where(function ($query){
                    })->ignore($findid)
                ],
                'GroupSize' => ['required'],
                'Description' => ['nullable'],
                'status' => ['required'],
            ]);

            if ($validator->passes()){
                try
                {
                    $groupmem=groupmember::updateOrCreate(['id' => $request->groupId], [
                        'GroupName' => $request->GroupName,
                        'GroupSize' => $request->GroupSize,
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
                'GroupName' => ['required','unique:groupmembers'],
                'GroupSize' => ['required'],
                'Description' => ['nullable'],
                'status' => ['required'],
            ]);

            if ($validator->passes()){
                try
                {
                    $groupmem=groupmember::updateOrCreate(['id' => $request->groupId], [
                        'GroupName' => $request->GroupName,
                        'GroupSize' => $request->GroupSize,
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

    public function showgroup($id){
        $groupcnt=0;
        $data = groupmember::where('groupmembers.id', $id)->get();
        $checkgroupcnt=DB::select('SELECT COUNT(servicedetails.groupmembers_id) AS ServiceCount FROM servicedetails WHERE servicedetails.groupmembers_id='.$id);   
        foreach($checkgroupcnt as $row){
            $groupcnt=$row->ServiceCount;
        } 
        return response()->json(['grouplist'=>$data,'groupcnt'=>$groupcnt]);
    }

    public function deletegroup(Request $request){
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->groupDelId;
        $findid=$request->groupDelId;
        $groupcnt=0;
        $checkgroupcnt=DB::select('SELECT COUNT(servicedetails.groupmembers_id) AS ServiceCount FROM servicedetails WHERE servicedetails.groupmembers_id='.$findid);   
        foreach($checkgroupcnt as $row){
            $groupcnt=$row->ServiceCount;
        } 
        if($groupcnt>=1){
            return Response::json(['errors'=>1]);
        }
        else if($groupcnt==0){
            groupmember::where('id',$request->groupDelId)->delete();
            return Response::json(['success' =>1]);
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
