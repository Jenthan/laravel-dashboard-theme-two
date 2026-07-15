@extends('backend.layouts.layout')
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
                            @if(!in_array($moduleName, ['Depositaccepted', 'Depositrejected','Withdrawtaccepted','Withdrawrejected']))
                                @if($moduleName == 'Withdrawqueue')
                                    @permission('create.'.strtolower($moduleName))
                                        <a href="{{Route('backend.backend',array('Withdraw','Edit'))}}" class="btn add-button waves-effect waves-light">
                                            <i class="ri-add-box-fill me-2"></i>Add
                                            @if(property_exists($model, 'moduleLabel'))
                                                {{$model->moduleLabel}}
                                            @else
                                                {{$moduleName}}
                                            @endif
                                        </a>
                                    @endpermission
                                @else
                                    @permission('create.'.strtolower($moduleName))
                                        <a href="{{Route('backend.backend',array($moduleName,'Edit'))}}" class="btn add-button waves-effect waves-light">
                                            <i class="ri-add-box-fill me-2"></i>Add
                                            @if(property_exists($model, 'moduleLabel'))
                                                {{$model->moduleLabel}}
                                            @else
                                                {{$moduleName}}
                                            @endif
                                        </a>
                                    @endpermission
                                @endif
                            @endif



                            @if(property_exists($model, 'isBulk_export'))
                                @if ($model->isBulk_export == true)
                                    <a href="">
                                        <button class="btn btn-light">Export
                                        </button>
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
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <!-- /.card-header -->
                    <!-- form start -->
                    <div class="card-body">
                        <div class="csv-row" style="display: flex;flex-wrap: nowrap;justify-content: space-between;">
                            @role('admin')
                                <div class="col">
                                    @if(property_exists($model, 'isBulk_import'))
                                        @if ($model->isBulk_import == true)
                                            {{ Form::open(array('class'=>'form-inline','method'=>'post','route' => ['backend.backend', $moduleName,'Importfile'],'files'=>true))}}
                                                <label class="sr-only" for="inlineFormInputGroupUsername2">Username</label>
                                                <div class="input-group mb-2 mr-sm-2">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text">CSV</div>
                                                    </div>
                                                    <input type="file" class="form-control" id="inlineFormInputcsv" name="csv_file" placeholder="Input your csv here">
                                                </div>

                                                <button type="submit" class="btn btn-primary mb-2">Submit</button>
                                            {{ Form::close() }}
                                        @endif
                                    @endif
                                </div>
                                <div class="col">
                                    @if(property_exists($model, 'isBulk_import'))
                                        @if ($model->isBulk_import == true)
                                            <a href="{{Route('backend.backend',array($moduleName,'DownloadSampleCsvfile'))}}">
                                                <button class="btn btn-light theme-button">Download sample CSV
                                                </button>
                                            </a>
                                        @endif
                                    @endif

                                </div>
                            @endrole
                        </div>
                        <div class="table-responsive">
                            <table id="listview-table" class="table table-bordered table-hover table-striped">
                                <thead>
                                <form>
                                    {{ Form::open(array('method'=>'post')) }}
                                    <tr>
                                        <th>
                                            @if($model->isBulkUprow == true)
                                                <a href="javascript:void(0);" class="recordMassApprove edit-icon" style="display:none;" data-url="{{Route('backend.backend',array($moduleName,'MassApprove'))}}" data-module="{{$moduleName}}" data-activeField="is_active">
                                                    <i class="fas fa-check-double" style="font-size: 25px;"></i>
                                                </a>
                                            @endif
                                            @if($model->isBulkDelete == true)
                                                <a href="javascript:void(0);" class="recordMassDelete delete-icon" style="display:none;" data-url="{{Route('backend.backend',array($moduleName,'MassDelete'))}}" data-module="{{$moduleName}}">
                                                    <i class="fas fa-trash-alt" style="font-size: 25px;"></i>
                                                </a>
                                            @endif
                                            @if(isset($_REQUEST['page']))
                                                <input type="hidden" value="{{$_REQUEST['page']}}" name="page">
                                            @endif
                                        </th>
                                        @foreach($model->listViewFields as $blockName => $blockModel)
                                            @php
                                                if(property_exists($model, 'Listfields')){
                                                    $blockFields = $model->Listfields[$blockName]['fields'];
                                                }else{
                                                    $blockFields = $model->fields[$blockName]['fields'];
                                                }

                                            @endphp
                                            @foreach($blockModel['fields'] as $fieldName)
                                                @if($blockFields[$fieldName]['label'] == 'Password')
                                                    @continue
                                                @else
                                                    <th>
                                                        @if(isFieldTypeAllowedListSearch($blockFields[$fieldName]['type']))
                                                            {{getListViewSearchFieldHtml($fieldName, $blockFields[$fieldName], $searchKeys)}}
                                                        @endif
                                                    </th>
                                                @endif
                                            @endforeach
                                        @endforeach
                                        <th>
                                            <button type="submit" class="btn btn-info">Search</button>
                                        </th>
                                    </tr>
                                </form>
                                <tr>
                                    <th><input type="checkbox" class="selectAllRecords"/> </th>
                                    @foreach($model->listViewFields as $blockName => $blockModel)
                                        @php
                                            if(property_exists($model, 'Listfields')){
                                                $blockFields = $model->Listfields[$blockName]['fields'];
                                            }else{
                                                $blockFields = $model->fields[$blockName]['fields'];
                                            }

                                        @endphp
                                        @foreach($blockModel['fields'] as $fieldName)
                                            @if($blockFields[$fieldName]['label'] == 'Password')
                                                @continue
                                            @else
                                                <th>{{$blockFields[$fieldName]['label']}}</th>
                                            @endif
                                        @endforeach
                                    @endforeach
                                    <th>Action</th>

                                </tr>
                                </thead>
                                <tbody>
                                {{-- dd($recordModels) --}}
                                @foreach($recordModels as $recordModel)

                                    <tr>
                                        <td> <input type="checkbox" class="selectRecords" data-id="{{$recordModel->id}}"/></td>
                                        @foreach($model->listViewFields as $blockName => $blockModel)
                                            @php
                                                if(property_exists($model, 'Listfields')){
                                                    $blockFields = $model->Listfields[$blockName]['fields'];
                                                }else{
                                                    $blockFields = $model->fields[$blockName]['fields'];
                                                }
                                            @endphp
                                            @foreach($blockModel['fields'] as $fieldName)
                                                @php
                                                    $fieldType = $blockFields[$fieldName]['type'];
                                                    if($fieldType == 'reference'){
                                                        $functionName = $blockFields[$fieldName]['reference_function'];
                                                        $referenceModule = $blockFields[$fieldName]['reference_model'];
                                                        $referenceField =$blockFields[$fieldName]['reference_entityfield'];
                                                        $value = '';
                                                        if(!is_null($recordModel->$functionName)){
                                                            $entityFields = explode(',',$referenceField);
                                                            foreach($entityFields as $key => $enityField){
                                                                if($key != 0){
                                                                 $value .= ' ';
                                                                }
                                                                $value.= $recordModel->$functionName->$enityField;
                                                            }
                                                            $value = '<a href="'.Route('backend.backend',array($referenceModule,'Show',$recordModel->$fieldName)).'">'.$value.'</a>';
                                                        }
                                                    }
                                                @endphp
                                                <td>
                                                    @if($fieldType === 'customfile' || $fieldType === 'file')
                                                        @if($recordModel->$fieldName != '')
                                                            <img id="pre_image" src="{!! url((isset($recordModel->$fieldName))?$recordModel->$fieldName:'') !!}" style="max-width:75px;height:auto;">
                                                        @endif
                                                    @elseif($fieldType == 'reference')
                                                        {!! $value !!}
                                                    @elseif($fieldType == 'password')
                                                        @continue
                                                    @elseif($fieldType == 'select')
                                                        @if(isset($blockFields[$fieldName]['options'][$recordModel->$fieldName]))
                                                            {!! $blockFields[$fieldName]['options'][$recordModel->$fieldName] !!}
                                                        @else
                                                            {!! $recordModel->$fieldName !!}
                                                        @endif
                                                    @else
                                                        {!! $recordModel->$fieldName !!}
                                                    @endif
                                                </td>
                                            @endforeach
                                        @endforeach

                                        <td>

                                            @permission('view.'.strtolower($moduleName))
                                            <a href="{{Route('backend.backend',array($moduleName,'Show',$recordModel->id))}}" class="show-icon" style="margin-right: 5px;">
                                                <i class="ri-eye-line"></i>
                                            </a>
                                            @endpermission
                                            @permission('edit.'.strtolower($moduleName))
                                            <a style="margin-right: 5px;" href="{{Route('backend.backend',array($moduleName,'Edit',$recordModel->id))}}" class="edit-icon">
                                                <i class="ri-edit-line"></i>
                                            </a>
                                            @endpermission
                                            @permission('delete.'.strtolower($moduleName))
                                            <a href="javascript:void(0)" class="recordDelete delete-icon" data-url="{{Route('backend.backend',array($moduleName,'Delete',$recordModel->id))}}" data-id="{{$recordModel->id}}" data-module="{{$moduleName}}">
                                                <i class="ri-delete-bin-6-line"></i>
                                            </a>
                                            @endpermission

                                            @if(in_array($moduleName, ['Depositqueue']))
                                                <a style="margin-right: 5px;" href="{{Route('backend.backend', ['Deposit', 'Edit', $recordModel->id])}}" class="edit-icon">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                            @endif

                                            @if(in_array($moduleName, ['Withdrawqueue']))
                                            <a style="margin-right: 5px;" href="{{Route('backend.backend', ['Withdraw', 'Edit', $recordModel->id])}}" class="edit-icon">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-12 news-box">
                        {{$recordModels->onEachSide(1)->links()}}
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel"></h4>
                    <button type="button" class="close DeleteDismiss" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'Delete',0],'files'=>true)) }}

                <div class="modal-body">
                    Are you sure you want to delete this {{$moduleName}}?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default DeleteDismiss" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger deleteRecord">ok</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModalBulkDelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel"></h4>
                    <button type="button" class="close DeleteDismiss" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'MassDelete'],'files'=>true)) }}

                <div class="modal-body">
                    <input type="hidden" name="massDelete" class="massDelete">
                    Are you sure you want to delete this {{$moduleName}}?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default DeleteDismiss" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger deleteRecord">ok </button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModalBulkapprove" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel"></h4>
                    <button type="button" class="close DeleteDismiss" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'MassApprove'],'files'=>true)) }}

                <div class="modal-body">
                    <input type="hidden" name="mass_approve" class="massApprove">
                    <input type="hidden" name="updated_field" class="updatedField">
                    Are you sure you want to Active this {{$moduleName}}?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default DeleteDismiss" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger deleteRecord">ok</button>
                </div>
                </form>
            </div>
        </div>
    </div>
@stop
@section('include-js')
    @parent

@stop
