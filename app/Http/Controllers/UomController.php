<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\uom;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Response;
use Exception;

class UomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $uoms=uom::all();
        return view('registry.uom',compact('uoms'));
    }

    public function showUOMData()
    {
        $uom=DB::select('SELECT * FROM uoms WHERE uoms.IsDeleted=1 ORDER BY uoms.id DESC');
        if(request()->ajax()) {
            return datatables()->of($uom)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $uomeditlink='';
                $uomdeletelink='';
                if($user->can('UOM-Edit')){
                $uomeditlink='<a class="dropdown-item showItem" data-id="'.$data->id.'" data-name="'.$data->Name.'"  data-status="'.$data->ActiveStatus.'" data-toggle="modal" id="smallButton" data-target="#examplemodal-edit" title="Edit">
                <i class="fa fa-edit"></i><span> Edit</span>  
            </a>';
            }
            if($user->can('UOM-Delete')){
                $uomdeletelink='<a class="dropdown-item deleteItem" data-id="'.$data->id.'" data-status="" data-toggle="modal" id="smallButton" data-target="#examplemodal-delete" data-attr="" title="Delete Record">
                <i class="fa fa-trash"></i><span> Delete</span>  
            </a>';
        }
                $btn='<div class="btn-group">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu">
                    '.$uomeditlink.'
                    '.$uomdeletelink.'
                    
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
        $validator = Validator::make($request->all(), [
            'name' => ['required','max:255','min:2','unique:uoms'],
            'status' => ['required','string','max:255','min:2'],
            
        ]);
         if ($validator->passes()) {
          $uom=new uom;
          $uom->Name=trim($request->input('name'));
          // $post->user_id=auth()->user()->id;
          $uom->ActiveStatus=trim($request->input('status'));
          $uom->IsDeleted=1;
          $uom->save();
          return Response::json(['success' => '1']);
         }
        return Response::json(['errors' => $validator->errors()]);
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
        $uom=uom::findOrFail($id);
        return view ('registry.oumedit')->with('uom',$uom);
       // Route::get('/oumedit/{id}','UomController@edit');
    }

    public function getbyid($id)
    {
        $getid=uom::findOrFail($id);
        return Response::json($getid);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $findid=$request->id;
        $uom=uom::find($findid);
        $validator = Validator::make($request->all(), [
            'name'=>"required|min:2|max:255|unique:uoms,Name,$findid",
            'status'=>"required|min:2|max:255",
        ]);
        if ($validator->passes()) 
        {
            $uom->Name=trim($request->input('name'));
            $uom->ActiveStatus=trim($request->input('status'));
            $uom->IsDeleted=1;
            $uom->save();
            return Response::json(['success' => '1']);
        }
        else
        {
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    
    public function delete($id)
    {
        
        $parent=DB::select('select * from regitems where MeasurementId='.$id.''); 
        $parentconverse=DB::select('select * from conversions where ToUomID='.$id.''); 
        
            if($parent==null&&$parentconverse==null)
            {
                try{
                $uom = uom::find($id);
                $uom->delete();
                return Response::json(['success' => 'Measurement Record Deleted success fully']);
                }
               catch(Exception $e)
                {
                    return Response::json(['dberrors' =>  $e->getMessage()]);
                }
            }
        
       
       return Response::json(['errors' => 'Impossible To delete This measurement']);
        
       
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request  $request)
    {
        $id=$request->id;
        $delete=$request->all();
        $deletuom=uom::findorFail($id);
        $deletuom->delete();
    }
}
