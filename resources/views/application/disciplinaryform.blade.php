@extends('master')
@section('page-title',$update?'Update Disciplinary Record':'Add Disciplinary Record')
@section('page-header',$update?'Update Disciplinary Record':'Add Disciplinary Record')
@section('action-button')
    @parent
    <a href="{{url('disciplinaryindex')}}" class="btn btn-success btn-xs viewall-confirm"><i class="fa fa-list"></i> View All</a>
@endsection
@section('content')
    <div class="row m-b-30 dashboard-header">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-8 card dashboard-product">
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(Session::has('message'))
                            <h6><i class="fa fa-times-circle" style="color:red"></i> {!!Session::get('message')!!}</h6>
                        @endif
                        {{Form::open(['url'=>'savedisciplinary', 'files'=>true])}}
                            {{Form::hidden('Id',$disciplinaryRecord['Id']??old('Id'))}}
                            @if(app('request')->has('redirect'))
                                <?php
                                $append = "";
                                ?>
                                @foreach(app('request')->except('redirect') as $key=>$value)
                                    <?php
                                    if(gettype($value)=='array'){
                                        foreach($value as $x=>$y):
                                            if($append == ''):
                                                $append.="?";
                                            else:
                                                $append.="&";
                                            endif;
                                            $append.="$key"."[]"."=$y";
                                        endforeach;
                                    }else{
                                        if($append == ''):
                                            $append.="?";
                                        else:
                                            $append.="&";
                                        endif;
                                        $append.="$key=$value";
                                    }
                                    $append = urlencode($append);
                                    ?>
                                @endforeach
                                {{Form::hidden('redirect',app('request')->input('redirect').$append)}}
                            @endif
                            <div class="row">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="DepartmentId">Department <span class="required">*</span></label>
                                        <select name="DepartmentId" id="fetch-employees-dept" class="form-control select2" required="required">
                                            <option value="">--SELECT ONE--</option>
                                            @foreach($departments as $department)
                                                <option value="{{$department->Id}}" @if($department->Id == ($disciplinaryRecord['DepartmentId']??old('DepartmentId')))selected="selected"@endif >{{$department->Name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ActionTakenBy">Action Taken By <span class="required">*</span></label>
                                        <input type="text" autocomplete="off" required="required" name="ActionTakenBy" value="{{$disciplinaryRecord['ActionTakenBy']??old('ActionTakenBy')}}" id="ActionTakenBy" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="EmployeeId">Employee <span class="required">*</span></label>
                                        <select name="EmployeeId" id="fetched-employees" class="form-control select2" required="required">
                                            <option value="">--SELECT ONE--</option>
                                            @foreach($employees as $employee)
                                                <option value="{{$employee->Id}}" @if($employee->Id == $disciplinaryRecord['EmployeeId'])selected="selected"@endif>{{$employee->Name}} - CID No.: {{$employee->CIDNo}}, Emp Id: {{$employee->EmpId}} ({{$employee->Designation}})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="RecordDate">Action Taken On <span class="required">*</span></label>
                                        <input type="date" autocomplete="off" required="required" name="RecordDate" value="{{$disciplinaryRecord['RecordDate']??old('RecordDate')}}" id="RecordDate" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="Record">Offense <span class="required">*</span></label>
                                        <input type="text" autocomplete="off" required="required" name="Record" value="{{$disciplinaryRecord['Record']??old('Record')}}" id="Record" class="form-control"/>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="DisciplinaryAction">Disciplinary Action Taken <span class="required">*</span></label>
                                        <select name="DisciplinaryAction" class="form-control select2 fetch-disciplinary-actions" required="required">
                                            <option value="">--SELECT ONE--</option>
                                            @foreach($disciplinaryactions as $disciplinaryaction)
                                                <option value="{{$disciplinaryaction->Id}}" @if($disciplinaryaction->Id == ($disciplinaryRecord['DisciplinaryAction']??old('DisciplinaryAction')))selected="selected"@endif >{{$disciplinaryaction->Name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row suspension-date-form">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="FromDate">From Date <span class="required">*</span></label>
                                        <input type="date" autocomplete="off" required="required" name="FromDate" value="{{$disciplinaryRecord['FromDate']??old('FromDate')}}" id="FromDate" class="form-control fromdate"/>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="ToDate">Till Date <span class="required">*</span></label>
                                        <input type="date" autocomplete="off" required="required" name="ToDate" value="{{$disciplinaryRecord['ToDate']??old('ToDate')}}" id="ToDate" class="form-control todate"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row duration-calc">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="Duration">Duration <span class="required">*</span></label>
                                        <input type="text" readonly="readonly" autocomplete="off" required="required" name="Duration" value="{{$disciplinaryRecord['Duration']??old('Duration')}}" id="Duration" class="form-control"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row file-document">
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="FileName">File Name <span class="required">*</span></label>
                                        <input type="text" id="FileName" required="required" name="FileName" value="{{$disciplinaryRecord['FileName']??old('FileName')}}" autocomplete="off" class="form-control"/>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <input type="hidden" name="FilePath" id="FilePath" />
                                    @if($disciplinaryRecord->FilePath)
                                        <a href="{{asset($disciplinaryRecord->FilePath)}}" class="btn btn-primary"><i class="fa fa-download"></i> {{$disciplinaryRecord->FileName}}</a><br>
                                    @endif
                                    <div class="form-group">
                                        <label for="File">File @if($disciplinaryRecord->Id)(OVERWRITE)@else<span class="required">*</span>@endif</label>
                                        <input type="file" id="File" @if(!$disciplinaryRecord->Id)required="required"@endif accept=".pdf" name="File" autocomplete="off" class="form-control guideline-doc"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="RecordDescription">Action Taken <span class="required">*</span></label>
                                        <textarea autocomplete="off" required="required" rows="3" name="RecordDescription" id="RecordDescription" class="form-control">{{$disciplinaryRecord['RecordDescription']??old('RecordDescription')}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">{{$update?'Update':'Add'}}</button>
                            @if(app('request')->has('redirect'))
                                <a href="{{url(app('request')->input('redirect').$append)}}" style="" class="btn btn-danger"><i class="fa fa-times"></i> Cancel</a>
                            @else
                                <a href="{{url('employeeindex')}}" style="" class="btn btn-danger"><i class="fa fa-times"></i> Cancel</a>
                            @endif
                        {{Form::close()}}
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop
