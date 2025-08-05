@extends('master')
@section('page-title','Compute PMS')
@section('page-header',"Compute PMS")
@section('pagescripts')
    <script>
        $( function() {
            $( "#accordion" ).accordion({
                collapsible: true,
                heightStyle: "content",
                active: false
            });
        } );
    </script>
@endsection
@section('content')
    <div class="row m-b-30 dashboard-header">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-sm-12 card" style="padding-top: 10px;padding-bottom: 10px;">
                        <div class="row">
                            <div class="col-md-12">
                                @if(Auth::user()->RoleId == 1)
                                    <br>
                                    <div class="row">
                                        <div class="col-md-4">
                                            {{Form::open(['url'=>'computedepartmentadjustment'])}}
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="DepartmentId">Department <span class="required">*</span></label>
                                                            <select name="DepartmentId" required="required" id="DepartmentId" class="form-control select2">
                                                                <option value="">--SELECT--</option>
                                                                @foreach($departments as $department)
                                                                    <option value="{{$department->Id}}">{{$department->Name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="DepartmentTargetRevenue">Target Revenue <span class="required">*</span></label>
                                                        <input type="number" id="DepartmentTargetRevenue" onkeydown="return event.keyCode !== 69" step="any" value="" required="required" name="DepartmentTargetRevenue" autocomplete="off" class="form-control"/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="DepartmentAchievedRevenue">Revenue Achieved <span class="required">*</span></label>
                                                        <input type="number" id="DepartmentAchievedRevenue" onkeydown="return event.keyCode !== 69" step="any" value="" required="required" name="DepartmentAchievedRevenue" autocomplete="off" class="form-control"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="DepartmentCalculated">% of Revenue Achieved from the Target Revenue (Calculated)</label>
                                                        <input type="hidden" name="DepartmentAdjustementValue" id="DepartmentAdjustementValue" value="" />
                                                        <input type="number" readonly="readonly" onkeydown="return event.keyCode !== 69" step="any" autocomplete="off" value="" required="required" id="DepartmentCalculated" class="form-control"/>
                                                    </div>
                                                    <div id="html-output"></div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-success" id="compute-adjustment" disabled="disabled"><i class="fa fa-calculator"></i> Compute Adjustment</button>
                                            {{Form::close()}}
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
