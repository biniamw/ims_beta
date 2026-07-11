<?php

namespace App\Http\Controllers;

use App\Models\afmembers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Response;

class AfmembersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('sales.afmembers');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function showid(){
        $afmembers=afmembers::where('cluster','Jeju')->orderBy('firstname', 'asc')->get();
        $data = [
            'afmembers'=>$afmembers,
        ];
            // $mpdf=new \Mpdf\Mpdf([
            //         'margin_left' => 10,
            //         'margin_right' => 10,
            //         'margin_top' => 32,
            //         'margin_bottom' => 25,
            //         'margin_header' => 10,
            //         'margin_footer' => 1
            //     ]);
            // $html=\View::make('sales.qrcode')->with($data);
            // $html=$html->render();
            // $mpdf->WriteHTML($html);
            // $mpdf->Output('qrocoe.pdf','I');
            return view('sales.qrcode',['afmembers'=>$afmembers,]);
    }
    public function adema(){
        $afmembers=afmembers::where('cluster','Adema')->orderBy('firstname', 'asc')->get();
        $data = [
            'afmembers'=>$afmembers,
        ];
            return view('sales.qrcode',['afmembers'=>$afmembers,]);
    }
    public function AA(){
        $afmembers=afmembers::where('cluster','AA')->orderBy('firstname', 'asc')->get();
        $data = [
            'afmembers'=>$afmembers,
        ];
            
            return view('sales.qrcode',['afmembers'=>$afmembers,]);
    }
    public function showqrcode(){
              $afmembers=afmembers::where('cluster','Jeju')->get();
            foreach($afmembers as $member){
            $data = QrCode::size(200)
                        ->format('png')
                        ->merge('/storage/logo.jpg')
                        ->errorCorrection('M')
                        ->generate(
                            $member->firstname.' '.$member->middlename.' '.$member->phone
                        );
                        $savename = $member->firstname.'-'.$member->middlename.'-'.$member->phone.'.'.'png';
                        $barcodepath = public_path() . '/qrcode/'.$savename;
                        file_put_contents($barcodepath,$data);
                         afmembers::where('id',$member->id)->update(['qrcode'=>$savename]);          
            }

             return Response::json(['success' =>'jeju is ok']);
    }
    public function ademaqrcode(){
              $afmembers=afmembers::where('cluster','Adema')->get();
            foreach($afmembers as $member){
            $data = QrCode::size(200)
                        ->format('png')
                        ->merge('/storage/logo.jpg')
                        ->errorCorrection('M')
                        ->generate(
                            $member->firstname.' '.$member->middlename.' '.$member->phone
                        );
                        $savename = $member->firstname.'-'.$member->middlename.'-'.$member->phone.'.'.'png';
                        $barcodepath = public_path() . '/qrcode/'.$savename;
                        file_put_contents($barcodepath,$data);
                         afmembers::where('id',$member->id)->update(['qrcode'=>$savename]);          
            }
            return Response::json(['success' =>'adema is ok']);
    }
    public function aaqrcode(){
             $afmembers=afmembers::where('cluster','AA')->get();
            foreach($afmembers as $member){
            $data = QrCode::size(200)
                        ->format('png')
                        ->merge('/storage/logo.jpg')
                        ->errorCorrection('M')
                        ->generate(
                            $member->firstname.' '.$member->middlename.' '.$member->phone
                        );
                        $savename = $member->firstname.'-'.$member->middlename.'-'.$member->phone.'.'.'png';
                        $barcodepath = public_path() . '/qrcode/'.$savename;
                        file_put_contents($barcodepath,$data);
                         afmembers::where('id',$member->id)->update(['qrcode'=>$savename]);          
            }
              return Response::json(['success' =>'aa is ok']);
    }
    public function memberlist()
    {
        // $afmembers=afmembers::all();
        $afmembers = afmembers::select("afmembers.id", 
                    DB::raw("CONCAT(afmembers.firstname,' ',afmembers.middlename,' ',afmembers.lastname) as full_name"),
                    "afmembers.phone", "afmembers.status","afmembers.amount","afmembers.support","afmembers.total","afmembers.qrcode"
                )
                ->get();
        return datatables()->of($afmembers)->addIndexColumn()->toJson();
    }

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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\afmembers  $afmembers
     * @return \Illuminate\Http\Response
     */
    public function show(afmembers $afmembers)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\afmembers  $afmembers
     * @return \Illuminate\Http\Response
     */
    public function edit(afmembers $afmembers)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\afmembers  $afmembers
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, afmembers $afmembers)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\afmembers  $afmembers
     * @return \Illuminate\Http\Response
     */
    public function destroy(afmembers $afmembers)
    {
        //
    }
}
