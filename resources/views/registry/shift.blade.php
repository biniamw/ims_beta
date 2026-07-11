@extends('layout.app1')

@section('title')
@endsection

@section('content')
@can('Shift-View')
    <div class="app-content content ">
        <section id="responsive-datatable">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h3 class="card-title">Shift</h3>
                            @can('Shift-Add')
                                <button type="button" class="btn btn-gradient-info btn-sm addshift" data-toggle="modal">Add</button>
                            @endcan
                        </div>
                        <div class="card-datatable">
                            <div style="width:98%; margin-left:1%;">
                                <table id="laravel-datatable-crud" class="display table-bordered table-striped table-hover dt-responsive mb-0 table-sm" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th style="width:3%;">#</th>
                                            <th></th>
                                            <th style="width:46%;">Shift Name</th>
                                            <th style="width:46%;">Status</th>
                                            <th style="width:5%;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endcan

    <div class="modal fade text-left" id="inlineForm" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modaltitle" aria-hidden="true" style="overflow-y: scroll;">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modaltitle">Add Shift</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="closeperiodfn()">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="Register">
                    {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                <div class="row">
                                    <div class="col-lg-12 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Shift Name</label><label style="color: red; font-size:16px;">*</label>
                                        <input type="text" placeholder="Shift Name" class="form-control" name="ShiftName" id="ShiftName" onkeyup="shiftnamefn()"/>
                                        <span class="text-danger">
                                            <strong id="name-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Description</label>
                                        <textarea type="text" placeholder="Write Description here..." class="form-control" rows="2" name="Description" id="Description" onkeyup="descriptionfn()"></textarea>
                                        <span class="text-danger">
                                            <strong id="description-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Status</label><label style="color: red; font-size:16px;">*</label>
                                        <select class="select2 form-control" name="status" id="status" onchange="statusfn()">
                                            <option value="Active">Active</option>
                                            <option value="Inactive">Inactive</option>
                                        </select>
                                        <span class="text-danger">
                                            <strong id="status-error"></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="divider">
                                    <div class="divider-text">Shift Times</div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Early Start Time</label>
                                        <input type="text" placeholder="Early Start Time" class="form-control" name="EarlyStartTimeBl" id="EarlyStartTimeBl" onchange="earlystfn()"/>
                                        <span class="text-danger">
                                            <strong id="earlystarttimebl-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Start Time</label>
                                        <input type="text" placeholder="Start Time" class="form-control" name="StartTimeBl" id="StartTimeBl" onchange="stimefn()"/>
                                        <span class="text-danger">
                                            <strong id="starttimebl-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Late Start Time</label>
                                        <input type="text" placeholder="Late Start Time" class="form-control" name="LateStartTimeBl" id="LateStartTimeBl" onchange="latestfn()"/>
                                        <span class="text-danger">
                                            <strong id="latestarttimebl-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Early End Time</label>
                                        <input type="text" placeholder="Early End Time" class="form-control" name="EarlyEndTimeBl" id="EarlyEndTimeBl" onchange="earlyetfn()"/>
                                        <span class="text-danger">
                                            <strong id="eartlyendtimebl-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">End Time</label>
                                        <input type="text" placeholder="End Time" class="form-control" name="EndTimeBl" id="EndTimeBl" onchange="etimefn()"/>
                                        <span class="text-danger">
                                            <strong id="endtimebl-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Late End Time</label>
                                        <input type="text" placeholder="Late End Time" class="form-control" name="LateEndTimeBl" id="LateEndTimeBl" onchange="lendtimefn()"/>
                                        <span class="text-danger">
                                            <strong id="lateendtimebl-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="divider">
                                    <div class="divider-text">Break Time</div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Break Start Time</label>
                                        <input type="text" placeholder="Break Start Time" class="form-control" name="BreakStartTime" id="BreakStartTime" onchange="breakStartTimeFn()"/>
                                        <span class="text-danger">
                                            <strong id="breakstarttime-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Break End Time</label>
                                        <input type="text" placeholder="Break End Time" class="form-control" name="BreakEndTime" id="BreakEndTime" onchange="breakEndTimeFn()"/>
                                        <span class="text-danger">
                                            <strong id="breakendtime-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Break Hour</label>
                                        <input type="text" placeholder="" class="form-control" name="BreakHour" id="BreakHour" readonly/>
                                        <span class="text-danger">
                                            <strong id="breakhour-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="row" style="display: none;">
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Early Start Time</label>
                                        <input type="text" placeholder="Early Start Time" class="form-control" name="EarlyStartTimeAl" id="EarlyStartTimeAl" onchange="earlyafstfn()"/>
                                        <span class="text-danger">
                                            <strong id="earlystarttimeal-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Start Time</label>
                                        <input type="text" placeholder="Start Time" class="form-control" name="StartTimeAl" id="StartTimeAl" onchange="stimealfn()"/>
                                        <span class="text-danger">
                                            <strong id="starttimeal-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Late Start Time</label>
                                        <input type="text" placeholder="Late Start Time" class="form-control" name="LateStartTimeAl" id="LateStartTimeAl" onchange="latestalfn()"/>
                                        <span class="text-danger">
                                            <strong id="latestarttimeal-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Early End Time</label>
                                        <input type="text" placeholder="Early End Time" class="form-control" name="EarlyEndTimeAl" id="EarlyEndTimeAl" onchange="earlyetalfn()"/>
                                        <span class="text-danger">
                                            <strong id="earlyendtimeal-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">End Time</label>
                                        <input type="text" placeholder="End Time" class="form-control" name="EndTimeAl" id="EndTimeAl" onchange="etimalfn()"/>
                                        <span class="text-danger">
                                            <strong id="endtimeal-error"></strong>
                                        </span>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-12">
                                        <label strong style="font-size: 14px;">Late End Time</label>
                                        <input type="text" placeholder="Late End Time" class="form-control ui-timepicker-input" name="LateEndTimeAl" id="LateEndTimeAl" onchange="lendtimealfn()"/>
                                        <span class="text-danger">
                                            <strong id="lateendtimeal-error"></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-lg-6 col-md-6 col-12">
                                        <label style="font-size: 14px;" for="applyweekendval">Apply for Weekends</label>
                                        <input name="applyweekendcbx" type="checkbox" id="applyweekendcbx" />
                                        <input type="hidden" placeholder="" class="form-control" name="applyweekendval" id="applyweekendval" readonly="true" value="0"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="divider">
                            <div class="divider-text">-</div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12">
                                <div class="table-responsive">
                                    <table id="dynamicTable" class="mb-0 rtable" style="width:100%;">  
                                        <thead style="font-size: 13px;">
                                            <tr>
                                                <th rowspan="2" style="width:3%;">#</th>
                                                <th rowspan="2">Days</th>
                                                <th colspan="6">Shift Times</th>
                                                <th colspan="3">Break Times</i></th>
                                                <th rowspan="2">Remark</th>
                                                <th rowspan="2">Status</th>
                                            </tr>
                                            <tr>
                                                <th>Early Start Time</th>
                                                <th>Start Time</th>
                                                <th>Late Start Time</th>
                                                <th>Early End Time</th>
                                                <th>End Time</th>
                                                <th>Late End Time</th>
                                                <th>Break Start Time</th>
                                                <th>Break End Time</th>
                                                <th>Break Hour</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" placeholder="" class="form-control" name="recId" id="recId" readonly="true" value=""/>     
                        <input type="hidden" placeholder="" class="form-control" name="operationtypes" id="operationtypes" readonly="true"/>
                        @can('Shift-Add')
                        <button id="savenewbutton" type="button" class="btn btn-info" style="display: none;">Save & New</button>
                        <button id="savebutton" type="button" class="btn btn-info">Save</button>
                        @endcan
                        <button id="closebutton" type="button" class="btn btn-danger" onclick="closeperiodfn()" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade text-left" id="informationmodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="periodtitleinfolbl" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Shift Information</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="informationform">
                    @csrf
                    <div class="modal-body">
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-12" style="border-right-style: solid;border-right-color:rgba(34, 41, 47, 0.2);border-right-width: 1px;">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td colspan="2">
                                                <label id="basictitle" strong style="font-size: 16px;font-weight:bold;">Basic Information</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 18%"><label strong style="font-size: 14px;">Shift Name</label></td>
                                            <td style="width: 82%"><label id="shiftnamelbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Description</label></td>
                                            <td><label id="descriptionlbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Status</label></td>
                                            <td><label id="statuslbl" strong style="font-size: 14px;font-weight:bold;"></label></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-12">
                                    <table style="width: 100%;">
                                        <tr>
                                            <td colspan="2">
                                                <label id="actiontitle" strong style="font-size: 16px;font-weight:bold;">Action Information</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%"><label strong style="font-size: 14px;">Created By</label></td>
                                            <td style="width: 80%"><label id="createdbylbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Created Date</label></td>
                                            <td><label id="createddatelbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Last Edited By</label></td>
                                            <td><label id="lasteditedbylbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                        <tr>
                                            <td><label strong style="font-size: 14px;">Last Edited Date</label></td>
                                            <td><label id="lastediteddatelbl" strong style="font-size:14px;font-weight:bold;"></label></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="divider">
                                <div class="divider-text">Detail Information</div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <div class="table-responsive scroll scrdiv">
                                        <table id="shiftdetailtbl" class="display table-bordered table-striped table-hover dt-responsive" style="display: 100%;">
                                            <thead style="font-size: 13px;">
                                            <tr>
                                                <th rowspan="2" style="width:3%;">#</th>
                                                <th rowspan="2">Days</th>
                                                <th colspan="6">Shift Time</th>
                                                <th colspan="3">Break Time</i></th>
                                                <th rowspan="2">Remark</th>
                                                <th rowspan="2">Status</th>
                                            </tr>
                                            <tr>
                                                <th>Early Start Time</th>
                                                <th>Start Time</th>
                                                <th>Late Start Time</th>
                                                <th>Early End Time</th>
                                                <th>End Time</th>
                                                <th>Late End Time</th>
                                                <th>Break Start Time</th>
                                                <th>Break End Time</th>
                                                <th>Break Hour</th>
                                            </tr>
                                        </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="closebuttoninfo" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--Start payment term delete modal -->
    <div class="modal fade text-left" id="deletemodal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteform">
                    @csrf
                    <div class="modal-body" style="background-color:#e74a3b">
                        <label strong style="font-size: 16px;font-weight:bold;color:white;">Do you really want to delete this shift?</label>
                        <div class="form-group">
                            <input type="hidden" placeholder="" class="form-control" name="delId" id="delId" readonly="true">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="deletebtns" type="button" class="btn btn-info">Delete</button>
                        <button id="closebuttonk" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End payment term delete modal -->
@endsection

@section('scripts')
    <script type="text/javascript">

        var errorcolor="#ffcccc";
        var endtimeval="23:59";
        var minuteinc="30";
        $(function () {
            cardSection = $('#page-block');
        });

        var j=0;
        var i=0;
        var m=0;
        
        $('.addshift').click(function(){
            $('#operationtypes').val("1");
            $('#recId').val("");
            $('#status').val("Active").select2();
            $('#status').select2({
                minimumResultsForSearch: -1
            });
            $('#modaltitle').html('Add Shift');
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled",false);
            $('#savebutton').show();
            $('#savenewbutton').hide();
            $('#dynamicTable tbody').empty();
            var daytype="";
            var statusval="";
            var days=[];
            days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
            $.each(days, function(m,day) {
                ++m;
                if(parseInt(m)<=5){
                    daytype="Weekdays";
                    statusval="Active";
                }
                if(parseInt(m)>=6){
                    daytype="Weekends";
                    statusval="Inactive";
                }
                $("#dynamicTable > tbody").append('<tr id="rowind'+m+'">'+
                    '<td style="font-weight:bold;width:3%;text-align:center;">0'+m+'</td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                    '<td style="display:none;"><input type="hidden" name="row['+m+'][Days]" id="Days'+m+'" class="Days form-control" readonly="true" style="font-weight:bold;" value="'+day+'"/></td>'+
                    '<td style="width:8%;text-align:center;">'+day+'</td>'+
                    '<td style="width:6%;"><input type="text" class="BlEarlyStartTime form-control blest_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlEarlyStartTime]" id="BlEarlyStartTime'+m+'" onchange="blestimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BlStartTime form-control blst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlStartTime]" id="BlStartTime'+m+'" onchange="blstimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BlLateStartTime form-control bllst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlLateStartTime]" id="BlLateStartTime'+m+'" onchange="bllstimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BlEarlyEndTime form-control bleet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlEarlyEndTime]" id="BlEarlyEndTime'+m+'" onchange="bleetimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BlEndTime form-control blet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlEndTime]" id="BlEndTime'+m+'" onchange="bletimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BlLateEndTime form-control bllet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlLateEndTime]" id="BlLateEndTime'+m+'" onchange="blletimefn('+m+')"></td>'+

                    '<td style="width:6%;"><input type="text" class="BreakStartTime form-control brestime_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BreakStartTime]" id="BreakStartTime'+m+'" onchange="breakStimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BreakEndTime form-control brendtime_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BreakEndTime]" id="BreakEndTime'+m+'" onchange="breakEtimefn('+m+')"></td>'+
                    '<td style="width:6%;"><input type="text" class="BreakHours form-control brehour_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BreakHour]" id="BreakHour'+m+'" readonly></td>'+


                    '<td style="width:6%;display:none;"><input type="text" class="AlEarlyStartTime form-control alest_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlEarlyStartTime]" id="AlEarlyStartTime'+m+'" onchange="alestimefn('+m+')"></td>'+
                    '<td style="width:6%;display:none;"><input type="text" class="AlStartTime form-control alst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlStartTime]" id="AlStartTime'+m+'" onchange="alstimefn('+m+')"></td>'+
                    '<td style="width:6%;display:none;"><input type="text" class="AlLateStartTime form-control allst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlLateStartTime]" id="AlLateStartTime'+m+'" onchange="allstimefn('+m+')"></td>'+
                    '<td style="width:6%;display:none;"><input type="text" class="AlEarlyEndTime form-control aleet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlEarlyEndTime]" id="AlEarlyEndTime'+m+'" onchange="aleetimefn('+m+')"></td>'+
                    '<td style="width:6%;display:none;"><input type="text" class="AlEndTime form-control alet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlEndTime]" id="AlEndTime'+m+'" onchange="aletimefn('+m+')"></td>'+
                    '<td style="width:6%;display:none;"><input type="text" class="AlLateEndTime form-control allet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlLateEndTime]" id="AlLateEndTime'+m+'" onchange="alletimefn('+m+')"></td>'+

                    '<td style="width:10%;"><input type="text" name="row['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" placeholder="Remark..."/></td>'+
                    '<td style="width:7%;"><select id="Status'+m+'" class="select2 form-control form-control Statusdet" name="row['+m+'][Statusval]" onchange="statusch(this)"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></td></tr>'
                );
                $('#Status'+m).val(statusval).trigger('change').select2({minimumResultsForSearch: -1});
                
            });
            
            $('.Statusdet').select2({
                minimumResultsForSearch: -1
            });
            
            hideTime();

            flatpickr('#EarlyStartTimeBl', {enableTime:true,noCalendar:true,time_24hr: true,dateFormat: 'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:"",static:true});
            flatpickr('#EarlyStartTimeAl', {enableTime:true,noCalendar:true,time_24hr: true,dateFormat: 'H:i',minTime:endtimeval,maxTime:"23:59",defaultHour:"",static:true});
            
            flatpickr('.blest_Weekdays', {enableTime:true,noCalendar:true,time_24hr: true,dateFormat: 'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:"",static:true});
            flatpickr('.alest_Weekdays', {enableTime:true,noCalendar:true,time_24hr: true,dateFormat: 'H:i',minTime:endtimeval,maxTime:"23:59",defaultHour:"",static:true});

            flatpickr('#BreakStartTime', {clickOpens:false});
            flatpickr('#BreakEndTime', {clickOpens:false});

            $('#applyweekendval').val("0");

            $("#inlineForm").modal('show');
        });

        $(document).ready(function () {
            var ctable=$('#laravel-datatable-crud').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "order": [[ 1, "desc" ]],
                "pagingType": "simple",
                language: { search: '', searchPlaceholder: "Search here"},
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/shiftlist',
                    type: 'DELETE',
                    beforeSend: function () { 
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                            css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                            },
                            overlayCSS: {
                            opacity: 0.5
                            }
                        });
                    },
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                }, 
                        });     
                    },
                },
                columns: [
                    {data:'DT_RowIndex',width:"3%"},
                    { data: 'id', name: 'id','visible':false},
                    { data: 'ShiftName', name: 'ShiftName',width:"46%"},
                    { data: 'Status', name: 'Status',width:"46%"},
                    { data: 'action', name: 'action',width:"5%"}
                ],
                "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull)
                {
                    if (aData.Status == "Active")
                    {
                        $(nRow).find('td:eq(2)').css({"color": "#4CAF50", "font-weight": "bold","text-shadow":"1px 1px 10px #4CAF50"});
                    }
                    else if (aData.Status == "Inactive")
                    {
                        $(nRow).find('td:eq(2)').css({"color": "#f44336", "font-weight": "bold","text-shadow":"1px 1px 10px #f44336"});
                    }
                }
            });
            hideTime();
        });

        $('#laravel-datatable-crud tbody').on('click', 'tr', function () {
            if($(this).hasClass('selected') ) {
                $(this).removeClass('selected');
            }
            else {
                $('tr.selected').removeClass('selected');
                $(this).addClass('selected');
            }
        });

        function shiftEditFn(recordId) {
            $('#modaltitle').html('Edit Shift');
            $('#operationtypes').val("2");
            $('#dynamicTable > tbody').empty();
            var daytype="";
            var i=0;
            $.ajax({
                type: "get",
                url: "{{url('showshift')}}"+'/'+recordId,
                dataType: "json",
                beforeSend: function () { 
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                },
                complete: function () { 
                    cardSection.block({
                        message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            }, 
                    });     
                },
                success: function (data) {
                    $.each(data.shiftdata, function(key, value) {
                        $('#recId').val(value.id);
                        $('#ShiftName').val(value.ShiftName);
                        $('#Description').val(value.Description);
                        $('#status').select2('destroy');
                        $('#status').val(value.Status).trigger('change').select2({minimumResultsForSearch: -1});
                    });
                    m=0;
                    var i=0;
                    $.each(data.detdata, function(key, value) {
                        ++m;
                        ++i;
                        var days=value.Days;
                        if(parseInt(m)<=5){
                            daytype="Weekdays";
                        }
                        if(parseInt(m)>=6){
                            daytype="Weekends";
                        }

                        $("#dynamicTable > tbody").append('<tr id="rowind'+m+'">'+
                            '<td style="font-weight:bold;width:3%;text-align:center;">0'+m+'</td>'+
                            '<td style="display:none;"><input type="hidden" name="row['+m+'][vals]" id="vals'+m+'" class="vals form-control" readonly="true" style="font-weight:bold;" value="'+m+'"/></td>'+
                            '<td style="display:none;"><input type="hidden" name="row['+m+'][Days]" id="Days'+m+'" class="Days form-control" readonly="true" style="font-weight:bold;" value="'+value.Days+'"/></td>'+
                            '<td style="width:8%;text-align:center;">'+days+'</td>'+
                            '<td style="width:6%;"><input type="text" class="BlEarlyStartTime form-control blest_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlEarlyStartTime]" id="BlEarlyStartTime'+m+'" onchange="blestimefn('+m+')" value="'+value.BlEarlyStartTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BlStartTime form-control blst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlStartTime]" id="BlStartTime'+m+'" onchange="blstimefn('+m+')" value="'+value.BlStartTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BlLateStartTime form-control bllst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlLateStartTime]" id="BlLateStartTime'+m+'" onchange="bllstimefn('+m+')" value="'+value.BlLateStartTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BlEarlyEndTime form-control bleet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlEarlyEndTime]" id="BlEarlyEndTime'+m+'" onchange="bleetimefn('+m+')" value="'+value.BlEarlyEndTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BlEndTime form-control blet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlEndTime]" id="BlEndTime'+m+'" onchange="bletimefn('+m+')" value="'+value.BlEndTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BlLateEndTime form-control bllet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BlLateEndTime]" id="BlLateEndTime'+m+'" onchange="blletimefn('+m+')" value="'+value.BlLateEndTime+'"></td>'+

                            '<td style="width:6%;"><input type="text" class="BreakStartTime form-control brestime_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BreakStartTime]" id="BreakStartTime'+m+'" onchange="breakStimefn('+m+')" value="'+value.BreakStartTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BreakEndTime form-control brendtime_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BreakEndTime]" id="BreakEndTime'+m+'" onchange="breakEtimefn('+m+')" value="'+value.BreakEndTime+'"></td>'+
                            '<td style="width:6%;"><input type="text" class="BreakHour form-control brehour_'+daytype+'" placeholder="HH:MM" name="row['+m+'][BreakHour]" id="BreakHour'+m+'" onchange="breakHourfn('+m+')" readonly value="'+value.BreakHour+'"></td>'+
                          
                            '<td style="width:6%;display:none;"><input type="text" class="AlEarlyStartTime form-control alest_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlEarlyStartTime]" id="AlEarlyStartTime'+m+'" onchange="alestimefn('+m+')" value="'+value.AlEarlyStartTime+'"></td>'+
                            '<td style="width:6%;display:none;"><input type="text" class="AlStartTime form-control alst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlStartTime]" id="AlStartTime'+m+'" onchange="alstimefn('+m+')" value="'+value.AlStartTime+'"></td>'+
                            '<td style="width:6%;display:none;"><input type="text" class="AlLateStartTime form-control allst_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlLateStartTime]" id="AlLateStartTime'+m+'" onchange="allstimefn('+m+')" value="'+value.AlLateStartTime+'"></td>'+
                            '<td style="width:6%;display:none;"><input type="text" class="AlEarlyEndTime form-control aleet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlEarlyEndTime]" id="AlEarlyEndTime'+m+'" onchange="aleetimefn('+m+')" value="'+value.AlEarlyEndTime+'"></td>'+
                            '<td style="width:6%;display:none;"><input type="text" class="AlEndTime form-control alet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlEndTime]" id="AlEndTime'+m+'" onchange="aletimefn('+m+')" value="'+value.AlEndTime+'"></td>'+
                            '<td style="width:6%;display:none;"><input type="text" class="AlLateEndTime form-control allet_'+daytype+'" placeholder="HH:MM" name="row['+m+'][AlLateEndTime]" id="AlLateEndTime'+m+'" onchange="alletimefn('+m+')" value="'+value.AlLateEndTime+'"></td>'+

                            '<td style="width:10%;"><input type="text" name="row['+m+'][Remark]" id="Remark'+m+'" class="Remark form-control" placeholder="Remark..." value="'+value.Remark+'"/></td>'+
                            '<td style="width:7%;"><select id="Status'+m+'" class="select2 form-control form-control Statusdet" name="row['+m+'][Statusval]" onchange="statusch(this)"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></td></tr>'
                        );

                        flatpickr('#BlEarlyStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:value.BlEarlyStartTime});
                        flatpickr('#BlStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BlEarlyStartTime,maxTime:endtimeval,defaultHour:value.BlStartTime});
                        flatpickr('#BlLateStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BlStartTime,maxTime:endtimeval,defaultHour:value.BlLateStartTime});
                        flatpickr('#BlEarlyEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BlLateStartTime,maxTime:endtimeval,defaultHour:value.BlEarlyEndTime});
                        flatpickr('#BlEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BlEarlyEndTime,maxTime:endtimeval,defaultHour:value.BlEndTime});
                        flatpickr('#BlLateEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BlEndTime,maxTime:endtimeval,defaultHour:value.BlLateEndTime});

                        flatpickr('#BreakStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BlEarlyStartTime,maxTime:value.BlLateEndTime,defaultHour:value.BreakStartTime});
                        flatpickr('#BreakEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.BreakStartTime,maxTime:value.BlLateEndTime,defaultHour:value.BreakEndTime});
                        
                        flatpickr('#AlEarlyStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:endtimeval,maxTime:"23:59",defaultHour:value.AlEarlyStartTime});
                        flatpickr('#AlStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.AlEarlyStartTime,maxTime:"23:59",defaultHour:value.AlStartTime});
                        flatpickr('#AlLateStartTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.AlStartTime,maxTime:"23:59",defaultHour:value.AlLateStartTime});
                        flatpickr('#AlEarlyEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.AlLateStartTime,maxTime:"23:59",defaultHour:value.AlEarlyEndTime});
                        flatpickr('#AlEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.AlEarlyEndTime,maxTime:"23:59",defaultHour:value.AlEndTime});
                        flatpickr('#AlLateEndTime'+m, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:value.AlEndTime,maxTime:"23:59",defaultHour:value.AlLateEndTime});

                        var statusdefopt='<option selected value="'+value.Status+'">'+value.Status+'</option>';
                        $("#Status"+m+" option[value='"+value.Status+"']").remove(); 
                        
                        $('#Status'+m).append(statusdefopt);
                        $('#Status'+m).select2({
                            minimumResultsForSearch: -1
                        });
                    });
                    $('#status').select2({
                        minimumResultsForSearch: -1
                    });
                    $('#applyweekendval').val("0");
                    $('#applyweekendcbx').prop('checked',false);
                    $('#savebutton').text('Update');
                    $('#savebutton').prop("disabled",false);
                    $("#inlineForm").modal('show');
                },
            }); 
        }

        function shiftInfoFn(recordId) {
            $.ajax({
                type: "get",
                url: "{{url('showshift')}}"+'/'+recordId,
                dataType: "json",
                beforeSend: function () { 
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                },
                complete: function () { 
                    cardSection.block({
                        message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            }, 
                    });     
                },
                success: function (data) {
                    $.each(data.shiftdata, function(key, value) {
                        $('#shiftnamelbl').html(value.ShiftName);
                        $('#descriptionlbl').html(value.Description);
                        $('#createdbylbl').html(value.CreatedBy);
                        $('#createddatelbl').html(value.CreatedDateTime);
                        $('#lasteditedbylbl').html(value.LastEditedBy);
                        $('#lastediteddatelbl').html(value.UpdatedDateTime);
                        if(value.Status=="Active"){
                            $("#statuslbl").html("<span style='color:#1cc88a;font-weight:bold;text-shadow;1px 1px 10px #1cc88a;font-size:14px;'>"+value.Status+"</span>");
                        }
                        else{
                            $("#statuslbl").html("<span style='color:#e74a3b;font-weight:bold;text-shadow;1px 1px 10px #e74a3b;font-size:14px;'>"+value.Status+"</span>");
                        }
                    });
                    
                },
            }); 

            $('#shiftdetailtbl').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                searchHighlight: true,
                "lengthMenu": [50,100],
                "order": [
                    [0, "asc"]
                ],
                "pagingType": "simple",
                language: {
                    search: '',
                    searchPlaceholder: "Search here"
                },
                scrollY:'55vh',
                scrollX: true,
                scrollCollapse: true,
                "dom": "<'row'<'col-lg-10 col-md-10 col-xs-8'f><'col-lg-2 col-md-2 col-xs-8'>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-3'><'col-sm-12 col-md-4'p>>",
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/shiftdetlist/'+recordId,
                    type: 'DELETE',
                    dataType: "json",
                    beforeSend: function () { 
                        cardSection.block({
                            message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                            css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                            },
                            overlayCSS: {
                            opacity: 0.5
                            }
                        });
                    },
                    complete: function () { 
                        cardSection.block({
                            message:
                                '',
                                timeout: 1,
                                css: {
                                backgroundColor: '',
                                color: '',
                                border: ''
                                }, 
                        });     
                    },
                },

                columns: [
                    { data:'DT_RowIndex'},
                    {
                        data: 'Days',
                        name: 'Days',
                    },
                    {
                        data: 'BlEarlyStartTime',
                        name: 'BlEarlyStartTime',
                    },
                    {
                        data: 'BlStartTime',
                        name: 'BlStartTime'
                    },
                    {
                        data: 'BlLateStartTime',
                        name: 'BlLateStartTime'
                    },
                    {
                        data: 'BlEarlyEndTime',
                        name: 'BlEarlyEndTime'
                    },
                    {
                        data: 'BlEndTime',
                        name: 'BlEndTime'
                    },
                    {
                        data: 'BlLateEndTime',
                        name: 'BlLateEndTime'
                    },
                    {
                        data: 'BreakStartTime',
                        name: 'BreakStartTime',
                    },
                    {
                        data: 'BreakEndTime',
                        name: 'BreakEndTime'
                    },
                    {
                        data: 'BreakHour',
                        name: 'BreakHour'
                    },
                    {
                        data: 'Remark',
                        name: 'Remark'
                    },
                    {
                        data: 'Status',
                        name: 'Status'
                    },
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    if (aData.Status == "Active") {
                        $(nRow).find('td:eq(12)').css({"color": "#1cc88a", "font-weight": "bold"});
                    } else if (aData.Status == "Inactive") {
                        $(nRow).find('td:eq(12)').css({"color": "#e74a3b", "font-weight": "bold"});
                    }
                }
            });
            $("#informationmodal").modal('show');
        }

        function shiftDeleteFn(recordId) {

            $("#delId").val(recordId);
           
            $('#deletebtns').text('Delete');
            $('#deletebtns').prop("disabled", false);
            $("#deletemodal").modal('show');
            
        }

        $('#savenewbutton').click(function(){
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            $.ajax({
            url:'/savepayment',
                type:'POST',
                data:formData,
                beforeSend:function(){
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                    $('#savenewbutton').text('Saving...');
                    $('#savenewbutton').prop("disabled", true);
                },
                complete: function () { 
                    cardSection.block({
                        message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            }, 
                    });     
                },
                success:function(data) {
                    if(data.errors) {
                        if(data.errors.PaymentTerm){
                            $('#name-error').html( data.errors.PaymentTerm[0]);
                        }
                        
                        if(data.errors.Description){
                            $('#description-error').html( data.errors.Description[0]);
                        }
                        if(data.errors.status){
                            $('#status-error').html( data.errors.status[0]);
                        }
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    if(data.success) {
                        $('#savenewbutton').text('Save & New');
                        $('#savenewbutton').prop("disabled", false);
                        toastrMessage('success',"Successful","Success");
                        closeperiodfn();
                        $('#status').val("Active").select2();
                        $('#status').select2({
                            minimumResultsForSearch: -1
                        });
                    }
                },
            });
        });

        $('#savebutton').click(function(){
            var registerForm = $("#Register");
            var formData = registerForm.serialize();
            var optype = $("#operationtypes").val();
            $.ajax({
            url:'/saveShift',
                type:'POST',
                data:formData,
                beforeSend:function(){
                    cardSection.block({
                        message:
                        '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                        backgroundColor: 'transparent',
                        color: '#fff',
                        border: '0'
                        },
                        overlayCSS: {
                        opacity: 0.5
                        }
                    });
                    if(parseFloat(optype)==1){
                        $('#savebutton').text('Saving...');
                        $('#savebutton').prop("disabled", false);
                    }
                    else if(parseFloat(optype)==2){
                        $('#savebutton').text('Updating...');
                        $('#savebutton').prop("disabled", false);
                    }
                },
                complete: function () { 
                    cardSection.block({
                        message:
                            '',
                            timeout: 1,
                            css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                            }, 
                    });     
                },
                success:function(data) {
                    if(data.errors) {
                        if(data.errors.ShiftName){
                            $('#name-error').html( data.errors.ShiftName[0]);
                        }

                        if(data.errors.Description){
                            $('#description-error').html( data.errors.Description[0]);
                        }
                        if(data.errors.status){
                            $('#status-error').html( data.errors.status[0]);
                        }

                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        toastrMessage('error',"Check your inputs","Error");
                    }
                    else if (data.errorv2 || data.activeerror) {
                        for(var k=1;k<=8;k++){
                            var blestime=($('#BlEarlyStartTime'+k)).val();
                            var blstime=($('#BlStartTime'+k)).val();
                            var bllstime=($('#BlLateStartTime'+k)).val();
                            var bleetime=($('#BlEarlyEndTime'+k)).val();
                            var bletime=($('#BlEndTime'+k)).val();
                            var blletime=($('#BlLateEndTime'+k)).val();
                            var alestime=($('#AlEarlyStartTime'+k)).val();
                            var alstime=($('#AlStartTime'+k)).val();
                            var allstime=($('#AlLateStartTime'+k)).val();
                            var aleetime=($('#AlEarlyEndTime'+k)).val();
                            var aletime=($('#AlEndTime'+k)).val();
                            var alletime=($('#AlLateEndTime'+k)).val();
                            var status=($('#Status'+k)).val();
                            
                            if(($('#BlEarlyStartTime'+k).val())!=undefined){
                                if((blestime==""||blestime==null) && status=="Active"){
                                    $('#BlEarlyStartTime'+k).css("background", errorcolor);
                                }
                                if(blestime>blstime){
                                    $('#BlEarlyStartTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#BlStartTime'+k).val())!=undefined){
                                if((blstime==""||blstime==null) && status=="Active"){
                                    $('#BlStartTime'+k).css("background", errorcolor);
                                }
                                if(blstime>bllstime){
                                    $('#BlStartTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#BlLateStartTime'+k).val())!=undefined){
                                if((bllstime==""||bllstime==null) && status=="Active"){
                                    $('#BlLateStartTime'+k).css("background", errorcolor);
                                }
                                if(bllstime>bleetime){
                                    $('#BlLateStartTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#BlEarlyEndTime'+k).val())!=undefined){
                                if((bleetime==""||bleetime==null) && status=="Active"){
                                    $('#BlEarlyEndTime'+k).css("background", errorcolor);
                                }
                                if(bleetime>bletime){
                                    $('#BlEarlyEndTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#BlEndTime'+k).val())!=undefined){
                                if((bletime==""||bletime==null) && status=="Active"){
                                    $('#BlEndTime'+k).css("background", errorcolor);
                                }
                                if(bletime>blletime){
                                    $('#BlEndTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#BlLateEndTime'+k).val())!=undefined){
                                if((bletime==""||bletime==null) && status=="Active"){
                                    $('#BlLateEndTime'+k).css("background", errorcolor);
                                }
                            }


                            if(($('#AlEarlyStartTime'+k).val())!=undefined){
                                if((alestime==""||alestime==null) && status=="Active"){
                                    $('#AlEarlyStartTime'+k).css("background", errorcolor);
                                }
                                if(alestime>alstime){
                                    $('#AlEarlyStartTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#AlStartTime'+k).val())!=undefined){
                                if((alstime==""||alstime==null) && status=="Active"){
                                    $('#AlStartTime'+k).css("background", errorcolor);
                                }
                                if(alstime>allstime){
                                    $('#AlStartTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#AlLateStartTime'+k).val())!=undefined){
                                if((allstime==""||allstime==null) && status=="Active"){
                                    $('#AlLateStartTime'+k).css("background", errorcolor);
                                }
                                if(allstime>aleetime){
                                    $('#AlLateStartTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#AlEarlyEndTime'+k).val())!=undefined){
                                if((aleetime==""||aleetime==null) && status=="Active"){
                                    $('#AlEarlyEndTime'+k).css("background", errorcolor);
                                }
                                if(aleetime>aletime){
                                    $('#AlEarlyEndTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#AlEndTime'+k).val())!=undefined){
                                if((aletime==""||aletime==null) && status=="Active"){
                                    $('#AlEndTime'+k).css("background", errorcolor);
                                }
                                if(aletime>alletime){
                                    $('#AlEndTime'+k).css("background", errorcolor);
                                }
                            }

                            if(($('#AlLateEndTime'+k).val())!=undefined){
                                if((aletime==""||aletime==null) && status=="Active"){
                                    $('#AlLateEndTime'+k).css("background", errorcolor);
                                }
                            }

                        }
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        toastrMessage('error',"Please insert valid data on highlighted fields","Error");
                    }
                    else if(data.success) {
                        if(parseFloat(optype)==1){
                            $('#savebutton').text('Save');
                            $('#savebutton').prop("disabled", false);
                        }
                        else if(parseFloat(optype)==2){
                            $('#savebutton').text('Update');
                            $('#savebutton').prop("disabled", false);
                        }
                        toastrMessage('success',"Successful","Success");
                        closeperiodfn();
                        $("#inlineForm").modal('hide');
                    }
                },
            });
        });

        $('#deletebtns').click(function() {
            var delform = $("#deleteform");
            var formData = delform.serialize();
            $.ajax({
                url: '/deleteshift',
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    cardSection.block({
                        message:
                            '<div class="d-flex justify-content-center align-items-center"><p class="mr-50 mb-50">Loading Please Wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                        css: {
                            backgroundColor: 'transparent',
                            color: '#fff',
                            border: '0'
                        },
                        overlayCSS: {
                            opacity: 0.5
                        }
                    });
                    $('#deletebtns').text('Deleting...');
                    $('#deletebtns').prop("disabled", true);
                },
                complete: function () { 
                    cardSection.block({
                        message:'',
                        timeout: 1,
                        css: {
                            backgroundColor: '',
                            color: '',
                            border: ''
                        }, 
                    });     
                },
                success: function(data) {
                    if(data.errors) {
                        $("#deletemodal").modal('hide');
                        toastrMessage('error',"Error found</br>This record cannot be deleted because it exists with other records.","Error");
                    }
                    if(data.success){
                        $('#deletebtns').text('Delete');
                        $('#deletebtns').prop("disabled", false);
                        var oTable = $('#laravel-datatable-crud').dataTable();
                        oTable.fnDraw(false);
                        toastrMessage('success',"Successful","Success");
                        $("#deletemodal").modal('hide');
                    }
                }
            });
        });

        function statusch(ele) {
            var rowid = $(ele).closest('tr').find('.vals').val();

            $('#BlEarlyStartTime'+rowid).css("background","#FFFFFF");
            $('#BlStartTime'+rowid).css("background","#FFFFFF");
            $('#BlLateStartTime'+rowid).css("background","#FFFFFF");
            $('#BlEarlyEndTime'+rowid).css("background","#FFFFFF");
            $('#BlEndTime'+rowid).css("background","#FFFFFF");
            $('#BlLateEndTime'+rowid).css("background","#FFFFFF");
            $('#AlEarlyStartTime'+rowid).css("background","#FFFFFF");
            $('#AlStartTime'+rowid).css("background","#FFFFFF");
            $('#AlLateStartTime'+rowid).css("background","#FFFFFF");
            $('#AlEarlyEndTime'+rowid).css("background","#FFFFFF");
            $('#AlEndTime'+rowid).css("background","#FFFFFF");
            $('#AlLateEndTime'+rowid).css("background","#FFFFFF");
        }


        function hideTime(){
            flatpickr('#StartTimeBl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#LateStartTimeBl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#EarlyEndTimeBl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#EndTimeBl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#LateEndTimeBl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#StartTimeAl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#LateStartTimeAl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#EarlyEndTimeAl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#EndTimeAl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('#LateEndTimeAl', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.BlStartTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.BlLateStartTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.BlEarlyEndTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.BlEndTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.BlLateEndTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.AlStartTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.AlLateStartTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.AlEarlyEndTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.AlEndTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
            flatpickr('.AlLateEndTime', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat: 'H:i'});
        }

        $(function() {
            $("#applyweekendcbx").click(function() {
                var blestime=$('#EarlyStartTimeBl').val();
                var blstime=$('#StartTimeBl').val();
                var bllstime=$('#LateStartTimeBl').val();
                var bleetime=$('#EarlyEndTimeBl').val();
                var bletime=$('#EndTimeBl').val();
                var blletime=$('#LateEndTimeBl').val();

                var alestime=$('#EarlyStartTimeAl').val();
                var alstime=$('#StartTimeAl').val();
                var allstime=$('#LateStartTimeAl').val();
                var aleetime=$('#EarlyEndTimeAl').val();
                var aletime=$('#EndTimeAl').val();
                var alletime=$('#LateEndTimeAl').val();

                var breakstart=$('#BreakStartTime').val();
                var breakend=$('#BreakEndTime').val();
                var breakhour=$('#BreakHour').val();

                if ($(this).is(":checked")) 
                {
                    $('#applyweekendval').val('1');
                    
                    $('.blest_Weekends').val(blestime);
                    $('.blst_Weekends').val(blstime);
                    $('.bllst_Weekends').val(bllstime);
                    $('.bleet_Weekends').val(bleetime);
                    $('.blet_Weekends').val(bletime);
                    $('.bllet_Weekends').val(blletime);

                    $('.alest_Weekends').val(alestime);
                    $('.alst_Weekends').val(alstime);
                    $('.allst_Weekends').val(allstime);
                    $('.aleet_Weekends').val(aleetime);
                    $('.alet_Weekends').val(aletime);
                    $('.allet_Weekends').val(alletime);

                    $('.brestime_Weekends').val(breakstart);
                    $('.brendtime_Weekends').val(breakend);
                    $('.brehour_Weekends').val(breakhour);
                    
                    flatpickr('.blest_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultDate:blestime});
                    flatpickr('.blst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:blestime,maxTime:endtimeval,defaultDate:blstime});
                    flatpickr('.bllst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:blstime,maxTime:endtimeval,defaultDate:bllstime});
                    flatpickr('.bleet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:bllstime,maxTime:endtimeval,defaultDate:bleetime});
                    flatpickr('.blet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:bleetime,maxTime:endtimeval,defaultDate:bletime});
                    flatpickr('.bllet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:bletime,maxTime:endtimeval,defaultDate:blletime});

                    flatpickr('.brestime_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:blestime,maxTime:blletime,defaultDate:breakstart});
                    flatpickr('.brendtime_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:breakstart,maxTime:blletime,defaultDate:breakend});
                    
                    flatpickr('.alest_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:endtimeval,maxTime:endtimeval,defaultDate:alestime});
                    flatpickr('.alst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:alestime,maxTime:endtimeval,defaultDate:alstime});
                    flatpickr('.allst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:alstime,maxTime:endtimeval,defaultDate:allstime});
                    flatpickr('.aleet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:allstime,maxTime:endtimeval,defaultDate:aleetime});
                    flatpickr('.alet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:aleetime,maxTime:endtimeval,defaultDate:aletime});
                    flatpickr('.allet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:aletime,maxTime:endtimeval,defaultDate:alletime});
                    
                    $('#Status6').val("Active").trigger('change').select2({minimumResultsForSearch: -1});
                    $('#Status7').val("Active").trigger('change').select2({minimumResultsForSearch: -1});
                } 
                else
                {
                    $('#applyweekendval').val('0');
                    
                    $('.blest_Weekends').val("");
                    $('.blst_Weekends').val("");
                    $('.bllst_Weekends').val("");
                    $('.bleet_Weekends').val("");
                    $('.blet_Weekends').val("");
                    $('.bllet_Weekends').val("");

                    $('.alest_Weekends').val("");
                    $('.alst_Weekends').val("");
                    $('.allst_Weekends').val("");
                    $('.aleet_Weekends').val("");
                    $('.alet_Weekends').val("");
                    $('.allet_Weekends').val("");

                    $('.brestime_Weekends').val("");
                    $('.brendtime_Weekends').val("");
                    $('.brehour_Weekends').val("");
                    
                    flatpickr('.blest_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
                    flatpickr('.blst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:blestime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.bllst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:blstime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.bleet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:bllstime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.blet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:bleetime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.bllet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:bletime,maxTime:endtimeval,defaultHour:""});
                    
                    flatpickr('.brestime_Weekends', {clickOpens:false});
                    flatpickr('.brendtime_Weekends', {clickOpens:false});

                    flatpickr('.alest_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:endtimeval,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.alst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:alestime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.allst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:alstime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.aleet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:allstime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.alet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:aleetime,maxTime:endtimeval,defaultHour:""});
                    flatpickr('.allet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:aletime,maxTime:endtimeval,defaultHour:""});

                    $('#Status6').val("Inactive").trigger('change').select2({minimumResultsForSearch: -1});
                    $('#Status7').val("Inactive").trigger('change').select2({minimumResultsForSearch: -1});
                }
            });
        });

        function blestimefn(rowid){
            var timeval=$('#BlEarlyStartTime'+rowid).val();
            flatpickr('#BlStartTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            $('#BlEarlyStartTime'+rowid).css("background","#FFFFFF");
        }

        function blstimefn(rowid){
            var timeval=$('#BlStartTime'+rowid).val();
            flatpickr('#BlLateStartTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            $('#BlStartTime'+rowid).css("background","#FFFFFF");
        }

        function bllstimefn(rowid){
            var timeval=$('#BlLateStartTime'+rowid).val();
            flatpickr('#BlEarlyEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            $('#BlLateStartTime'+rowid).css("background","#FFFFFF");
        }

        function bleetimefn(rowid){
            var timeval=$('#BlEarlyEndTime'+rowid).val();
            flatpickr('#BlEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            $('#BlEarlyEndTime'+rowid).css("background","#FFFFFF");
        }

        function bletimefn(rowid){
            var timeval=$('#BlEndTime'+rowid).val();
            flatpickr('#BlLateEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            $('#BlEndTime'+rowid).css("background","#FFFFFF");
        }

        function blletimefn(rowid){
            var timeval=$('#BlLateEndTime'+rowid).val();
            $('#BlLateEndTime'+rowid).css("background","#FFFFFF");
        }

        function alestimefn(rowid){
            var timeval=$('#AlEarlyStartTime'+rowid).val();
            flatpickr('#AlStartTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:endtimeval,maxTime:"23:59",defaultHour:""});
            $('#AlEarlyStartTime'+rowid).css("background","#FFFFFF");
        }

        function alstimefn(rowid){
            var timeval=$('#AlStartTime'+rowid).val();
            flatpickr('#AlLateStartTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            $('#AlStartTime'+rowid).css("background","#FFFFFF");
        }

        function allstimefn(rowid){
            var timeval=$('#AlLateStartTime'+rowid).val();
            flatpickr('#AlEarlyEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            $('#AlLateStartTime'+rowid).css("background","#FFFFFF");
        }

        function aleetimefn(rowid){
            var timeval=$('#AlEarlyEndTime'+rowid).val();
            flatpickr('#AlEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            $('#AlEarlyEndTime'+rowid).css("background","#FFFFFF");
        }

        function aletimefn(rowid){
            var timeval=$('#AlEndTime'+rowid).val();
            flatpickr('#AlLateEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            $('#AlEndTime'+rowid).css("background","#FFFFFF");
        }

        function alletimefn(rowid){
            var timeval=$('#AlLateEndTime'+rowid).val();
            $('#AlLateEndTime'+rowid).css("background","#FFFFFF");
        }

        function breakStimefn(rowid){
            var endtime=$('#LateEndTimeBl').val();
            var timeval=$('#BreakStartTime'+rowid).val();
            flatpickr('#BreakEndTime'+rowid, {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtime});
            $('#BreakStartTime'+rowid).css("background","#FFFFFF");
        }

        function breakEtimefn(rowid){
            var breakstime=$('#BreakStartTime'+rowid).val();
            var breaketime=$('#BreakEndTime'+rowid).val();

            var diff = (new Date("1970-1-1 " + breaketime) - new Date("1970-1-1 " + breakstime) ) /1000/60;
            var hour = parseInt(diff/60);
            var min = diff%60;
            if(min<10){
                min = "0" + min;
            }
            $('#BreakHour'+rowid).val(hour + ":" + min);
            $('#BreakEndTime'+rowid).css("background","#FFFFFF");
        }

        function earlystfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#EarlyStartTimeBl').val();
            flatpickr('#StartTimeBl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            flatpickr('.blest_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});           
            flatpickr('.blst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""}); 

            $('.BlEarlyStartTime').val(timeval);
            $('.BlEarlyStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.blest_Weekends').val("");
                flatpickr('.blest_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
                flatpickr('.blst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultDate:""});
            }
            if(parseInt(appweek)==1){
                $('.blest_Weekends').val(timeval);
                flatpickr('.blest_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultDate:timeval});
                flatpickr('.blst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:""});
            }
        }

        function stimefn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#StartTimeBl').val();
            flatpickr('#LateStartTimeBl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            flatpickr('.blst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});           
            flatpickr('.bllst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});

            $('.BlStartTime').val(timeval);
            $('.BlStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.blst_Weekends').val("");
                flatpickr('.blst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
                flatpickr('.bllst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.blst_Weekends').val(timeval);
                flatpickr('.blst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:timeval});
                flatpickr('.bllst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            }
        }

        function latestfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#LateStartTimeBl').val();
            flatpickr('#EarlyEndTimeBl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            flatpickr('.bllst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});           
            flatpickr('.bleet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});

            $('.BlLateStartTime').val(timeval);
            $('.BlLateStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.bllst_Weekends').val("");
                flatpickr('.bllst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
                flatpickr('.bleet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.bllst_Weekends').val(timeval);
                flatpickr('.bllst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:timeval});
                flatpickr('.bleet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            }
        }

        function earlyetfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#EarlyEndTimeBl').val();
            flatpickr('#EndTimeBl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            flatpickr('.bleet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});           
            flatpickr('.blet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});

            $('.BlEarlyEndTime').val(timeval);
            $('.BlEarlyEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.bleet_Weekends').val("");
                flatpickr('.bleet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
                flatpickr('.blet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.bleet_Weekends').val(timeval);
                flatpickr('.bleet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:timeval});
                flatpickr('.blet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            }
        }

        function etimefn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#EndTimeBl').val();
            flatpickr('#LateEndTimeBl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            flatpickr('.blet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});           
            flatpickr('.bllet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});

            $('.BlEndTime').val(timeval);
            $('.BlEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.blet_Weekends').val("");
                flatpickr('.blet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
                flatpickr('.bllet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.blet_Weekends').val(timeval);
                flatpickr('.blet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:timeval});
                flatpickr('.bllet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});
            }
        }

        function lendtimefn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#LateEndTimeBl').val();
            var eastime=$('#EarlyStartTimeBl').val();
            flatpickr('.bllet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});

            flatpickr('#BreakStartTime', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:eastime,maxTime:timeval,defaultHour:""});

            $('.BlLateEndTime').val(timeval);
            $('.BlLateEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.bllet_Weekends').val("");
                flatpickr('.bllet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:"00:00",maxTime:endtimeval,defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.bllet_Weekends').val(timeval);
                flatpickr('.bllet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:timeval});
            }
        }

        function earlyafstfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#EarlyStartTimeAl').val();
            flatpickr('#StartTimeAl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            flatpickr('.alest_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});           
            flatpickr('.alst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""}); 

            $('.AlEarlyStartTime').val(timeval);
            $('.AlEarlyStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.alest_Weekends').val("");
                flatpickr('.alest_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
                flatpickr('.alst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:""});
            }
            if(parseInt(appweek)==1){
                $('.alest_Weekends').val(timeval);
                flatpickr('.alest_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:timeval});
                flatpickr('.alst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:""});
            }
        }

        function stimealfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#StartTimeAl').val();
            flatpickr('#LateStartTimeAl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            flatpickr('.alst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});           
            flatpickr('.allst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});

            $('.AlStartTime').val(timeval);
            $('.AlStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.alst_Weekends').val("");
                flatpickr('.alst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
                flatpickr('.allst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.alst_Weekends').val(timeval);
                flatpickr('.alst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:timeval});
                flatpickr('.allst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
        }

        function latestalfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#LateStartTimeAl').val();
            flatpickr('#EarlyEndTimeAl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            flatpickr('.allst_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});           
            flatpickr('.aleet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});

            $('.AlLateStartTime').val(timeval);
            $('.AlLateStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.allst_Weekends').val("");
                flatpickr('.allst_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
                flatpickr('.aleet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.allst_Weekends').val(timeval);
                flatpickr('.allst_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:timeval});
                flatpickr('.aleet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
        }

        function earlyetalfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#EarlyEndTimeAl').val();
            flatpickr('#EndTimeAl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            flatpickr('.aleet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});           
            flatpickr('.alet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});

            $('.AlEarlyEndTime').val(timeval);
            $('.AlEarlyEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.aleet_Weekends').val("");
                flatpickr('.aleet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
                flatpickr('.alet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.aleet_Weekends').val(timeval);
                flatpickr('.aleet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:timeval});
                flatpickr('.alet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
        }

        function etimalfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#EndTimeAl').val();
            flatpickr('#LateEndTimeAl', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            flatpickr('.alet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});           
            flatpickr('.allet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});

            $('.AlEndTime').val(timeval);
            $('.AlEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.alet_Weekends').val("");
                flatpickr('.alet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
                flatpickr('.allet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.alet_Weekends').val(timeval);
                flatpickr('.alet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:timeval});
                flatpickr('.allet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
        }

        function lendtimealfn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#LateEndTimeAl').val();
            flatpickr('.allet_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});

            $('.AlLateEndTime').val(timeval);
            $('.AlLateEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.allet_Weekends').val("");
                flatpickr('.allet_Weekends', {enableTime:true,clickOpens:false,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultHour:""});
            }
            if(parseInt(appweek)==1){
                $('.allet_Weekends').val(timeval);
                flatpickr('.allet_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:"23:59",defaultDate:timeval});
            }
        }

        function breakStartTimeFn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#LateEndTimeBl').val();
            var eastime=$('#BreakStartTime').val();
            flatpickr('.brestime_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultHour:""});

            flatpickr('#BreakEndTime', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:eastime,maxTime:timeval});

            $('.BreakStartTime').val(eastime);
            $('.BreakStartTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.brestime_Weekends').val("");
                flatpickr('.brestime_Weekends', {clickOpens:false});
            }
            if(parseInt(appweek)==1){
                $('.brestime_Weekends').val(eastime);
                flatpickr('.brestime_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:timeval,maxTime:endtimeval,defaultDate:eastime});
            }
        }

        function breakEndTimeFn(){
            var appweek=$('#applyweekendval').val();
            var timeval=$('#LateEndTimeBl').val();
            var eastime=$('#BreakStartTime').val();
            var bentime=$('#BreakEndTime').val();

            var diff = (new Date("1970-1-1 " + bentime) - new Date("1970-1-1 " + eastime) ) /1000/60;
            var hour = parseInt(diff/60);
            var min = diff%60;
            if(min<10){
                min = "0" + min;
            }
            $('#BreakHour').val(hour + ":" + min);

            flatpickr('.brendtime_Weekdays', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true,dateFormat:'H:i',minTime:eastime,maxTime:timeval,defaultHour:""});

            $('.BreakEndTime').val(bentime);
            $('.BreakHours').val(hour + ":" + min);
            $('.BreakEndTime').css("background","#FFFFFF");
            if(parseInt(appweek)==0){
                $('.brendtime_Weekends').val("");
                $('.brehour_Weekends').val("");
                flatpickr('.brendtime_Weekends', {clickOpens:false});
            }
            if(parseInt(appweek)==1){
                $('.brendtime_Weekends').val(bentime);
                $('.brehour_Weekends').val(hour + ":" + min);
                flatpickr('.brendtime_Weekends', {enableTime:true,clickOpens:true,noCalendar:true,time_24hr: true ,dateFormat:'H:i',minTime:eastime,maxTime:timeval,defaultDate:bentime});
            }
        }

        function shiftnamefn() {
            $('#name-error').html("");
        }

        function descriptionfn() {
            $('#description-error').html("");
        }

        function statusfn() {
            $('#status-error').html("");
        }

        function closeperiodfn() {
            $('#operationtypes').val("1");
            $('#recId').val("");
            $('#ShiftName').val("");
            $('#Description').val("");
            $('#status').val(null).select2();
            $('#EarlyStartTimeBl').val("");
            $('#StartTimeBl').val("");
            $('#LateStartTimeBl').val("");
            $('#EarlyEndTimeBl').val("");
            $('#EndTimeBl').val("");
            $('#LateEndTimeBl').val("");
            $('#EarlyStartTimeAl').val("");
            $('#StartTimeAl').val("");
            $('#LateStartTimeAl').val("");
            $('#EarlyEndTimeAl').val("");
            $('#EndTimeAl').val("");
            $('#LateEndTimeAl').val("");
            $('#BreakStartTime').val("");
            $('#BreakEndTime').val("");
            $('#BreakHour').val("");
            $('#applyweekendcbx').prop('checked',false);
            $('#name-error').html("");
            $('#size-error').html("");
            $('#description-error').html("");
            $('#status-error').html("");
            $('#savebutton').text('Save');
            $('#savebutton').prop("disabled",false);
            $('#savebutton').show();
            $('#dynamicTable tbody').empty();
            flatpickr('#BreakStartTime', {clickOpens:false});
            flatpickr('#BreakEndTime', {clickOpens:false});
            var oTable = $('#laravel-datatable-crud').dataTable();
            oTable.fnDraw(false);
        }

    </script>
@endsection
