<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\conversion;
use App\Models\uom;
use App\Models\Product;
use App\Models\Category;
use Response;
use Exception;

class ConversionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     public function allpro()
     {

           // $all=Product::with('category')->get();

                // return DB::table('uoms')
                
                // ->leftjoin('conversions','conversions.FromUomID','uoms.id')
                 
                // ->select('uoms.Name','conversions.Amount')
                // ->get();
           // return view('p',compact('all'));
        //   return uom::select('oums.name')
        //         ->leftJoin('oums', 'oums.id', '=', 'conversions.FromUomID')
        //         ->leftJoin('oums', 'oums.id', '=', 'conversions.ToUomID')
        //         ->get();
       $query=DB::select('SELECT t.id,w1.Name AS fromunit,w2.Name as tounit,t.Amount,t.ActiveStatus FROM conversions AS t JOIN uoms AS w1 on w1.id=t.FromUomID JOIN uoms AS w2 on w2.id=t.ToUomID');
       // $query=DB::select('SELECT w1.Name AS fromunit,w2.Name as tounit,t.Amount FROM conversions AS t JOIN uoms AS w1 on w1.id=t.FromUomID JOIN uoms AS w2 on w2.id=t.ToUomID');
        return $query;
    }
    public function index()
    {
       return view('registry.uom');
    }

    public function showConversionData()
    {
        $conv=DB::select('SELECT t.id,w1.Name AS fromunit,w2.Name as tounit,t.Amount,t.ActiveStatus FROM conversions AS t JOIN uoms AS w1 on w1.id=t.FromUomID JOIN uoms AS w2 on w2.id=t.ToUomID');
        if(request()->ajax()) {
            return datatables()->of($conv)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $conversioneditlink='';
                $conversiondeletelink='';

                if($user->can('Conversion-edit'))
                {
                $conversioneditlink=' <a class="dropdown-item editConversion" data-id="'.$data->id.'" data-from="'.$data->fromunit.'" data-to="'.$data->tounit.'" data-amount="'.$data->Amount.'"  data-status="'.$data->ActiveStatus.'" data-toggle="modal" id="smallButton" title="Edit">
                <i class="fa fa-edit"></i><span> Edit.</span>  
                </a>';
                }

                if($user->can('Conversion-delete'))
                {
                $conversiondeletelink='<a class="dropdown-item deleteItem" data-id="'.$data->id.'" data-status="" data-toggle="modal" id="smallButton" data-target="#examplemodalConversiondelete" data-attr="" title="Delete Record">
                <i class="fa fa-trash"></i><span> Delete</span>  
               </a>';
                }


                $btn='<div class="btn-group">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                <div class="dropdown-menu">
                   '.$conversioneditlink.'
                   '.$conversiondeletelink.'
                    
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
    public function getCoversionuom()
    {
        $res=uom::where(['IsDeleted'=>1,'ActiveStatus'=>'Active'])->get();
        return Response::json(['getuoms'=>$res]);
    }

    public function getConversionVal($id)
    {
        $getConv=conversion::findorFail($id);
        return Response::json(['getConv'=>$getConv]);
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
    
            'from'=>"required|integer",
            'to'=>"required|integer|different:from",
            'amount'=>"required|",
            'cstatus'=>"required|",
        ]);

    

        if ($validator->passes()) 
        {
         
            try
            {
                $convert=new conversion;
                $convert->FromUomID=trim($request->input('from'));
                $convert->ToUomID=trim($request->input('to'));
                $convert->Amount=trim($request->input('amount'));
                $convert->ActiveStatus=trim($request->input('cstatus'));
                $convert->save();
                return Response::json(['success' => '1']);
            }
            catch(Exception $e)
            {
                return Response::json(['converror' =>  $e->getMessage()]);
            }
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
        //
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

       
        //
        $validator = Validator::make($request->all(), [
    
            'from'=>"required|integer",
             'to'=>"required|integer|different:from",
            //'to'=>"required|integer",
            'amount'=>"required|",
            'cstatus'=>"required|",
        ]);

        if ($validator->passes()) {

            $findid=trim($request->uid);
            $convert=conversion::findorFail($findid);
            $convert->FromUomID=trim($request->input('from'));
            $convert->ToUomID=trim($request->input('to'));
            $convert->Amount=trim($request->input('amount'));
            $convert->ActiveStatus=trim($request->input('cstatus'));
            $convert->save();


 return Response::json(['success' => '1']);
        }

        return Response::json(['errors' => $validator->errors()]);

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

    public function delete($id)
    {
        $convId = conversion::findorFail($id);
        if($convId!=null)
        {
       $convId->delete();
       return Response::json(['success' => 'Conversion Record Deleted success fully']);
        }
    }
}
