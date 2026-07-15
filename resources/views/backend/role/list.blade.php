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
                            <a href="{{Route('backend.backend',array($moduleName,'Edit'))}}"  class="btn add-button waves-effect waves-light" ><i class="ri-add-box-fill me-2"></i>Add  {{$moduleName}}</a>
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
                        <table id="listview-table" class="table table-bordered table-hover">
                            <thead>
                            <tr>
                                <th><input type="checkbox"/> </th>
                               <th>Name</th>
                                <th>Slug</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($roles as $role)
                                <tr>
                                    <td> <input type="checkbox"/></td>
                                    <td>{{$role->name}}</td>
                                    <td>{{$role->slug}}</td>
                                    <td>{!! $role->description !!}
                                        @if($role->slug == 'admin')
                                            (@lang("System role can't be edited"))
                                        @endif
                                    </td>
                                    <td>

                                        <a href="{{Route('backend.backend',array($moduleName,'Show',$role->id))}}"  class="show-icon" style="margin-right: 5px;">
                                            <i class="ri-eye-line"></i>
                                        </a>


                                        <a style="margin-right: 5px;" href="{{Route('backend.backend',array($moduleName,'Edit',$role->id))}}" class="edit-icon">
                                            <i class="ri-edit-line"></i>
                                        </a>
                                        @if($role->slug != 'admin')
                                            <a href="javascript:void(0)" class="recordDelete delete-icon" data-url="{{Route('backend.backend',array($moduleName,'Delete',$role->id))}}" data-id="{{$role->id}}" data-module="{{$moduleName}}">
                                                <i class="ri-delete-bin-6-line"></i>
                                            </a>
                                        @endif


                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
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
    <script>
        $(document).on('click','.recordDelete', function(){
            var url = $(this).data('url');
            $('#myModal').find('form').attr('action',url);
            $('#myModal').modal('show');
        });
    </script>

@stop
