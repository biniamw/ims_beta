<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Andegna\DateTimeFactory;
use Andegna\DateTime as EthDateTime; 
use App\Models\companyinfo;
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
        $compId = 1;
        $compInfo = companyinfo::find($compId);
        $branch_data = DB::select('SELECT DISTINCT branches.id AS branch_id,branches.BranchName AS branch_name FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id LEFT JOIN branches ON employees.branches_id=branches.id ORDER BY branches.BranchName ASC');
        $department_data = DB::select('SELECT DISTINCT employees.branches_id,departments.id AS department_id,departments.DepartmentName AS department_name FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id LEFT JOIN departments ON employees.departments_id=departments.id ORDER BY departments.DepartmentName ASC');
        $position_data = DB::select('SELECT DISTINCT CONCAT(employees.branches_id,employees.departments_id) AS branch_department,positions.id AS position_id,positions.PositionName AS positions_name FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id LEFT JOIN positions ON employees.positions_id=positions.id ORDER BY positions.PositionName ASC');
        $employee_data = DB::select('SELECT DISTINCT CONCAT(employees.branches_id,employees.departments_id,employees.positions_id) AS branch_department_position,employees.id AS employee_id,employees.name AS employee_name,employees.EmployeeID FROM attendance_summaries LEFT JOIN employees ON attendance_summaries.employees_id=employees.id ORDER BY employees.name ASC');

        $general_att_data = [
            'compInfo' => $compInfo,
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

    public function fetchGeneralAtt(Request $request){
        $range = $_POST['range']; 
        $branch = $_POST['branch']; 
        $department = $_POST['department']; 
        $position = $_POST['position']; 
        $employee = $_POST['employee']; 
        $employee = implode(',', $employee);
        $calendarType = $_POST['calendarType'];
        $start_date = null;
        $end_date = null;

        $dateFormat = explode(' to ', $range);
        $startDate = $dateFormat[0]; 
        $endDate = $dateFormat[1];

        if($calendarType == "Ethiopian"){
            $startDatePart = explode('-', $startDate);
            $st_year = $startDatePart[0]; 
            $st_month = $startDatePart[1];
            $st_day = $startDatePart[2]; 

            $endDatePart = explode('-', $endDate);
            $en_year = $endDatePart[0]; 
            $en_month = $endDatePart[1];
            $en_day = $endDatePart[2]; 

            $start_date = Carbon::instance($this->convertToGregorianDate($st_year, $st_month, $st_day, -0)->toGregorian())->format('Y-m-d');
            $end_date = Carbon::instance($this->convertToGregorianDate($en_year, $en_month, $en_day, -0)->toGregorian())->format('Y-m-d');
        }
        else{
            $start_date = $startDate;
            $end_date = $endDate;
        }

        $query = DB::select("select employees.name,employees.EmployeeID,branches.BranchName AS branch_name,departments.DepartmentName AS department_name,positions.PositionName AS position_name,
            (select CONCAT(FLOOR(SUM(COALESCE(timetables.WorkTime, 0)) / 60), 'H ',SUM(COALESCE(timetables.WorkTime, 0)) % 60, 'M') from shiftschedule_timetables left join shiftschedules on shiftschedule_timetables.shiftschedules_id=shiftschedules.id left join timetables on shiftschedule_timetables.timetables_id=timetables.id where shiftschedules.employees_id=attendance_summaries.employees_id and shiftschedule_timetables.Date >= '$start_date' and shiftschedule_timetables.Date <= '$end_date' and shiftschedule_timetables.timetables_id>1) as duty_time,
            CONCAT(FLOOR(SUM(COALESCE(attendance_summaries.WorkingTimeAmount, 0)) / 60), 'H ',SUM(COALESCE(attendance_summaries.WorkingTimeAmount, 0)) % 60, 'M') AS working_hour,
            CONCAT(FLOOR(SUM(COALESCE(attendance_summaries.BreakTimeAmount, 0)) / 60), 'H ',SUM(COALESCE(attendance_summaries.BreakTimeAmount, 0)) % 60, 'M') AS break_hour,
            CONCAT(FLOOR(SUM(COALESCE(attendance_summaries.TotalOvertimeAmount, 0)) / 60), 'H ',SUM(COALESCE(attendance_summaries.TotalOvertimeAmount, 0)) % 60, 'M') AS total_ot_hour,
            (select CONCAT(FLOOR(SUM(COALESCE(att_summ.WorkingTimeAmount, 0)) / 60), 'H ',SUM(COALESCE(att_summ.WorkingTimeAmount, 0)) % 60, 'M') from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=13 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as offschedule_presence_hour,
            (select CONCAT(FLOOR(SUM(COALESCE(att_summ.LateCheckInTimeAmount, 0)) / 60), 'H ',SUM(COALESCE(att_summ.LateCheckInTimeAmount, 0)) % 60, 'M') from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=4 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as late_punch_in_hour,
            (select CONCAT(FLOOR(SUM(COALESCE(att_summ.EarlyCheckOutTimeAmount, 0)) / 60), 'H ',SUM(COALESCE(att_summ.EarlyCheckOutTimeAmount, 0)) % 60, 'M') from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=6 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as early_punch_out_hour,
            (select ROUND((SUM(COALESCE(att_summ.LateCheckInTimeAmount, 0)) / 60), 2) + ROUND((SUM(COALESCE(att_summ.EarlyCheckOutTimeAmount, 0)) / 60), 2) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=14 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as late_punchin_early_punchout_hour,
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=2 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as total_present,
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=1 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as total_absent, 
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=3 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as partial_present,
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=8 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as incomplete_punch, 
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=10 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as holiday,
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=9 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as day_off, 
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=15 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as works_on_holiday,
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=11 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as onleave,
            (select count(*) from attendance_summaries as att_summ where att_summ.employees_id=attendance_summaries.employees_id AND att_summ.Status=12 and att_summ.Date >= '$start_date' and att_summ.Date <= '$end_date') as works_onleave,
            (select count(*) from attendance_logs where attendance_logs.employees_id=attendance_summaries.employees_id and attendance_logs.Date >= '$start_date' and attendance_logs.Date <= '$end_date' and attendance_logs.AttType=2 and attendance_logs.is_in_range=1) as automated_punch,
            (select count(*) from attendance_logs where attendance_logs.employees_id=attendance_summaries.employees_id and attendance_logs.Date >= '$start_date' and attendance_logs.Date <= '$end_date' and attendance_logs.AttType=1 and attendance_logs.is_in_range=1) as manual_punch
            from attendance_summaries left join employees on attendance_summaries.employees_id=employees.id left join branches on employees.branches_id=branches.id left join departments on employees.departments_id=departments.id left join positions on employees.positions_id=positions.id where attendance_summaries.employees_id in($employee) and attendance_summaries.Date>='$start_date' and attendance_summaries.Date<='$end_date' group by attendance_summaries.employees_id order by employees.name");
        
            return datatables()->of($query)->addIndexColumn()->toJson();
    }

    private function convertToGregorianDate(int $year, int $month, int $day, int $offset){
        $ethDate = DateTimeFactory::of($year, $month, $day);
        $gregorianDate = Carbon::instance($ethDate->toGregorian())->addDays($offset);

        return DateTimeFactory::fromDateTime($gregorianDate);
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
