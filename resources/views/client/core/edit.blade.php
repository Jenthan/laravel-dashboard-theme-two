@extends('client.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }} | {{$moduleName}} | {{$view}}
@stop
@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">
                        @if(property_exists($model, 'moduleLabel'))
                            {{$model->moduleLabel}}
                        @else
                            {{$moduleName}}
                        @endif
                        List
                    </h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">{{ $moduleName }}</a></li>
                            <li class="breadcrumb-item active">{{$view}}</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        {{ Form::open(array('method'=>'post','route' => ['client.client', $moduleName,'Save',$id],'files'=>true)) }}

                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>{{ $message }}</strong>
                    </div>
                @endif

                <div class="card">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                        
                    <div class="card-body">
                        @foreach($recordModel->fields as $blockName => $blockModel)
                            @php
                                $blockFields = $recordModel->fields[$blockName]['fields'];
                            @endphp
                            @foreach($blockModel['fields'] as $fieldName =>$fieldOptions )

                                @php
                                    $fieldType = $fieldOptions['type'];
                                       if($fieldType == 'reference'){
                                           $functionName = $fieldOptions['reference_function'];
                                           $referenceField = explode(',',$fieldOptions['reference_entityfield']);
                                           $value = [];
                                           if(!is_null($recordModel->$functionName)){
                                           $referenceFieldValue = '';
                                               if(is_array($referenceField)){
                                                   foreach($referenceField as $key => $field){
                                                       $referenceFieldValue .= ($key != 0)?' ':'';
                                                       $referenceFieldValue .= $recordModel->$functionName->$field;
                                                   }
                                               }else{
                                                   $referenceFieldValue = $recordModel->$functionName->$referenceField;
                                               }
                                             $value[$recordModel->$functionName->id] = $referenceFieldValue;
                                           }
                                       }
                                @endphp


                                <div class="row mb-3">

                                    @if($fieldType !== 'hidden')
                                        {!! Form::labelRequired($fieldName,$blockFields[$fieldName]['label'],[],$blockFields[$fieldName]['required'],$fieldOptions) !!}

                                    @endif
                                    <div class="col-sm-9">
                                        @if($fieldType == 'customfile')
                                            {!! Form::$fieldType($fieldName, (isset($recordModel->$fieldName))?$recordModel->$fieldName:'', ($id)?$fieldOptions['e_attributes']:$fieldOptions['c_attributes']) !!}

                                            <img id="pre_image"
                                                 style="@if(!isset($recordModel->$fieldName) || $recordModel->$fieldName == '') display:none; @endif"
                                                 src="{!! url((isset($recordModel->$fieldName))?$recordModel->$fieldName:'') !!}"
                                                 width="100px" height="auto" alt="image">


                                        @elseif($fieldType == 'reference')
                                            {!! Form::$fieldType($fieldName, $value, $fieldOptions) !!}

                                        @elseif($fieldType == 'select')
                                            {!! Form::$fieldType($fieldName, $fieldOptions['options'], (isset($recordModel->$fieldName))?$recordModel->$fieldName:'', ($id)?$blockFields[$fieldName]['e_attributes']:$blockFields[$fieldName]['c_attributes']) !!}

                                        @elseif($fieldType == 'checkbox')
                                            {{ Form::$fieldType($fieldName,(isset($recordModel->$fieldName))?'1':'0',(isset($recordModel->$fieldName) & $recordModel->$fieldName == 1)?true:false, ($id)?$blockFields[$fieldName]['e_attributes']:$blockFields[$fieldName]['c_attributes']) }}
                                        @elseif($fieldType == 'password')
                                            {!! Form::$fieldType($fieldName, ($id)?$blockFields[$fieldName]['e_attributes']:$blockFields[$fieldName]['c_attributes']) !!}
                                        @else
                                            {!! Form::$fieldType($fieldName, (isset($recordModel->$fieldName))?$recordModel->$fieldName:'', ($id)?$blockFields[$fieldName]['e_attributes']:$blockFields[$fieldName]['c_attributes']) !!}

                                        @endif


                                            <span class="row help-block m-b-none required">{!! ($errors->has($fieldName) ? $errors->first($fieldName) : '') !!}</span>

                                    </div>


                                </div>

                            @endforeach
                        @endforeach

                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9 text-end">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <a href="javascript:void(0);" onclick="history.back()" class="btn btn-danger flex">Cancel</a>
                            </div>
                        </div>

                    </div>
                </div>

        </form>
    </div>
@stop
