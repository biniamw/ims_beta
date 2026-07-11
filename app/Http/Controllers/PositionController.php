<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\department;
use App\Models\position;
use App\Models\salary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Carbon\Carbon;


class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $departments = department::orderBy("DepartmentName","ASC")->where("Status","Active")->where("id",'>',1)->get();
        $salary = salary::orderBy("SalaryName","ASC")->where("Status","Active")->get();
        if($request->ajax()) {
            return view('hr.setup.position',['department'=>$departments,'salary'=>$salary])->renderSections()['content'];
        }
        else{
            return view('hr.setup.position',['department'=>$departments,'salary'=>$salary]);
        }
    }

    public function positionlistcon()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $positionlist=DB::select('SELECT positions.id,positions.PositionName,departments.DepartmentName,salaries.SalaryName,positions.Status FROM positions INNER JOIN departments ON positions.departments_id=departments.id INNER JOIN salaries ON positions.salaries_id=salaries.id ORDER BY positions.id DESC');
        if(request()->ajax()) {
            return datatables()->of($positionlist)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $positionedit='';
                $positiondelete='';
                if($user->can('Position-Edit')){
                    $positionedit=' <a class="dropdown-item positionEdit" onclick="positionEditFn('.$data->id.')" data-id="'.$data->id.'" id="dteditbtn" title="Open position edit page">
                            <i class="fa fa-edit"></i><span> Edit</span>  
                        </a>';
                }
                if($user->can('Position-Delete')){
                    $positiondelete='<a class="dropdown-item positionDelete" onclick="positionDeleteFn('.$data->id.')" data-id="'.$data->id.'" id="dtdeletebtn" title="Open position delete confirmation">
                            <i class="fa fa-trash"></i><span> Delete</span>  
                        </a>';
                }
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item positionInfo" onclick="positionInfoFn('.$data->id.')" data-id="'.$data->id.'" id="dtinfobtn" title="Open position information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$positionedit.'
                        '.$positiondelete.'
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
            'PositionName' => ['required', 'string', 'max:255',Rule::unique('positions')->ignore($findid)],
            'Department' => 'required',
            'Salary' => 'required',
            'status' => 'required|string',
        ]);

        if ($validator->passes()){
            try
            {
                $BasicVal = [
                    'PositionName' => $request->PositionName,
                    'departments_id' => $request->Department,
                    'salaries_id' => $request->Salary,
                    'Description' => $request->Description,
                    'Status' => $request->status,
                ];

                $DbData = position::where('id', $findid)->first();
                $CreatedBy = ['CreatedBy' => $user];
                $LastUpdatedBy = ['LastEditedBy' => $user];

                $position = position::updateOrCreate(['id' => $findid],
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

    public function showpositioncon($id){
        $bankcount=0;
        $cnt=0;
        $bankname=null;
        $recdata=position::findorFail($id);
        $createddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $updateddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $data = position::join('departments','positions.departments_id','=','departments.id')
        ->join('salaries','positions.salaries_id','=','salaries.id')
        ->where('positions.id', $id)->get(['positions.*','departments.DepartmentName','salaries.SalaryName',DB::raw("'$createddate' AS CreatedDateTime"),DB::raw("'$updateddate' AS UpdatedDateTime")]);

        return response()->json(['positionlist'=>$data]);       
    }

    public function deleteposition(Request $request){
        try{
            position::where('id',$request->delRecId)->delete();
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
