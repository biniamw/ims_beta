<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\branch;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Response;
use Carbon\Carbon;
use Exception;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->ajax()) {
            return view('registry.branch')->renderSections()['content'];
        }
        else{
            return view('registry.branch');
        }
    }

    public function branchlistcon()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $branchlist=DB::select('SELECT * FROM branches ORDER BY id DESC');
        if(request()->ajax()) {
            return datatables()->of($branchlist)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $branchedit='';
                $branchdelete='';
                if($user->can('Branch-Edit')){
                    $branchedit=' <a class="dropdown-item branchEdit" onclick="branchEditFn('.$data->id.')" data-id="'.$data->id.'" id="dteditbtn" title="Open branch edit page">
                            <i class="fa fa-edit"></i><span> Edit</span>  
                        </a>';
                }
                if($user->can('Branch-Delete')){
                    $branchdelete='<a class="dropdown-item branchDelete" onclick="branchDeleteFn('.$data->id.')" data-id="'.$data->id.'" id="dtdeletebtn" title="Open branch delete confirmation">
                            <i class="fa fa-trash"></i><span> Delete</span>  
                        </a>';
                }
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item branchInfo" onclick="branchInfoFn('.$data->id.')" data-id="'.$data->id.'" id="dtinfobtn" title="Open branch information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$branchedit.'
                        '.$branchdelete.'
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
        $headerid=$request->branchId;
        $findid=$request->branchId;
        $curdate=Carbon::today()->toDateString();
        

        $validator = Validator::make($request->all(), [
            'BranchName' => ['required', 'string', 'max:255',Rule::unique('branches')->ignore($findid)],
            'BranchLocation' => 'required',
            'PhoneNumber' => ['required',Rule::unique('branches')->ignore($findid)],
            'EmailAddress' => ['nullable','email',Rule::unique('branches')->ignore($findid)],
            'status' => 'required|string',
        ]);

        if ($validator->passes()){
            try
            {
                $BasicVal = [
                    'BranchName' => $request->BranchName,
                    'BranchLocation' => $request->BranchLocation,
                    'PhoneNumber' => $request->PhoneNumber,
                    'EmailAddress' => $request->EmailAddress,
                    'Description' => $request->Description,
                    'Status' => $request->status,
                ];

                $DbData = branch::where('id', $findid)->first();
                $CreatedBy = ['CreatedBy' => $user];
                $LastUpdatedBy = ['LastEditedBy' => $user];

                $branch = branch::updateOrCreate(['id' => $findid],
                    array_merge($BasicVal, $DbData ? $LastUpdatedBy : $CreatedBy),
                );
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

    public function showbranchCon($id){
        $bankcount=0;
        $cnt=0;
        $bankname=null;
        $brdata=branch::findorFail($id);
        $createddate = Carbon::createFromFormat('Y-m-d H:i:s', $brdata->created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $updateddate = Carbon::createFromFormat('Y-m-d H:i:s', $brdata->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $data = branch::where('branches.id', $id)->get(['branches.*',DB::raw("'$createddate' AS CreatedDateTime"),DB::raw("'$updateddate' AS UpdatedDateTime")]);

        return response()->json(['branchlist'=>$data]);       
    }

    public function deleteBranch(Request $request){
        try{
            branch::where('id',$request->branchdelId)->delete();
            return Response::json(['success' =>1]);
        }
        catch(Exception $e)
        {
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
