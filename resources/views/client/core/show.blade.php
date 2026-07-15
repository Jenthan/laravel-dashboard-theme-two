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

        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <div class="text-end">
                            <a href="{{Route('client.client',array($moduleName,'List'))}}" style="margin-right: 5px;"><button class="btn list-button">List All</button></a>

                            @if(!in_array($moduleName, ['Depositaccepted', 'Depositrejected','Withdrawtaccepted','Withdrawrejected','Accountrequest','Accountrequestrejected']))
                                @if($moduleName == 'Withdrawqueue')
                                    <a href="{{Route('client.client',array('Withdraw','Edit',$recordModel->id))}}" class="btn add-button waves-effect waves-light">
                                        <i class="ri-add-box-fill me-2"></i>Edit Withdraw

                                    </a>
                                @else
                                    <a href="{{Route('client.client',array($moduleName,'Edit',$recordModel->id))}}" class="btn add-button waves-effect waves-light">
                                        <i class="ri-add-box-fill me-2"></i>Edit
                                        @if(property_exists($model, 'moduleLabel'))
                                            {{$model->moduleLabel}}
                                        @else
                                            {{$moduleName}}
                                        @endif
                                    </a>
                                @endif
                            @endif

                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                    <!-- /.card-header -->
                    <!-- form start -->
                    <div class="card-body">
                            @foreach($recordModel->fields as $blockName)
                                @foreach($blockName['fields'] as $fieldName=>$fieldOptions)
                                @if(in_array($fieldName, ['password']))
                                    @continue
                                @endif
                                @php
                                    $fieldType = $fieldOptions['type'];
                                if($fieldType == 'reference'){
                                                $functionName = $fieldOptions['reference_function'];
                                                $referenceModule = $fieldOptions['reference_model'];
                                                $referenceField =$fieldOptions['reference_entityfield'];
                                                $value = '';
                                                if(!is_null($recordModel->$functionName)){
                                                    $entityFields = explode(',',$referenceField);
                                                    foreach($entityFields as $key => $enityField){
                                                        if($key != 0){
                                                         $value .= ' ';
                                                        }
                                                        $value.= $recordModel->$functionName->$enityField;
                                                    }
                                                    $value = '<a href="'.Route('client.client',array($referenceModule,'Show',$recordModel->$fieldName)).'">'.$value.'</a>';
                                                }
                                            }
                                @endphp
                            <div class="row">
                                     <div class="col-sm-12 @if($fieldType == 'textarea') col-md-12 @else col-md-4 @endif">
                                        <label style="font-weight:bold;">{{$fieldOptions['label']}}</label>
                                     </div>
                                    <div class="@if($fieldType == 'textarea') col-md-12 @else col-md-8 @endif col-sm-12">
                                        @if($fieldType === 'customfile' || $fieldType === 'file')
                                            @if(isset($recordModel->$fieldName) && !empty($recordModel->$fieldName) && is_file($recordModel->$fieldName))
                                                <img id="pre_image" src="{!! url($recordModel->$fieldName) !!}" style="max-width:75px;height:auto;">
                                            @endif
                                        @elseif($fieldType == 'reference')
                                            {!! $value !!}
                                        @elseif($fieldType === 'checkbox')
                                            @if($recordModel->$fieldName == 1)
                                                <i class="ion ion-md-checkmark" style="color: green;"></i>
                                            @else
                                                <i class="ion ion-md-close red" style="color: red;"></i>
                                            @endif
                                        @elseif($fieldType == 'select')
                                            @php
                                            if($fieldOptions['options'][$recordModel->$fieldName] == ''){
                                                dd($fieldOptions['options'][$recordModel->$fieldName]);
                                            }
                                            @endphp
                                            @if($fieldOptions['options'][$recordModel->$fieldName])
                                                {{ $fieldOptions['options'][$recordModel->$fieldName] }}
                                            @else
                                                {{ $recordModel->$fieldName }}
                                            @endif
                                        @else
                                            {!! $recordModel->$fieldName !!}
                                        @endif
                                    </div>
                                {{-- </div> --}}

                            </div>
                            <hr />
                            @endforeach
                            @endforeach
                        </div>
                        <!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>

    @if($recordModel->isAddress)
        @include('backend.address.address_show')
    @endif
@stop
