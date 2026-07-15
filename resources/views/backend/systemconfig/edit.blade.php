@extends('backend.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }} | {{ucfirst($type)}} | {{ucfirst($subtype)}} | Config
@stop

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">{{ucfirst($type)}} - {{ucfirst($subtype)}} - Config</h3>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    <!-- /.card-header -->
                    <!-- form start -->
                    {{ Form::open(array('method'=>'post','route' => ['backend.config', $type,$subtype],'files'=>true)) }}
                        <div class="card-body">
                            @foreach($configFields as $fieldName => $fieldOptions)
                                @php
                                    $fieldType = $fieldOptions['type'];
                                @endphp
                                <div class="form-group">
                                    {!! Form::labelRequired($fieldName,$fieldOptions['label'],[],$fieldOptions['required']) !!}
{{--                                    {{Form::$fieldOptions['type']($fieldName,['value' => old($fieldName),'options'=>$fieldOptions])}}--}}
                                    @if($fieldType == 'customfile')
                                        {!! Form::$fieldType($fieldName, (isset($recordValues[$fieldName]))?$recordValues[$fieldName]:'', $fieldOptions['attributes']) !!}
                                        <span class="help-block m-b-none">{!! ($errors->has($fieldName) ? $errors->first($fieldName) : '') !!}</span>
                                        <img id="pre_image" src="{!! url((isset($recordValues[$fieldName]))?$recordValues[$fieldName]:'') !!}" width="100px" height="auto">
                                    @else
                                    {!! Form::$fieldType($fieldName, (isset($recordValues[$fieldName]))?$recordValues[$fieldName]:'', $fieldOptions['attributes']) !!}
                                    <span class="help-block m-b-none">{!! ($errors->has($fieldName) ? $errors->first($fieldName) : '') !!}</span>
                                @endif
                                </div>

                            @endforeach
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
