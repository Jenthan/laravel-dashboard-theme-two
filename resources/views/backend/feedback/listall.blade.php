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
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">


                    <div class="card-header" style="display: flex;">
                        <div class="col-md-6 " ><h3 class="card-title">
                                @if(property_exists($model, 'moduleLabel'))
                                    {{$model->moduleLabel}}
                                @else
                                    {{$moduleName}}
                                @endif
                                    List</h3></div>
                         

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
                        <table id="listview-table" class="table table-bordered table-hover">
                            <thead>
                            <form>
                                {{ Form::open(array('method'=>'post')) }}
                                @csrf
                                <tr>
                                    <th>
                                      <!--  <a href="javascript:void(0);" class="recordMassDelete" style="display:none;" data-url="{{Route('backend.backend',array($moduleName,'MassDelete'))}}" data-module="{{$moduleName}}">
                                           <i class="fa fa-trash required" aria-hidden="true"></i>
                                        </a>  -->
                                         <a href="javascript:void(0);" class="recordMassDelete" style="display:none;" data-url="{{Route('backend.backend',array($moduleName,'MassDelete'))}}" data-module="{{$moduleName}}">
                                         <i class="fa-solid fa-list-check" style="font-size: 25px;"></i>
                                        </a>
                                        @if(isset($_REQUEST['page']))
                                            <input type="hidden" value="{{$_REQUEST['page']}}" name="page">
                                        @endif
                                    </th>
                                    @foreach($model->listViewFields as $blockName => $blockModel)
                                        @php
                                            $blockFields = $model->fields[$blockName]['fields'];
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
                                        $blockFields = $model->fields[$blockName]['fields'];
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
                                <td> <input type="checkbox"/></td>
                                    @foreach($model->listViewFields as $blockName => $blockModel)
                                        @php
                                            $blockFields = $model->fields[$blockName]['fields'];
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
                                        <a href="{{Route('backend.backend',array($moduleName,'Showall',$recordModel->id))}}" style="margin-right: 5px;"><i class="fa fa-eye"></i> </a>
                                        @endpermission
                                        
                                        @permission('delete.'.strtolower($moduleName))
                                        <a href="javascript:void(0)" class="recordDelete" data-url="{{Route('backend.backend',array($moduleName,'Deleteall',$recordModel->id))}}" data-id="{{$recordModel->id}}" data-module="{{$moduleName}}"><i class="fa fa-trash required"></i> </a>
                                        @endpermission
                                    </td>  
                                </tr>
                        @endforeach
                            </tbody>
                        </table>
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
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'Delete',0],'files'=>true)) }}

                <div class="modal-body">
                    Are you sure you want to delete this {{$moduleName}}?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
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
