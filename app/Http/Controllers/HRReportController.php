<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Response;

class HRReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function generalAttReportIndex(Request $request){
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;

        $branch_data = DB::select('SELECT DISTINCT branches.id AS branch_id,branches.BranchName AS branch_name FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id LEFT JOIN branches ON employees.branches_id=branches.id ORDER BY branches.BranchName ASC');
        $department_data = DB::select('SELECT DISTINCT employees.branches_id,departments.id AS department_id,departments.DepartmentName AS department_name FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id LEFT JOIN departments ON employees.departments_id=departments.id ORDER BY departments.DepartmentName ASC');
        $position_data = DB::select('SELECT DISTINCT CONCAT(employees.branches_id,employees.departments_id) AS branch_department,positions.id AS position_id,positions.PositionName AS positions_name FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id LEFT JOIN positions ON employees.positions_id=positions.id ORDER BY positions.PositionName ASC');
        $employee_data = DB::select('SELECT DISTINCT CONCAT(employees.branches_id,employees.departments_id,employees.positions_id) AS branch_department_position,employees.id AS employee_id,employees.name AS employee_name,employees.EmployeeID FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id ORDER BY employees.name ASC');

        $general_att_data = [
            'branch_data' => $branch_data,
            'department_data' => $department_data,
            'position_data' => $position_data,
            'employee_data' => $employee_data
        ];

        if($request->ajax()){
            return view('hr.report.general_att_report',$general_att_data)->renderSections()['content'];
        }
        else{
            return view('hr.report.general_att_report',$general_att_data);
        }
    }

    public function fetchGeneralAttRep(Request $request){
        $validator = Validator::make($request->all(), [
            'range' => ['required','regex:/^\d{4}-\d{2}-\d{2} to \d{4}-\d{2}-\d{2}$/'],
            'branch' => 'required',
            'department' => 'required',
            'position' => 'required',
            'employee' => 'required',
        ]);
        if ($validator->passes()){
            return Response::json(['success' => 1]);
        }
        else if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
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
        //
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
