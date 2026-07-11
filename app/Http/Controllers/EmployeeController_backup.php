<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\branch;
use App\Models\department;
use App\Models\position;
use App\Models\salary;
use App\Models\employee;
use App\Models\employementtype;
use App\Models\membership;
use App\Models\employe;
use App\Models\Country;
use App\Models\City;
use App\Models\Subcity;
use App\Models\shift;
use App\Models\device;
use App\Models\bank;
use App\Models\User;
use App\Models\mqttmessage;
use App\Models\hr_leavetype;
use App\Models\hr_employee_leave;
use App\Models\salarydetail;
use App\Models\hr_employee_salary;
use App\Models\emp_leavealloc;
use App\Models\hr_leave_transaction;
use App\Models\actions;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\model_has_role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Response;
use Yajra\Datatables\Datatables;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Carbon\Carbon;
use Storage;
use File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PhpMqtt\Client\Facades\MQTT;
use PhpMqtt\Client\Examples\Shared\SimpleLogger;
use PhpMqtt\Client\Exceptions\MqttClientException;
use PhpMqtt\Client\MqttClient;
use Psr\Log\LogLevel;
use Image;
use Hash;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;
        $currentdate = Carbon::today()->toDateString();
        $countrynat = Country::get(["name", "id"]);
        $country = Country::where("name","Ethiopia")->get(["name", "id"]);
        $city = City::get(["city_name", "id"]);
        $subcity=Subcity::orderBy("subcity_name","ASC")->get(["city_id","subcity_name", "id"]);
        $branch = branch::orderBy("BranchName","ASC")->where("Status","Active")->get(["BranchName","id"]);
        $department = department::orderBy("DepartmentName","ASC")->where("Status","Active")->where("id",">",1)->get(["DepartmentName","id"]);
        $position = position::orderBy("PositionName","ASC")->where("Status","Active")->get(["PositionName","departments_id","id"]);
        $salary = salary::orderBy("SalaryName","ASC")->where("Status","Active")->where("IsFixed",1)->get(["SalaryName","id"]);
        $shift = shift::orderBy("ShiftName","ASC")->where("Status","Active")->get(["ShiftName","id"]);
        $employee = employee::orderBy("name","ASC")->where("Status","Active")->get(["name","id"]);
        $employment = employementtype::orderBy("EmploymentTypeName","ASC")->where("Status","Active")->get(["EmploymentTypeName","id"]);
        $devices = device::where("Status","Active")->whereIn("devicetype",[4])->where("id",">",1)->get(["id", "DeviceName"]);
        $banks = bank::where("Status","Active")->get(["id", "BankName"]);
        $roles = Role::where('id','>',1)->where('role_type',1)->pluck('name','name')->all();
        $hrleavetype = hr_leavetype::orderBy("LeaveType","ASC")->where("Status","Active")->where("RequiresBalance","Yes")->get(["id","LeaveType","LeavePaymentType"]);
        $earningsalary=DB::select('SELECT * FROM salarytypes WHERE salarytypes.SalaryType="Earnings" AND salarytypes.Status="Active"');
        $deductionsalary=DB::select('SELECT * FROM salarytypes WHERE salarytypes.SalaryType="Deductions" AND salarytypes.Status="Active"');
        $branchfilter = DB::select('SELECT DISTINCT branches.id,branches.BranchName FROM employees LEFT JOIN branches ON employees.branches_id=branches.id ORDER BY branches.BranchName ASC');        
        $departmentfilter = DB::select('SELECT DISTINCT departments.id,departments.DepartmentName FROM employees LEFT JOIN departments ON employees.departments_id=departments.id WHERE departments.id>1 ORDER BY departments.DepartmentName ASC');  
        if($request->ajax()) {
            return view('hr.setup.employee',['branch'=>$branch,'department'=>$department,'position'=>$position,'salary'=>$salary,'shift'=>$shift,
            'employee'=>$employee,'employment'=>$employment,'countrynat'=>$countrynat,'country'=>$country,'city'=>$city,'subcity'=>$subcity,
            'devices'=>$devices,'banks'=>$banks,'roles'=>$roles,'currentdate'=>$currentdate,'hrleavetype'=>$hrleavetype,'earningsalary'=>$earningsalary,
            'deductionsalary'=>$deductionsalary,'branchfilter'=>$branchfilter,'departmentfilter'=>$departmentfilter])->renderSections()['content'];
        }
        else{
            return view('hr.setup.employee',['branch'=>$branch,'department'=>$department,'position'=>$position,'salary'=>$salary,'shift'=>$shift,
            'employee'=>$employee,'employment'=>$employment,'countrynat'=>$countrynat,'country'=>$country,'city'=>$city,'subcity'=>$subcity,
            'devices'=>$devices,'banks'=>$banks,'roles'=>$roles,'currentdate'=>$currentdate,'hrleavetype'=>$hrleavetype,'earningsalary'=>$earningsalary,
            'deductionsalary'=>$deductionsalary,'branchfilter'=>$branchfilter,'departmentfilter'=>$departmentfilter]);
        }
    }


    public function employeelist()
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $users=Auth()->user();
        $employelists=DB::select('SELECT employees.id,employees.EmployeeID,employees.name,branches.BranchName,departments.DepartmentName,positions.PositionName,salaries.SalaryName,emp.name AS LineManager,employementtypes.EmploymentTypeName,employees.Gender,employees.Status,employees.ActualPicture,employees.BiometricPicture FROM employees INNER JOIN branches ON employees.branches_id=branches.id INNER JOIN departments ON employees.departments_id=departments.id INNER JOIN positions ON employees.positions_id=positions.id INNER JOIN salaries ON employees.salaries_id=salaries.id INNER JOIN employees AS emp ON employees.employees_id=emp.id INNER JOIN employementtypes ON employees.employementtypes_id=employementtypes.id WHERE employees.id>1 ORDER BY employees.id DESC');
        if(request()->ajax()) {
            return datatables()->of($employelists)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $employeedit='';
                $employeedelete='';
                $leaveallocation='';
                $payrollsetting='';
                if($user->can('Employee-Edit')){
                    $employeedit=' <a class="dropdown-item empEdit" onclick="empEditFn('.$data->id.')" data-id="dteditbtn'.$data->id.'" id="dteditbtn'.$data->id.'" title="Open employee edit page">
                           <span><i class="fa fa-edit"></i> Edit</span>  
                        </a>';
                }
                if($user->can('Employee-Delete')){
                    $employeedelete='<a class="dropdown-item empDelete" onclick="empDeleteFn('.$data->id.')" data-id="dtdeletebtn'.$data->id.'" id="dtdeletebtn'.$data->id.'" title="Open employee delete confirmation">
                            <span><i class="fa fa-trash"></i> Delete</span>  
                        </a>';
                }
                if($user->can('Leave-Allocation-View')){
                    $leaveallocation='<a class="dropdown-item leaveAlloc" onclick="leaveAllocFn('.$data->id.')" data-id="leavealloc'.$data->id.'" id="leavealloc'.$data->id.'" title="Open leave allocation form">
                           <span><i class="fas fa-tasks"></i> Manage Leave Allocation</span>  
                        </a>';
                }
                if($user->can('Manage-Payroll-Setting')){
                    $payrollsetting='<a class="dropdown-item payrollSetting" onclick="payrollSettingFn('.$data->id.')" data-id="payrollsetting'.$data->id.'" id="payrollsetting'.$data->id.'" title="Open payroll setting form">
                           <span><i class="fas fa-file-invoice"></i> Payroll Setting</span>  
                        </a>';
                }
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item empInfo" onclick="empInfoFn('.$data->id.')" data-id="empInfo'.$data->id.'" id="dtinfobtn'.$data->id.'" title="Open employee information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$employeedit.'
                        '.$employeedelete.'
                        '.$leaveallocation.'
                        '.$payrollsetting.'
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
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $settings = DB::table('settings')->latest()->first();
        $rprefix=$settings->HrEmployeePrefix;
        $rnumber=$settings->HrEmployeeNumber;
        $rnumberPadding=sprintf("%06d", $rnumber);
        $employeeid=$rprefix.$rnumberPadding;
        $defpic=$settings->defaultpic;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $headerid=$request->recId;
        $findid=$request->recId;
        $supervisorid=$request->SupervisorOrImmedaiteManager;
        $parentManagerErrFlag=0;
        $curdate=Carbon::today()->toDateString();
        $bankid=null;
        $actualPhoto=null;
        $bioPhotos=null;

        $resumeFiles=null;
        $workExpFiles=null;
        $awardFiles=null;
        $trainingFiles=null;
        $recFiles=null;
        $otherFiles=null;
        $picidName=null;

        $rightthumb="";
        $rightindex="";
        $rightmiddle="";
        $rightring="";
        $rightpicky="";
        $leftthumb="";
        $leftindex="";
        $leftmiddle="";
        $leftring="";
        $leftpicky="";
        $enrolldev=$request->EnrollDevice;
        $faceids=$request->faceidencoded;
        $uuid = Str::uuid()->toString();
        $userstatus="";
        $empid=null;
        $accstatus=null;
        $leavetypesdata=[];
        $mquuid = Str::uuid()->toString();
        $currtime=Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('H');

        $validator = Validator::make($request->all(), [
            'FirstName'  => ['required','min:2','max:100','regex:/^([a-zA-Z]+)(\s[a-zA-Z]+)*$/'],
            'MiddleName'  => ['required','min:2','max:100','regex:/^([a-zA-Z]+)(\s[a-zA-Z]+)*$/'],
            'LastName'  => ['required','min:2','max:100','regex:/^([a-zA-Z]+)(\s[a-zA-Z]+)*$/'],
            'name' => ['required',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'Branch' => 'required',
            'Department' => 'required',
            'Position' => 'required',
            'Salary' => 'required_if:UseCustomizedSalary,0',
            'SupervisorOrImmedaiteManager'=>'required',
            'EmploymentType'=>'required',
            'HiredDate'=>'required',
            'status'=>'required',

            'gender'=>'required',
            'Dob'=>'required|before:-15 years',
            'Tin' => ['nullable','regex:/^(\d{10}|\d{13})$/',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'nationality'=>'required',
            'MartialStatus'=>'required',
            'country' => 'required',
            'city' => 'required',
            'subcity' => 'required',
            'Woreda'=>'required',
            'MobileNumber' => ['regex:/^([0-9\s\-\+\(\)]*)$/','digits_between:10,12','required',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'OfficePhoneNumber' => ['regex:/^([0-9\s\-\+\(\)]*)$/','digits_between:10,12','nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'Email' => ['nullable','regex:/(.+)@(.+)\.(.+)/i',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'PassportNumber' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'ResidanceIdNumber' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'NationalIdNumber' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'DrivingLicenseNumber' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'Postcode' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'imageUpload'=> 'mimes:jpg,jpeg,png|nullable',

            'AccessStatus'=>'required',
            'AccessRole'=>'required_if:AccessStatus,Enable',

            'EnableAttendance'=>'required',
            'EnableHoliday'=>'required',

            'GuarantorName'=>'nullable',
            'GuarantorPhone' => ['regex:/^([0-9\s\-\+\(\)]*)$/','digits_between:10,12','nullable','different:MobileNumber,OfficePhoneNumber'],

            'PIN' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'CardNumber' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($findid)
            ],
            'EnrollDevice'=>'required',
            'bioImageUpload'=> 'mimes:jpg,jpeg,png|nullable',

            'ResumeFileName'=> 'nullable',
            'resumeFile'=> 'mimes:pdf|nullable',
            'workExpFile'=> 'mimes:pdf,jpg,jpeg,png|nullable',
            'awardFile'=> 'mimes:pdf,jpg,jpeg,png|nullable',
            'trainingFile'=> 'mimes:pdf,jpg,jpeg,png|nullable',
            'recFile'=> 'mimes:pdf,jpg,jpeg,png|nullable',
            'otherFile'=> 'mimes:pdf,jpg,jpeg,png|nullable',
            'SignedDocFileName'=> 'required',
            'signedContract'=> 'mimes:pdf|nullable',

            'SignDate'=>'required_if:EmploymentType,2',
            'RenewDate'=>'required_if:EmploymentType,2',
            'ContractDuration' => 'required_if:EmploymentType,2'
        ]);
        
        if($findid==$supervisorid){
            $parentManagerErrFlag=1;
        }

        if ($validator->passes() && $parentManagerErrFlag==0) {

            DB::beginTransaction();
            
            try{
                $mquuid = Str::uuid()->toString();
                $mqt=new mqttmessage;
                $mqtt = MQTT::connection();

                if ($request->file('imageUpload')) {
                    $file = $request->file('imageUpload');
                    $actualPhoto = "".time() . 'bimg.' . $request->file('imageUpload')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/HrEmployee';
                    $pathnameIdentification='/storage/uploads/HrEmployee/'.$actualPhoto;
                    $file->move($pathIdentification, $actualPhoto);
                }
                if($request->file('imageUpload')==''){
                    $actualPhoto=$request->actualPhoto;
                }

                // if ($request->file('bioImageUpload') || faceidencodedvar!=null) {
                //     $file = $request->file('bioImageUpload');
                //     $bioPhotos = time() . 'bimg.' . $request->file('bioImageUpload')->extension();
                //     $pathIdentification = public_path() . '/storage/uploads/BioEmployee';
                //     $pathnameIdentification='/storage/uploads/BioEmployee/'.$bioPhotos;
                //     $file->move($pathIdentification, $bioPhotos);
                // }
                // if($request->file('bioImageUpload')=='' &&  faceidencodedvar==null){
                //     $bioPhotos=$request->bioPhoto;
                // }

                if($faceids!=null){
                    $img = $faceids;
                    $image_parts = explode(";base64,", $img);
                    $image_type_aux = explode("image/", $image_parts[0]);
                    $image_type = $image_type_aux[1];
                    
                    $image_base64 = base64_decode($image_parts[1]);
                    
                    $bioPhotos = uniqid() . '.jpg';
                    $pathIdentificationpic = public_path() .'/storage/uploads/BioEmployee/'.$bioPhotos;
                    $pathnameIdentificationpic='/storage/uploads/BioEmployee/'.$bioPhotos;
                    Image::make($image_base64)->resize(140, 140)->save($pathIdentificationpic);
                }
                if($request->file('bioImageUpload')=='' && $faceids==null){
                    $bioPhotos=$request->bioPhoto;
                }

                if ($request->file('resumeFile')) {
                    $file = $request->file('resumeFile');
                    $resumeFiles = time() . 'res.' . $request->file('resumeFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/ResumeDoc';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/ResumeDoc/'.$resumeFiles;
                    $file->move($pathIdentification, $resumeFiles);
                }
                if($request->file('resumeFile')==''){
                    $resumeFiles=$request->ResumeFileName;
                }

                if ($request->file('workExpFile')) {
                    $file = $request->file('workExpFile');
                    $workExpFiles = time() . 'wexp.' . $request->file('workExpFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/WorkExpDoc';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/WorkExpDoc/'.$workExpFiles;
                    $file->move($pathIdentification, $workExpFiles);
                }
                if($request->file('workExpFile')==''){
                    $workExpFiles=$request->WorkexpFileName;
                }

                if ($request->file('awardFile')) {
                    $file = $request->file('awardFile');
                    $awardFiles = time() . 'awd.' . $request->file('awardFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/AwardFile';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/AwardFile/'.$awardFiles;
                    $file->move($pathIdentification, $awardFiles);
                }
                if($request->file('awardFile')==''){
                    $awardFiles=$request->awardFileName;
                }

                if ($request->file('trainingFile')) {
                    $file = $request->file('trainingFile');
                    $trainingFiles = time() . 'trn.' . $request->file('trainingFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/TrainingFile';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/TrainingFile/'.$trainingFiles;
                    $file->move($pathIdentification, $trainingFiles);
                }
                if($request->file('trainingFile')==''){
                    $trainingFiles=$request->trainingFileName;
                }

                if ($request->file('recFile')) {
                    $file = $request->file('recFile');
                    $recFiles = time() . 'rec.' . $request->file('recFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/RecommendationFile';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/RecommendationFile/'.$recFiles;
                    $file->move($pathIdentification, $recFiles);
                }
                if($request->file('recFile')==''){
                    $recFiles=$request->recFileName;
                }

                if ($request->file('otherFile')) {
                    $file = $request->file('otherFile');
                    $otherFiles = time() . 'oth.' . $request->file('otherFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/OtherFile';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/OtherFile/'.$otherFiles;
                    $file->move($pathIdentification, $otherFiles);
                }
                if($request->file('otherFile')==''){
                    $otherFiles=$request->otherFileName;
                }

                if ($request->file('signedContract')) {
                    $file = $request->file('signedContract');
                    $signeddocfile = time() . 'sdoc.' . $request->file('signedContract')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/SignedDocFile';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/SignedDocFile/'.$signeddocfile;
                    $file->move($pathIdentification, $signeddocfile);
                }
                if($request->file('signedContract')==''){
                    $signeddocfile=$request->SignedDocFileName;
                }

                if ($request->file('guarantorFile')) {
                    $file = $request->file('guarantorFile');
                    $guarantordoc = time() . 'sdoc.' . $request->file('guarantorFile')->extension();
                    $pathIdentification = public_path() . '/storage/uploads/EmployeeDocumets/GuarantorDocument';
                    $pathnameIdentification='/storage/uploads/EmployeeDocumets/GuarantorDocument/'.$guarantordoc;
                    $file->move($pathIdentification, $guarantordoc);
                }
                if($request->file('guarantorFile')==''){
                    $guarantordoc=$request->GuarantorFileName;
                }

                $DbData = employee::where('id', $findid)->first();
                if($findid!=null){
                    $employeeid=$DbData->EmployeeID;
                }

                $BasicVal = [
                    'name'=>$request->name,
                    'EmployeeID'=>$employeeid,
                    'FirstName'=>$request->FirstName,
                    'MiddleName'=>$request->MiddleName,
                    'LastName'=>$request->LastName,
                    'branches_id'=>$request->Branch,
                    'departments_id'=>$request->Department,
                    'positions_id'=>$request->Position,
                    'employementtypes_id'=>$request->EmploymentType,
                    'employees_id'=>$request->SupervisorOrImmedaiteManager,
                    'HiredDate'=>$request->HiredDate,
                    'GeneralMemo'=>$request->Description,
                    'Status'=>$request->status,
                    'Gender'=>$request->gender,
                    'Dob'=>$request->Dob,
                    'Tin'=>$request->Tin,
                    'Nationality'=>$request->nationality,
                    'MartialStatus'=>$request->MartialStatus,
                    'Country'=>$request->country,
                    'cities_id'=>$request->city,
                    'subcities_id'=>$request->subcity,
                    'Woreda'=>$request->Woreda,
                    'MobileNumber'=>$request->MobileNumber,
                    'OfficePhoneNumber'=>$request->OfficePhoneNumber,
                    'Email'=>$request->Email,
                    'PassportNumber'=>$request->PassportNumber,
                    'ResidanceIdNumber'=>$request->ResidanceIdNumber,
                    'NationalIdNumber'=>$request->NationalIdNumber,
                    'DrivingLicenseNumber'=>$request->DrivingLicenseNumber,
                    'Postcode'=>$request->Postcode,
                    'Address'=>$request->Address,
                    'PersonalMemo'=>$request->PersonalMemo,
                    'ActualPicture'=>$actualPhoto,
                    'AccessStatus'=>$request->AccessStatus,
                    'AccessRole'=>$request->AccessRole,
                    'AccessMemo'=>$request->AccessMemo,
                    'EnableAttendance'=>$request->EnableAttendance,
                    'EnableHoliday'=>$request->EnableHoliday,
                    'AttendanceMemo'=>$request->AttendanceMemo,
                    'EmergencyName'=>$request->EmergencyName,
                    'EmergencyPhone'=>$request->EmergencyPhone,
                    'EmergencyAddress'=>$request->EmergencyAddress,
                    'EmergencyMemo'=>$request->EmergencyMemo,
                    'GuarantorName'=>$request->GuarantorName,
                    'GuarantorPhone'=>$request->GuarantorPhone,
                    'GuarantorAddress'=>$request->GuarantorAddress,
                    'PIN'=>$request->PIN,
                    'CardNumber'=>$request->CardNumber,
                    'devices_id'=>$request->EnrollDevice,
                    'BiometricMemo'=>$request->BiometricMemo,
                    'BiometricPicture'=>$bioPhotos,
                    'PersonUUID'=> $uuid,
                    'LeftThumb'=> $request->LeftThumbVal,
                    'LeftIndex'=> $request->LeftIndexVal,
                    'LeftMiddle'=> $request->LeftMiddelVal,
                    'LeftRing'=> $request->LeftRingVal,
                    'LeftPinky'=> $request->LeftPickyVal,
                    'RightThumb'=> $request->RightThumbVal,
                    'RightIndex'=> $request->RightIndexVal,
                    'RightMiddle'=> $request->RightMiddleVal,
                    'RightRing'=> $request->RightRingVal,
                    'RightPinky'=> $request->RightPickyVal,
                    
                    'ResumeDocument'=>$resumeFiles,
                    'WorkExpDocument'=>$workExpFiles,
                    'AwardDocument'=>$awardFiles,
                    'TrainingDocument'=>$trainingFiles,
                    'RecommendationDocument'=>$recFiles,
                    'OtherDocument'=>$otherFiles,
                    'DocumentMemo'=>$request->DocumentationMemo,
                    'ContractSignDate'=>$request->SignDate,
                    'RenewDate'=>$request->RenewDate,
                    'ContractDuration'=>$request->ContractDuration,
                    'ContractMemo'=>$request->ContractMemo,
                    'SignedContractDocument'=>$signeddocfile,
                    'GuarantorDocument'=>$guarantordoc,
                ];
                
                $CreatedBy = ['CreatedBy' => $user,'salaries_id'=>1,'banks_id'=>1];
                $LastUpdatedBy = ['LastEditedBy' => $user];

                $employees = employee::updateOrCreate(['id' => $findid],
                    array_merge($BasicVal, $DbData ? $LastUpdatedBy : $CreatedBy),
                );

                if($request->UseCustomizedSalary==0){
                    hr_employee_salary::where('employees_id',$findid)->delete();
                }
                if($request->UseCustomizedSalary==1){
                    foreach ($request->rowsal as $key => $value){
                        $salarytypedata[(int)$value['salarytype_id']] = 
                        [ 
                            'EarningAmount' =>(float)$value['EarningAmount'],
                            'DeductionAmount'=>(float)$value['DeductionAmount'],
                            'Remark'=>$value['Remark'],
                            'Status'=>$value['Status'],
                        ];
                    }
                    $employees->negsalarytype()->sync($salarytypedata);
                }

                if($findid==null){
                    $emp=employee::where('EmployeeID','=',$employeeid)->firstOrFail();
                    $empid=$emp->id;
                    $firstn=ucwords($request->FirstName);
                    $middlen=ucwords($request->MiddleName).ucwords($request->LastName);
                    $middlename=$middlen[0];
                    $username=$firstn.$middlename;
                    $countname = DB::table('users')->where('users.username','=',$username)->get();
                    $getcountnme = $countname->count();
                    
                    if($getcountnme>0){
                        $midnamecnt=strlen($middlen);
                        for($i=1;$i<=$midnamecnt;$i++){
                            $k=$i+1;
                            $middlename=substr($middlen,0,$k);
                            $username=$firstn.$middlename;
                            $countname = DB::table('users')->where('users.username','=',$username)->get();
                            $getcountnme = $countname->count();
                            if($getcountnme==0){
                                $i=$midnamecnt+1;
                            }
                        }
                    }
                    if ($request->AccessStatus=="Enable"){
                        $userstatus="Active";
                        $accstatus=0;
                    }
                    if ($request->AccessStatus=="Disable"){
                        $userstatus="Inactive";
                        $accstatus=1;
                    }

                    $user=User::updateOrCreate(['empid' => $request->findid],
                    [
                        'FullName' =>$request->name,
                        'username' => $username,
                        'email' => $request->Email,
                        'password' =>Hash::make("123456"),
                        'phone' => $request->MobileNumber,
                        'AlternatePhone' => $request->OfficePhoneNumber,
                        'Address' => $request->Address,
                        'Nationality' =>$request->nationality,
                        'Gender' => $request->gender,
                        'Status' => $userstatus,
                        'usertype' => "",
                        'ChangePass' => "0",
                        'IsPurchaser' => "0",
                        'accstatus' => $accstatus,
                        'empid' => $empid,
                    ]);
                    $user->assignRole($request->input('AccessRoleCbx'));

                    $updn=DB::select('UPDATE settings SET HrEmployeeNumber=HrEmployeeNumber+1 WHERE id=1');
                }

                if($findid!=null){
                    if ($request->AccessStatus=="Enable"){
                        $userstatus="Active";
                        $accstatus=0;
                    }
                    if ($request->AccessStatus=="Disable"){
                        $userstatus="Inactive";
                        $accstatus=1;
                    }

                    User::where('empid',$findid)->update(['FullName'=>$request->name,'email'=>$request->Email,'phone'=>$request->MobileNumber,
                    'AlternatePhone'=>$request->OfficePhoneNumber,'Address'=>$request->Address,'Nationality'=>$request->nationality,'Gender'=>$request->gender,
                    'accstatus'=>$accstatus,'Status'=>$userstatus]);
                }

                if($request->LeftThumbVal==null || $request->LeftThumbVal==""){
                    $leftthumb="";
                }
                if($request->LeftThumbVal!=null && $request->LeftThumbVal!=""){
                    $leftthumb=$request->LeftThumbVal;
                }

                if($request->LeftIndexVal==null || $request->LeftIndexVal==""){
                    $leftindex="";
                }
                if($request->LeftIndexVal!=null && $request->LeftIndexVal!=""){
                    $leftindex=$request->LeftIndexVal;
                }

                if($request->LeftMiddelVal==null || $request->LeftMiddelVal==""){
                    $leftmiddle="";
                }
                if($request->LeftMiddelVal!=null && $request->LeftMiddelVal!=""){
                    $leftmiddle=$request->LeftMiddelVal;
                }

                if($request->LeftRingVal==null || $request->LeftRingVal==""){
                    $leftring="";
                }
                if($request->LeftRingVal!=null && $request->LeftRingVal!=""){
                    $leftring=$request->LeftRingVal;
                }

                if($request->LeftPickyVal==null || $request->LeftPickyVal==""){
                    $leftpicky="";
                }
                if($request->LeftPickyVal!=null && $request->LeftPickyVal!=""){
                    $leftpicky=$request->LeftPickyVal;
                }

                if($request->RightThumbVal==null || $request->RightThumbVal==""){
                    $rightthumb="";
                }
                if($request->RightThumbVal!=null && $request->RightThumbVal!=""){
                    $rightthumb=$request->RightThumbVal;
                }

                if($request->RightIndexVal==null || $request->RightIndexVal==""){
                    $rightindex="";
                }
                if($request->RightIndexVal!=null && $request->RightIndexVal!=""){
                    $rightindex=$request->RightIndexVal;
                }

                if($request->RightMiddleVal==null || $request->RightMiddleVal==""){
                    $rightmiddle="";
                }
                if($request->RightMiddleVal!=null && $request->RightMiddleVal!=""){
                    $rightmiddle=$request->RightMiddleVal;
                }

                if($request->RightRingVal==null || $request->RightRingVal==""){
                    $rightring="";
                }
                if($request->RightRingVal!=null && $request->RightRingVal!=""){
                    $rightring=$request->RightRingVal;
                }

                if($request->RightPickyVal==null || $request->RightPickyVal==""){
                    $rightpicky="";
                }
                if($request->RightPickyVal!=null && $request->RightPickyVal!=""){
                    $rightpicky=$request->RightPickyVal;
                }


                if($enrolldev>1){
                    if($request->file('bioPhoto')==''){
                        if($bioPhotos!=null){
                            $pathIdentificationpic = public_path().'/storage/uploads/BioEmployee/'.$bioPhotos;
                            $imagepath = public_path().'/storage/uploads/BioEmployee/'.$bioPhotos;
                            $picdata = "data:image/jpeg;base64,".base64_encode((file_get_contents($imagepath)));
                        }
                        if($bioPhotos==null){
                            $picdata=$defpic;
                        }
                    }
                    if($request->file('bioPhoto')!=''){
                        $pathIdentificationpic = public_path().'/storage/uploads/BioEmployee/'.$bioPhotos;
                        $imagepath = public_path().'/storage/uploads/BioEmployee/'.$bioPhotos;
                        $picdata = "data:image/jpeg;base64,".base64_encode((file_get_contents($imagepath)));
                    }

                    $fullip=null;
                    $memid=null;
                    $gender=null;
                    $persontype=null;

                    $memid=$employees->id;
                    
                    $dev=device::findorFail($enrolldev);
                    $devid=$dev->DeviceId;
                    $devip=$dev->IpAddress;
                    $devport=$dev->Port;
                    $devuname=$dev->Username;
                    $devpass=$dev->Password;

                    if($request->gender=="Male"){
                        $gender=0;
                    }
                    if($request->gender=="Female"){
                        $gender=1;
                    }

                    if($request->Status=="Active"){
                        $persontype=1;
                    }
                    if($request->Status!="Active"){
                        $persontype=0;
                    }
                    $curdate=Carbon::today()->toDateString();

                    $topic="mqtt/face/".$dev->DeviceId;
                    $topicrec="mqtt/face/".$dev->DeviceId."/Ack";

                    $msgs='{
                        "operator": "EditPerson",
                        "messageId":"MessageID-EditPerson-'.$uuid.'",
                        "info":
                        {
                            "facesluiceId":"'.$dev->DeviceId.'",
                            "customId":"'.$memid.'",
                            "personType":"'.$persontype.'",
                            "name":"'.$request->name.'",
                            "gender":"'.$gender.'",
                            "birthday":"'.$request->Dob.'",
                            "telnum1":"'.$request->MobileNumber." , ".$request->OfficePhoneNumber.'",
                            "address":"'.$request->Location.'",
                            "PersonUUID":"'.$uuid.'",
                            "pic":"'.$picdata.'", 
                        },
                    }';

                    $mqtt->registerLoopEventHandler(function (MqttClient $mqtts, float $elapsedTime) {
                        if ($elapsedTime >= 8) {
                            $mqtts->interrupt();
                        }
                    });

                    $mqtt->publish($topic,$msgs,2);
                    $mqtt->loop(true);

                }

                $actions = $findid == null ? "Created" : "Edited";
                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"employee",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);

                DB::commit();
                return Response::json(['success' =>1]);
            }
            catch(Exception $e)
            {
                DB::rollBack();
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }

        
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
        if($parentManagerErrFlag==1){
            return Response::json(['errflag'=>462]);
        }
    }

    public function getRoleData(){
        $user = Auth()->user()->username;
        $userid = Auth()->user()->id;
        $roles = Role::where('id','>',$uid = $userid == 1 ? 0 : 1)->where('status',"Active")->orderBy('name','ASC')->get();
        $shopdata = DB::select('SELECT * FROM stores WHERE stores.type="Shop" AND stores.ActiveStatus="Active" ORDER BY stores.Name ASC');
        $storedata = DB::select('SELECT * FROM stores WHERE stores.type="Store" AND stores.ActiveStatus="Active" ORDER BY stores.Name ASC');
        return response()->json(['roles' => $roles,'shopdata' => $shopdata,'storedata' => $storedata]);
    }
    
    public function showemployeecon($id){
        $bankcount=0;
        $cnt=0;
        $bankname=null;
        $userid=null;
        $roleid=null;
        $rolename=null;
        $picidName=null;
        $picdata=null;
        $recdata=employee::findorFail($id);
        $salaryid= $recdata->salaries_id;
        $negflag=$recdata->UpdateSalaryFlag;
        $picidName=$recdata->BiometricPicture;
        $createddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->created_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');
        $updateddate = Carbon::createFromFormat('Y-m-d H:i:s', $recdata->updated_at)->settings(['timezone' => 'Africa/Addis_Ababa'])->format('Y-m-d @ g:i:s A');

        $userprop = DB::table('users')->where('users.empid','=',$id)->get();
        foreach($userprop as $userprop){
            $userid=$userprop->id;
        }
        
        $countrole = DB::table('model_has_roles')->where('model_has_roles.model_id','=',$userid)->get();
        foreach($countrole as $countrole){
            $roleid=$countrole->role_id;
        }
      
        $roleprop=Role::findorFail($roleid);
        $rolename=$roleprop->name;

        $data = employee::join('branches','employees.branches_id','=','branches.id')
        ->join('departments','employees.departments_id','=','departments.id')
        ->join('positions','employees.positions_id','=','positions.id')
        ->join('salaries','employees.salaries_id','=','salaries.id')
        ->join('employementtypes','employees.employementtypes_id','=','employementtypes.id')
        ->join('cities', 'employees.cities_id', '=', 'cities.id')
        ->join('subcities', 'employees.subcities_id', '=', 'subcities.id')
        ->join('devices', 'employees.devices_id', '=', 'devices.id')
        ->join('banks', 'employees.banks_id', '=', 'banks.id')
        ->join('employees AS emp','employees.employees_id','=','emp.id')
        ->where('employees.id', $id)
        ->get(['employees.*','branches.BranchName','departments.DepartmentName','emp.name AS Supervisor',
        'employementtypes.EmploymentTypeName','positions.PositionName','salaries.SalaryName',
        'salaries.TaxableEarning','salaries.NonTaxableEarning','salaries.TotalEarnings','salaries.TotalDeductions','salaries.CompanyPension',
        'salaries.NetSalary','cities.city_name','subcities.subcity_name','devices.DeviceName','banks.BankName',
        DB::raw('CASE WHEN employees.UpdateSalaryFlag=0 THEN "No" WHEN employees.UpdateSalaryFlag=1 THEN "Yes" END AS SalaryTypeFlag'),
        DB::raw("'$createddate' AS CreatedDateTime"),DB::raw("'$updateddate' AS UpdatedDateTime")]);

        $leavedata = hr_employee_leave::join('hr_leavetypes','hr_employee_leaves.hr_leavetypes_id','=','hr_leavetypes.id')
        ->where('hr_employee_leaves.employees_id', $id)
        ->get(['hr_employee_leaves.*','hr_leavetypes.LeaveType','hr_leavetypes.Description','hr_leavetypes.Status',DB::raw('IFNULL(hr_employee_leaves.Remark,"") AS Remark'),DB::raw('IFNULL(hr_employee_leaves.LeaveBalance,"") AS LeaveBalance')]);

        $salarydetdata = salarydetail::join('salarytypes','salarydetails.salarytypes_id','salarytypes.id')
        ->where('salarydetails.salaries_id',$salaryid)
        ->orderBy('salarytypes.SalaryType','DESC')
        ->orderBy('salarytypes.id','ASC')
        ->get(['salarydetails.*','salarytypes.SalaryTypeName','salarytypes.SalaryType',
            DB::raw('IFNULL(salarytypes.Description,"") AS Descriptions'),
            DB::raw('IFNULL(salarydetails.Remark,"") AS Remark')
        ]);

        $salarynegdata = hr_employee_salary::join('salarytypes','hr_employee_salaries.salarytypes_id','=','salarytypes.id')
        ->where('hr_employee_salaries.employees_id', $id)->orderBy('salarytypes.SalaryType','DESC')->orderBy('salarytypes.id','ASC')
        ->get(['hr_employee_salaries.*','salarytypes.SalaryTypeName','salarytypes.SalaryType',
        DB::raw('IFNULL(salarytypes.Description,"") AS Descriptions'),DB::raw('IFNULL(hr_employee_salaries.Remark,"") AS Remarks')]);

        $activitydata=actions::join('users','actions.user_id','users.id')
        ->where('actions.pagename',"employee")
        ->where('pageid',$id)
        ->orderBy('actions.id','DESC')
        ->get(['actions.*','users.FullName','users.username']);

        if($picidName != null){
            $imagepath = public_path().'/storage/uploads/BioEmployee/'.$picidName;
            $picdata = "data:image/jpeg;base64,".base64_encode((file_get_contents($imagepath)));
        }

        $start = Carbon::parse($data[0]->HiredDate);
        $hiredDateYear = Carbon::parse($data[0]->HiredDate)->format('Y');
        $now = Carbon::now();
        $currentyear = Carbon::parse($now)->format('Y');
        $options = [];

        $ordinal = [
            'First', 'Second', 'Third', 'Fourth', 'Fifth',
            'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth',
            'Eleventh', 'Twelfth', 'Thirteenth', 'Fourteenth', 'Fifteenth',
            'Sixteenth', 'Seventeenth', 'Eighteenth', 'Nineteenth', 'Twentieth',
            'Twenty-First', 'Twenty-Second', 'Twenty-Third', 'Twenty-Fourth', 'Twenty-Fifth',
            'Twenty-Sixth', 'Twenty-Seventh', 'Twenty-Eighth', 'Twenty-Ninth', 'Thirtieth',
            'Thirty-First', 'Thirty-Second', 'Thirty-Third', 'Thirty-Fourth', 'Thirty-Fifth',
            'Thirty-Sixth', 'Thirty-Seventh', 'Thirty-Eighth', 'Thirty-Ninth', 'Fortieth'
        ];
        $i = 0;

        while ($start->copy()->addYear() <= $now->copy()->addYear()) {
            if($hiredDateYear < $currentyear){
                $yearFrom = $start->year;
                $yearTo = $start->copy()->addYear()->year;
            }
            else if($currentyear == $hiredDateYear){
                $yearFrom = $start->year - 1;
                $yearTo = $yearFrom + 1;
            }

            $ethiopianYear = $yearFrom - 7;

            $value = "{$yearFrom}-{$yearTo}({$ethiopianYear})";
            $label = "{$yearFrom}-{$yearTo}({$ethiopianYear})";

            // $value = substr($yearFrom, -2) . '-' . substr($yearTo, -2);
            // $label = "{$yearFrom}-{$yearTo} (" . ($ordinal[$i] ?? ($i + 1).'th') . " Year)";

            if($yearTo <= $currentyear){
                $options[] = [
                    'value' => $value,
                    'label' => $label,
                ];
            }
            $start->addYear();
            $i++;
        }
        
        return response()->json(['employeedata'=>$data,'leavedata'=>$leavedata,'salarydetdata'=>$salarydetdata,'salarynegdata'=>$salarynegdata,'salaryid'=>$salaryid,'usenegsalary'=>$negflag,'roleid'=>$roleid,'rolename'=>$rolename,'activitydata'=>$activitydata,'picdata'=>$picdata,'years'=>$options]);       
    }

    public function getEmployeeFingerprint(Request $request)
    {
        $settings = DB::table('settings')->latest()->first();
        $memid=$request->recId;
        $deviceid=$request->EnrollDevice;
        $peruuid=$request->personuuid;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $dev=device::findorFail($deviceid);
        $devid=$dev->DeviceId;
        $devip=$dev->IpAddress;
        $devport=$dev->Port;
        $devuname=$dev->Username;
        $devpass=$dev->Password;
        $topic="mqtt/face/".$devid;
        $topicrec="mqtt/face/".$devid."/Ack";
       
        $validator = Validator::make($request->all(), [
            'EnrollDevice'=>'required',
        ]);

        if ($validator->passes()) {
            try{
                $mquuid = Str::uuid()->toString();
                $mqt=new mqttmessage;
                $mqtt = MQTT::connection();
                
                $msgsbio='{
                    "operator": "GetFingerprints",
                    "messageId":"MessageID-GetFingerprints-'.$mquuid.'",
                    "info":
                    {
                        "facesluiceId":"'.$devid.'",
                        "IdType":2,
                        "PersonUUID":"'.$memid.'",
                    },
                }';

                $mqtt->registerLoopEventHandler(function (MqttClient $mqtts, float $elapsedTime) {
                    if ($elapsedTime >= 8) {
                        $mqtts->interrupt();
                    }
                });

                $mqtt->subscribe($topicrec, function (string $topic, string $message) use($mqtt,$userid,$mquuid,$mqt) {
                    $mqt->userid=$userid;
                    $mqt->uuid=$mquuid;
                    $mqt->message=$message;
                    $mqt->save();
                }, 2);

                $mqtt->publish($topic,$msgsbio,2);
                $mqtt->loop(true);
                $mqttmsg = DB::table('mqttmessages')->where('userid',$userid)->where('uuid',$mquuid)->latest()->first();
                $res=$mqttmsg->message;
                $resl =json_decode(Str::replace(',}}', '}}',$res),true);
                return Response::json(['success' =>  $resl]);
                $mqtt->disconnect();

            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
    }

    public function getEmployeeFaceid(Request $request)
    {
        $settings = DB::table('settings')->latest()->first();
        $defpic=$settings->defaultpic;
        $memid=$request->recId;
        $deviceid=$request->EnrollDevice;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $dev=device::findorFail($deviceid);
        $devid=$dev->DeviceId;
        $devip=$dev->IpAddress;
        $devport=$dev->Port;
        $devuname=$dev->Username;
        $devpass=$dev->Password;
        $topic="mqtt/face/".$devid;
        $topicrec="mqtt/face/".$devid."/Ack";
        $picchange=0;
       
        $validator = Validator::make($request->all(), [
            'EnrollDevice'=>'required',
        ]);

        if ($validator->passes()) {
            try{
                $mquuid = Str::uuid()->toString();
                $mqt=new mqttmessage;
                $mqtt = MQTT::connection();

                $msgs='{
                    "operator": "SearchPerson",
                    "messageId":"MessageID-SearchPerson-'.$mquuid.'",
                    "info":
                    {
                        "facesluiceId":"'.$devid.'",
                        "SearchType":0,
                        "customId":"'.$memid.'",
                        "Picture":1,
                    },
                }';

                $mqtt->registerLoopEventHandler(function (MqttClient $mqtts, float $elapsedTime) {
                    if ($elapsedTime >= 10) {
                        $mqtts->interrupt();
                    }
                });

                $mqtt->subscribe($topicrec, function (string $topic, string $message) use($mqtt,$userid,$mquuid,$mqt) {
                    $mqt->userid=$userid;
                    $mqt->uuid=$mquuid;
                    $mqt->message=$message;
                    $mqt->save();
                }, 2);

                $mqtt->publish($topic,$msgs,2); 
                $mqtt->loop(true);
                $mqttmsg = DB::table('mqttmessages')->where('userid',$userid)->where('uuid',$mquuid)->latest()->first();
                $res=$mqttmsg->message;
                $resl=json_decode($res, true);
                $pict=$resl['pic'];
                $piclen = strlen($pict);
                $defpiclen = strlen($defpic);

                if($pict===$defpic){
                    $picchange=0;
                }
                if($pict!==$defpic){
                    $picchange=1;
                }
                
                return Response::json(['success' => $resl,'picflag'=>$picchange,'pic'=>$piclen,'dpic'=>$defpiclen]);
                $mqtt->disconnect();

            }
            catch(Exception $e)
            {
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        if ($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
    }

    public function deleteEmployee(Request $request){
        try{
            employee::where('id',$request->delId)->delete();
            return Response::json(['success' =>1]);
        }
        catch(Exception $e)
        {
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function leavetypecon(){
        $leavetypelist=DB::select('SELECT * FROM hr_leavetypes WHERE hr_leavetypes.Status="Active" ORDER BY hr_leavetypes.LeaveType ASC');
        return response()->json(['leavetypedata'=>$leavetypelist]);
    }

    public function showemployeelist(){
       $data = employee::join('positions','employees.positions_id','=','positions.id')->where('employees.Status',"Active")->where('employees.id','>',1)->get(['employees.*','positions.PositionName',DB::raw('IFNULL(employees.OfficePhoneNumber,"") AS OfficePhone')]);
       return response()->json(['list'=>$data]);  
    }

    public function getlatestEmp()
    {
        $fname=$_POST['fname']; 
        $getlatestempname=DB::select('SELECT employees.id,employees.name FROM employees WHERE employees.name="'.$fname.'" ORDER BY employees.id DESC LIMIT 1');
        return response()->json(['getlastemp'=>$getlatestempname]);
    }

    public function getSalaries(Request $request){
        $salaryid= $request->Salary;
        $data = DB::table('salaries')
        ->select('salaries.*')
        ->where('salaries.id',$salaryid)
        ->get();

        $salarydetdata = salarydetail::join('salarytypes','salarydetails.salarytypes_id','salarytypes.id')->where('salarydetails.salaries_id',$salaryid)->orderBy('salarytypes.SalaryType','DESC')->orderBy('salarytypes.id','ASC')->get(['salarydetails.*','salarytypes.SalaryTypeName','salarytypes.SalaryType',
        DB::raw('IFNULL(salarytypes.Description,"") AS Descriptions'),DB::raw('IFNULL(salarydetails.Remark,"") AS Remarks')]);

        return response()->json(['salarylist'=>$data,'salarylistdetail'=>$salarydetdata]);
    }

    public function getDayDiff(Request $request){
        $fdate = $request->SignDate;
        $tdate = $request->RenewDate;
        $datetimeone = Carbon::parse($fdate);
        $datetimetwo = Carbon::parse($tdate);
        $interval = $datetimeone->diffInDays($datetimetwo);
        return response()->json(['days'=>$interval]);
    }

    public function showFixedSalary($id)
    {
        $detailTable=DB::select('select salarydetails.*, salarytypes.SalaryTypeName, salarytypes.SalaryType, IFNULL(salarytypes.Description,"") AS Descriptions, IFNULL(salarydetails.Remark,"") AS Remarks from salarydetails inner join salarytypes on salarydetails.salarytypes_id = salarytypes.id where salarydetails.salaries_id = '.$id.' order by salarytypes.SalaryType desc, salarytypes.id asc');
        return datatables()->of($detailTable)
        ->addIndexColumn() 
        ->rawColumns(['action'])
        ->make(true);
    }

    public function showNegSalary($id)
    {
        $detailTable=DB::select('select hr_employee_salaries.*, salarytypes.SalaryTypeName, salarytypes.SalaryType, IFNULL(salarytypes.Description,"") AS Descriptions, IFNULL(hr_employee_salaries.Remark,"") AS Remarks from hr_employee_salaries inner join salarytypes on hr_employee_salaries.salarytypes_id = salarytypes.id where hr_employee_salaries.employees_id = '.$id.' order by salarytypes.SalaryType desc, salarytypes.id asc');
        return datatables()->of($detailTable)
        ->addIndexColumn() 
        ->rawColumns(['action'])
        ->make(true);
    }

    //--------------------Start Leave Allocation------------------------------------

    public function showEmployeeLeaveAlloc(){
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");

        $empid=$_POST['empid']; 

        $query = DB::select("SELECT emp_leaveallocs.*,CASE WHEN Status = 'Void' THEN CONCAT(Status, '(', OldStatus, ')') ELSE Status END AS DisplayStatus,(SELECT COUNT(hr_leave_transactions.id) FROM hr_leave_transactions WHERE hr_leave_transactions.RecordType NOT IN('Allocation','Void','Undo-Void') AND hr_leave_transactions.BaseHeaderId=emp_leaveallocs.id) AS RecordCount FROM emp_leaveallocs WHERE emp_leaveallocs.employees_id='$empid' ORDER BY emp_leaveallocs.id DESC");
        if(request()->ajax()) {
            return datatables()->of($query)
            ->addIndexColumn()
            ->addColumn('action', function($data)
            {
                $user=Auth()->user();
                $leaveallocedit='';
                $leaveallocvoid='';
                $leaveallocundovoid='';
                if($data->Status=='Void'||$data->Status=='Void(Draft)'||$data->Status=='Void(Pending)'||$data->Status=='Void(Verified)'||$data->Status=='Void(Approved)'){
                    if($user->can('Leave-Allocation-Void')){
                        $leaveallocundovoid='<a class="dropdown-item undoVoidLeaveAlloc" href="javascript:void(0)" onclick="undoVoidLeaveAllocFn('.$data->id.','.$data->RecordCount.')" data-id="undoVoidLeaveAlloc'.$data->id.'" id="undoVoidLeaveAlloc'.$data->id.'" title="Undo Void Record"><i class="fa fa-undo"></i><span> Undo Void</span></a>';
                    }
                }
                else{
                    if($user->can('Leave-Allocation-Edit')){
                        $leaveallocedit='<a class="dropdown-item editLeaveAlloc" href="javascript:void(0)" onclick="editLeaveAllocFn('.$data->id.')" data-id="editLeaveAlloc'.$data->id.'" id="editLeaveAlloc'.$data->id.'" title="Edit Record"><i class="fa fa-edit"></i><span> Edit</span></a>';
                    }
                    if($user->can('Leave-Allocation-Void')){
                        $leaveallocvoid='<a class="dropdown-item voidLeaveAlloc" href="javascript:void(0)" onclick="voidLeaveAllocFn('.$data->id.','.$data->RecordCount.')" data-id="voidLeaveAlloc'.$data->id.'" id="voidLeaveAlloc'.$data->id.'" title="Void Record"><i class="fa fa-trash"></i><span> Void</span></a>';
                    }
                }
                
                $btn='<div class="btn-group dropleft">
                <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-ellipsis-v"></i>
                </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item infoLeaveAlloc" onclick="infoLeaveAllocFn('.$data->id.')" data-id="infoLeaveAlloc'.$data->id.'" id="infoLeaveAlloc'.$data->id.'" title="Open information page">
                            <i class="fa fa-info"></i><span> Info</span>  
                        </a>
                        '.$leaveallocedit.'
                        '.$leaveallocvoid.'
                        '.$leaveallocundovoid.'
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function saveLeaveAllocation(Request $request){
        ini_set('max_execution_time', '30000');
        ini_set("pcre.backtrack_limit", "500000000");
        $findid = $request->allocRecId ?? 0;
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $settings = DB::table('settings')->latest()->first();
        $errors = [];
        $rowids = [];

        $rules=array(
            'leaverow.*.LeaveType' => 'required',
            'leaverow.*.Year' => 'required',
            'leaverow.*.LeaveBalance' => 'required',
        );

        $v2= Validator::make($request->all(), $rules);

        if($request->leaverow != null){
            foreach ($request->leaverow as $key => $leave){
                $leavetype = $leave['LeaveType'] ?? 0;
                $leaveyear = $leave['Year'] ?? 0;
                if($leavetype != 0 && $leaveyear != 0){
                    if (in_array($leave['LeaveType'], [1])) {
                        $exists = hr_employee_leave::join('hr_leavetypes','hr_employee_leaves.hr_leavetypes_id','hr_leavetypes.id')
                            ->join('emp_leaveallocs','hr_employee_leaves.emp_leaveallocs_id','emp_leaveallocs.id')
                            ->where('hr_employee_leaves.employees_id',$request->allocEmployeeId)
                            ->where('hr_employee_leaves.hr_leavetypes_id', $leave['LeaveType'])
                            ->where('hr_employee_leaves.Year', $leave['Year'])
                            ->whereNotIn('emp_leaveallocs.Status',["Void"])
                            ->where('hr_employee_leaves.emp_leaveallocs_id','!=',$findid)
                            ->exists();
                        
                        if ($exists) {
                            $errors[] = "Leave Type: <b>Anual Leave</b>, Year: <b>{$leave['Year']}</b></br>";
                        }
                    }
                }
            }

            $empallocation = emp_leavealloc::where('id',$findid)->latest()->first();

            $empstatus = $empallocation->Status ?? "";

            if($empstatus == "Approved"){

                foreach ($request->leaverow as $leaveTypeId => $updates) {
                    $currentEarned = 0;
                    $currentUsed = 0;

                    $totalearned = DB::table('hr_leave_transactions')
                        ->selectRaw("
                            SUM(CASE WHEN RecordType IN ('Allocation','Undo-Void') THEN LeaveEarned ELSE 0 END) AS total_earned
                        ")
                        ->where('employees_id', $request->allocEmployeeId)
                        ->where('hr_leavetypes_id', $updates['LeaveType'])
                        ->where('Year', $updates['Year'])
                        ->where('HeaderId','!=',$findid)
                        ->get();

                    $totalusage = DB::table('hr_leave_transactions')
                        ->selectRaw("
                            SUM(CASE WHEN RecordType IN ('Void','Requisition') THEN LeaveUsage ELSE 0 END) AS total_used
                        ")
                        ->where('employees_id', $request->allocEmployeeId)
                        ->where('hr_leavetypes_id', $updates['LeaveType'])
                        ->where('Year', $updates['Year'])
                        ->get();

                    $currentEarned = $totalearned[0]->total_earned ?? 0;
                    $currentUsed = $totalusage[0]->total_used ?? 0;

                    $currentEarned += $updates['LeaveBalance'] ?? 0;

                    if (($currentEarned - $currentUsed) < 0) {
                        $rowids[]=$updates['vals'];
                    }
                }
            }
        }

        if($v2->passes() && $request->leaverow != null && empty($errors) && empty($rowids)){
            DB::beginTransaction();

            try{
                $empnum=0;
                $leavedata = [];
                $empdata = employee::where('id',$request->allocEmployeeId)->first();
                
                if(preg_match('/\d+(\.\d+)?/', $empdata->EmployeeID, $matches)){
                    $empnum =  (int)$matches[0];
                }
                else{
                    $empnum = 0;
                }

                $empallocdata = emp_leavealloc::where('Type',"Manual")->where('employees_id',$request->allocEmployeeId)->latest()->first();
                $AlocDocumentNumber=$settings->LeaveAllocManualPrefix.str_pad($empnum,4,'0',STR_PAD_RIGHT).sprintf("%02d",($empallocdata->AllocationNo ?? 0)+1);
                $currentnum = ($empallocdata->AllocationNo ?? 0)+1;

                $BasicVal = [
                    'employees_id' => $request->allocEmployeeId,
                ];

                $DbData = emp_leavealloc::where('id', $findid)->first();
                $CreatedData = ['LeaveAllocationNo' => $AlocDocumentNumber,'Type' => "Manual",'Date' => Carbon::today()->toDateString(),'AllocationNo'=>$currentnum,'Status' => "Draft",'created_at' => Carbon::now()];
                $UpdatedData = ['updated_at' => Carbon::now()];

                $empalloc = emp_leavealloc::updateOrCreate(['id' => $findid],
                    array_merge($BasicVal, $DbData ? $UpdatedData : $CreatedData),
                );

                foreach ($request->leaverow as $key => $value){
                    $leavedata[] = [
                        'emp_leaveallocs_id' => $empalloc->id,
                        'employees_id' => $request->allocEmployeeId,
                        'hr_leavetypes_id' => $value['LeaveType'],
                        'Year' => $value['Year'],
                        'LeaveBalance' => $value['LeaveBalance'],
                        'Remark' => $value['Remark'],
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }

                DB::table('hr_employee_leaves')
                ->where('hr_employee_leaves.emp_leaveallocs_id',$empalloc->id)
                ->delete();

                DB::table('hr_employee_leaves')->insert($leavedata);
                 
                if($empalloc->Status == "Approved"){
                    $idsToKeep=[];

                    foreach ($request->leaverow as $ky => $kyvalue) {
                        
                        $hrtrdata = hr_leave_transaction::where('HeaderId',$findid)
                        ->where('employees_id',$request->allocEmployeeId)
                        ->where('hr_leavetypes_id',$kyvalue['LeaveType'])
                        ->where('Year', $kyvalue['Year'])
                        ->where('RecordType',"Allocation")
                        ->latest()
                        ->first();

                        $hrtransaction = hr_leave_transaction::updateOrCreate(['id' => $hrtrdata->id],[
                            'hr_leavetypes_id' => $kyvalue['LeaveType'],
                            'Year' => $kyvalue['Year'],
                            'LeaveEarned' => $kyvalue['LeaveBalance'],
                            'Remark' => $kyvalue['Remark'],
                        ]);

                        $idsToKeep[] = $hrtransaction->id;
                    }

                    DB::table('hr_leave_transactions')
                    ->where('hr_leave_transactions.HeaderId',$findid)
                    ->where('hr_leave_transactions.RecordType',"Allocation")
                    ->whereNotIn('hr_leave_transactions.id',$idsToKeep)
                    ->delete();
                }

                $actions = $findid == null ? "Created" : "Edited";
                actions::insert(['user_id'=>$userid,'pageid'=>$empalloc->id,'pagename'=>"leavealloc",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);

                DB::commit();
                return Response::json(['success' =>1]);
            }
            catch(Exception $e)
            {
                DB::rollBack();
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        if($v2->fails()){
            return Response::json(['errorsv2'=> $v2->errors()]);
        }
        if($request->leaverow==null){
            return Response::json(['emptyerror'=> 462]);
        }
        if (!empty($errors)) {
            return Response::json(['duplicaterr'=> 463,'errors'=>$errors]);
        }
        if (!empty($rowids)) {
            return Response::json(['negerror'=> 464,'rowids'=>$rowids]);
        }
    }

    public function showleavealloc($id){
        $data = emp_leavealloc::where('id',$id)->get(['emp_leaveallocs.*',
            DB::raw('(SELECT COUNT(hr_leave_transactions.id) FROM hr_leave_transactions WHERE hr_leave_transactions.RecordType NOT IN("Allocation","Void","Undo-Void") AND hr_leave_transactions.BaseHeaderId='.$id.') AS RecordCount')    
        ]);

        $activitydata=actions::join('users','actions.user_id','users.id')
        ->where('actions.pagename',"leavealloc")
        ->where('pageid',$id)
        ->orderBy('actions.id','DESC')
        ->get(['actions.*','users.FullName','users.username']);

        $leavetypedata=DB::select('select hr_employee_leaves.*, hr_leavetypes.LeaveType,IFNULL(hr_employee_leaves.Remark,"") AS Remark, IFNULL(hr_employee_leaves.LeaveBalance,"") AS LeaveBalance,(SELECT COUNT(hr_leave_transactions.id) FROM hr_leave_transactions WHERE hr_leave_transactions.RecordType NOT IN("Allocation","Void","Undo-Void") AND hr_leave_transactions.BaseHeaderId=hr_employee_leaves.emp_leaveallocs_id AND hr_leave_transactions.employees_id=hr_employee_leaves.employees_id AND hr_leave_transactions.hr_leavetypes_id=hr_employee_leaves.hr_leavetypes_id AND hr_leave_transactions.Year=hr_employee_leaves.Year) AS RecordCount from hr_employee_leaves inner join hr_leavetypes on hr_employee_leaves.hr_leavetypes_id = hr_leavetypes.id where hr_employee_leaves.emp_leaveallocs_id='.$id.' ORDER BY hr_employee_leaves.id ASC');

        return response()->json(['allocdata'=>$data,'leavetypedata'=>$leavetypedata,'activitydata'=>$activitydata]); 
    }

    public function showEmpLeaveAlloc($id)
    {
        $detailTable=DB::select('select hr_employee_leaves.*, hr_leavetypes.LeaveType,hr_leavetypes.LeavePaymentType,IFNULL(hr_employee_leaves.Remark,"") AS Remark, IFNULL(hr_employee_leaves.LeaveBalance,"") AS LeaveBalance from hr_employee_leaves inner join hr_leavetypes on hr_employee_leaves.hr_leavetypes_id = hr_leavetypes.id where hr_employee_leaves.emp_leaveallocs_id='.$id.' ORDER BY hr_employee_leaves.id DESC');
        return datatables()->of($detailTable)
        ->addIndexColumn() 
        ->rawColumns(['action'])
        ->make(true);
    }

    public function voidLeaveAllocation(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->voidid;
        $leavedata=[];
        $reqCount = 0;

        $empalloc=emp_leavealloc::find($findid);
        $validator = Validator::make($request->all(), [
            'Reason'=>"required",
        ]);

        if($validator->passes()) 
        {
            DB::beginTransaction();

            try{
                $leavedetail = DB::table('hr_employee_leaves')->where('hr_employee_leaves.emp_leaveallocs_id','=',$findid)->get();
                foreach($leavedetail as $chrow){
                    $reqExistData = DB::table('hr_leaves_details')
                        ->join('hr_leaves','hr_leaves_details.hr_leaves_id','hr_leaves.id')
                        ->where('hr_leaves_details.hr_leavetypes_id',$chrow->hr_leavetypes_id)
                        ->where('hr_leaves_details.Year',$chrow->Year)
                        ->whereIn('hr_leaves.Status',["Draft","Pending","Verified","Approved"])
                        ->get();
                    
                    if($reqExistData->count() > 0){
                        $reqCount += 1;
                    }
                }
                
                $existData = DB::table('hr_leave_transactions')
                    ->where('BaseHeaderId',$findid)
                    ->whereIn('RecordType',["Requisition"])
                    ->get();

                $existcount = $existData->count() + $reqCount;

                if($existcount == 0){
                    if($empalloc->Status == "Approved"){
                        foreach($leavedetail as $row){
                            $leavedata[] = [
                                'HeaderId' => $findid,
                                'employees_id' => $empalloc->employees_id,
                                'hr_leavetypes_id' => $row->hr_leavetypes_id,
                                'Year' => $row->Year,
                                'LeaveUsage' => $row->LeaveBalance,
                                'Remark' => $row->Remark,
                                'RecordType' => "Void",
                                'ReferenceNumber' => $empalloc->LeaveAllocationNo,
                                'Date' => Carbon::today()->toDateString(),
                                'BaseHeaderId' => $findid,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ];
                        }
                        DB::table('hr_leave_transactions')->insertOrIgnore($leavedata);
                    }
                }
                else if($existcount > 0){
                    return Response::json(['voidError' => 465]);
                }
                
                $updateStatus=DB::select('UPDATE emp_leaveallocs SET emp_leaveallocs.OldStatus=emp_leaveallocs.Status WHERE id='.$findid);
                $empalloc->Status="Void";
                $empalloc->save();
                DB::table('actions')->insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Void",'status'=>"Void",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->Reason",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                
                DB::commit();
                return Response::json(['success' => '1']);
            }
            catch(Exception $e){
                DB::rollBack();
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }  
        }

        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function undoVoidLeaveAlloc(Request $request)
    {
        DB::beginTransaction();

        try{
            $user=Auth()->user()->username;
            $userid=Auth()->user()->id;
            $findid=$request->undovoidid;
            $leavedata=[];
            $errors = [];

            $empalloc=emp_leavealloc::find($findid);

            if($empalloc->Status == "Void"){
                
                $leavedetail = DB::table('hr_employee_leaves')->where('hr_employee_leaves.emp_leaveallocs_id','=',$findid)->get();
                foreach($leavedetail as $row){

                    if (in_array($row->hr_leavetypes_id, [1])) {
                        $exists = hr_employee_leave::join('hr_leavetypes','hr_employee_leaves.hr_leavetypes_id','hr_leavetypes.id')
                            ->join('emp_leaveallocs','hr_employee_leaves.emp_leaveallocs_id','emp_leaveallocs.id')
                            ->where('hr_employee_leaves.employees_id',$empalloc->employees_id)
                            ->where('hr_employee_leaves.hr_leavetypes_id', $row->hr_leavetypes_id)
                            ->where('hr_employee_leaves.Year',$row->Year)
                            ->whereNotIn('emp_leaveallocs.Status',["Void"])
                            ->where('hr_employee_leaves.emp_leaveallocs_id','!=',$findid)
                            ->exists();

                        if ($exists) {
                            $errors[] = "Leave Type: <b>Anual Leave</b>, Year: <b>{$row->Year}</b></br>";
                        }
                    }

                    $leavedata[] = [
                        'HeaderId' => $findid,
                        'employees_id' => $empalloc->employees_id,
                        'hr_leavetypes_id' => $row->hr_leavetypes_id,
                        'Year' => $row->Year,
                        'LeaveEarned' => $row->LeaveBalance,
                        'Remark' => $row->Remark,
                        'RecordType' => "Undo-Void",
                        'ReferenceNumber' => $empalloc->LeaveAllocationNo,
                        'Date' => Carbon::today()->toDateString(),
                        'BaseHeaderId' => $findid,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }

                if(empty($errors)){
                    if($empalloc->OldStatus == "Approved"){
                        DB::table('hr_leave_transactions')->insert($leavedata);
                    }
                }
                else if(!empty($errors)){
                    return Response::json(['duplicaterr' => 468, 'errors'=>$errors]);
                }
            }

            $oldstatus=$empalloc->OldStatus;
            $empalloc->Status=$empalloc->OldStatus;
            $empalloc->save();
            DB::table('actions')->insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Undo-Void",'status'=>"Undo-Void",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
            
            DB::commit();
            return Response::json(['success' => '1']);
        }
        catch(Exception $e)
        {
            DB::rollBack();
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function changeToPendingLeaveAlloc(Request $request)
    {
        try{
            $user=Auth()->user()->username;
            $userid=Auth()->user()->id;
            $findid=$request->pendingid;
    
            $empalloc=emp_leavealloc::find($findid);

            $empalloc->Status="Pending";
            $empalloc->save();
            actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Change to Pending",'status'=>"Change to Pending",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
            return Response::json(['success' => '1']);
        }
        catch(Exception $e)
        {
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function backToDraftLeaveAlloc(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->commentid;
        $empalloc=emp_leavealloc::find($findid);
        $validator = Validator::make($request->all(), [
            'Comment'=>"required",
        ]);

        if($validator->passes()) 
        {
            try{
                $empalloc->Status="Draft";
                $empalloc->save();

                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Back to Draft",'status'=>"Back to Draft",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->Comment",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e){
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }  
        }

        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function verifyLeaveAlloc(Request $request)
    {
        try{
            $user=Auth()->user()->username;
            $userid=Auth()->user()->id;
            $findid=$request->checkedid;
    
            $empalloc=emp_leavealloc::find($findid);

            $empalloc->Status="Verified";
            $empalloc->save();
            actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Verified",'status'=>"Verified",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
            return Response::json(['success' => '1']);
        }
        catch(Exception $e)
        {
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function backToPendingLeaveAlloc(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->backtopendingid;
        $empalloc=emp_leavealloc::find($findid);
        $validator = Validator::make($request->all(), [
            'BackToPendingComment'=>"required",
        ]);

        if($validator->passes()) 
        {
            try{
                $empalloc->Status="Pending";
                $empalloc->save();

                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Back to Pending",'status'=>"Back to Pending",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->BackToPendingComment",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                return Response::json(['success' => '1']);
            }
            catch(Exception $e){
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }  
        }

        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }

    public function approveLeaveAlloc(Request $request)
    {
        $leavedata=[];

        DB::beginTransaction();
        try{
            $user=Auth()->user()->username;
            $userid=Auth()->user()->id;
            $findid=$request->approveid;
            $empalloc=emp_leavealloc::find($findid);
    
            $leavedetail = DB::table('hr_employee_leaves')->where('hr_employee_leaves.emp_leaveallocs_id','=',$findid)->get();
            foreach($leavedetail as $row){
                $leavedata[] = [
                    'HeaderId' => $findid,
                    'employees_id' => $empalloc->employees_id,
                    'hr_leavetypes_id' => $row->hr_leavetypes_id,
                    'Year' => $row->Year,
                    'LeaveEarned' => $row->LeaveBalance,
                    'Remark' => $row->Remark,
                    'RecordType' => "Allocation",
                    'ReferenceNumber' => $empalloc->LeaveAllocationNo,
                    'Date' => Carbon::today()->toDateString(),
                    'BaseHeaderId' => $findid,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }
        
            $empalloc->Status="Approved";
            $empalloc->save();
            DB::table('hr_leave_transactions')->insertOrIgnore($leavedata);
            actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Approved",'status'=>"Approved",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
            
            DB::commit();
            return Response::json(['success' => '1']);
        }
        catch(Exception $e)
        {
            DB::rollBack();
            return Response::json(['dberrors' =>  $e->getMessage()]);
        }
    }

    public function backToVerifyLeaveAlloc(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $findid=$request->backtoverifyid;
        $empalloc=emp_leavealloc::find($findid);
        $validator = Validator::make($request->all(), [
            'BackToVerifyComment'=>"required",
        ]);

        if($validator->passes()) 
        {
            DB::beginTransaction();
            try{

                $empalloc->Status="Verified";
                $empalloc->save();

                DB::table('hr_leave_transactions')
                ->where('hr_leave_transactions.HeaderId',$findid)
                ->whereIn('hr_leave_transactions.RecordType',["Allocation","Void","Undo-Void"])
                ->delete();

                actions::insert(['user_id'=>$userid,'pageid'=>$findid,'pagename'=>"leavealloc",'action'=>"Back to Verify",'status'=>"Back to Verify",'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"$request->BackToVerifyComment",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);
                DB::commit();
                return Response::json(['success' => '1']);
            }
            catch(Exception $e){
                DB::rollBack();
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }  
        }

        if($validator->fails()){
            return Response::json(['errors' => $validator->errors()]);
        }
    }
    //--------------------End Leave Allocation--------------------------------------


    //--------------------Start Payroll Setting------------------------------------
    public function saveEmpSalary(Request $request)
    {
        $user=Auth()->user()->username;
        $userid=Auth()->user()->id;
        $employeeid=$request->payrollEmpId;
        $findid=$request->payrollSalaryId;
        $curdate=Carbon::today()->toDateString();
        $isNegotiable = $request->UseCustomizedSalary;
        $totalearning=0;
        $totaldeduction=0;
        $netsalary=0;
        $netsalaryerrorflag=0;
        $companypension = 4;
        $salaryid = null;

        $validator = Validator::make($request->all(), [
            'PaymentType'=>'required',
            'PaymentPeriod'=>'required',
            'Bank'=>'required_if:PaymentType,Bank-Transfer',
            'BankAccountNumber' => ['required_if:PaymentType,Bank-Transfer','nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($employeeid)
            ],
            'ProvidentFundAccount' => ['required_if:PaymentType,Bank-Transfer','nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($employeeid)
            ],
            'PensionNumber' => ['nullable',Rule::unique('employees')->where(function ($query){
                })->ignore($employeeid)
            ],
            'UseCustomizedSalary'=>'required',
        ]);

        $earrules=array(
            'erow.*.SalaryType' => 'required',
            'erow.*.Taxable' => 'required',
            'erow.*.NonTaxable' => 'required',
        );

        $dedrules=array(
            'drow.*.SalaryTypeDed' => 'required',
            'drow.*.DedAmount' => 'required',
        );

        $v2= Validator::make($request->all(), $earrules);

        $v3= Validator::make($request->all(), $dedrules);

        if ($validator->passes() && $v2->passes() && $v3->passes()){

            DB::beginTransaction();
            try
            {
                if($isNegotiable == 1){

                    $BasicVal = [
                        'SalaryName' => "",
                        'TotalEarnings' => $request->summtotalearningInp,
                        'TaxableEarning' => $request->summtaxableearningInp,
                        'NonTaxableEarning' => $request->summnontaxableearningInp,
                        'TotalDeductions' => $request->summtotaldeductionInp,
                        'NetSalary' => $request->summnetpayInp,
                        'CompanyPension' => $request->summcompanypensionInp,
                        'Description' => "",
                        'Status' => "Active",
                        'IsFixed' => 0,
                    ];
                    
                    $DbData = salary::where('id', $findid)->first();
                    $CreatedBy = ['CreatedBy' => $user];
                    $LastUpdatedBy = ['LastEditedBy' => $user];

                    $salary = salary::updateOrCreate(['id' => $findid],
                        array_merge($BasicVal, $DbData ? $LastUpdatedBy : $CreatedBy),
                    );

                    foreach ($request->erow as $key => $value){
                        $salarytypedata[(int)$value['SalaryType']] = 
                        [ 
                            'Amount' => $value['Taxable'],
                            'NonTaxableAmount'=> $value['NonTaxable'],
                            'TotalAmount'=> $value['TotalEarning'],
                            'TaxPercent'=> 0,
                            'Deduction'=> 0,
                            'Type'=> 1,
                            'Remark'=>$value['Remark'],
                        ];
                    }

                    foreach ($request->drow as $key => $dvalue){
                        $salarytypedata[(int)$dvalue['SalaryTypeDed']] = 
                        [ 
                            'Amount' => $dvalue['DedAmount'],
                            'NonTaxableAmount'=> 0,
                            'TotalAmount'=> $dvalue['DedAmount'],
                            'TaxPercent'=> $dvalue['TaxPercent'],
                            'Deduction'=> $dvalue['Deduction'],
                            'Type'=> 2,
                            'Remark'=>$dvalue['Remark'],
                        ];
                    }

                    $salarytypedata[$companypension] = 
                    [ 
                        'Amount' => $request->summcompanypensionInp,
                        'NonTaxableAmount'=> 0,
                        'TotalAmount'=> $request->summcompanypensionInp,
                        'TaxPercent'=> 0,
                        'Deduction'=> 0,
                        'Type'=> 3,
                        'Remark'=> "",
                    ];

                    $salary->salarytype()->sync($salarytypedata);
                    $salaryid = $salary->id;
                }

                DB::table('employees')
                    ->where('id', $employeeid)
                    ->update([
                        'salaries_id' => $isNegotiable == 1 ? $salaryid : $request->Salary,
                        'UpdateSalaryFlag'=>$request->UseCustomizedSalary,
                        'PaymentType'=>$request->PaymentType,
                        'PaymentPeriond'=> $request->PaymentPeriod,
                        'banks_id'=> $request->Bank == null ? 1 : $request->Bank,
                        'BankAccountNumber'=>$request->BankAccountNumber,
                        'ProvidentFundAccount'=>$request->ProvidentFundAccount,
                        'PensionNumber'=>$request->PensionNumber,
                        'ProvidentFund'=>$request->ProvidentFund,
                        'PayrollMemo'=>$request->PayrollMemo,
                    ]);

                $actions = $findid == null ? "Salary-Created" : "Salary-Edited";
                actions::insert(['user_id'=>$userid,'pageid'=>$employeeid,'pagename'=>"employee",'action'=>$actions,'status'=>$actions,'time'=>Carbon::now(new \DateTimeZone('Africa/Addis_Ababa'))->format('Y-m-d @ g:i:s A'),'reason'=>"",'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()]);

                DB::commit();
                return Response::json(['success' =>1]);
            }
            catch(Exception $e)
            {
                DB::rollBack();
                return Response::json(['dberrors' =>  $e->getMessage()]);
            }
        }
        if($validator->fails())
        {
            return Response::json(['errors'=> $validator->errors()]);
        }
        if($v2->fails() || $v3->fails())
        {
            return Response::json(['errorsv2'=> $v2->errors(),'errorsv3'=> $v3->errors()]);
        }
    }
    //--------------------End Payroll Setting------------------------------------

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
