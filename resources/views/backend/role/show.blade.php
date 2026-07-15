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

                            Role List
                        </h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{Route('backend.backend',array($moduleName,'List'))}}">{{ $moduleName }}</a></li>
                                <li class="breadcrumb-item active">{{$view}}</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-md-12 p-1">
                <div class="card card-primary">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif

                    <div class="card-header" style="direction: rtl;">
                        <div class="col-md-6 col-xs-12 text-right">
                            <a href="{{Route('backend.backend',array($moduleName,'List'))}}" style="margin-right: 5px;"><button class="btn btn-light">List All</button></a>
                            <a href="{{Route('backend.backend',array($moduleName,'Edit',$recordModel->id))}}"><button class="btn btn-light">Edit</button></a>
                        </div>
                    </div>

                    <!-- /.card-header -->
                        <div class="card-body table-responsive p-0">
                                <table class="table table-hover">
                                    <tbody>
                                    <tr>
                                        <th><label class="required">*</label> @lang('Name')</th>
                                        <th><label class="required">*</label> @lang('Slug')</th>
                                        <th><label class="required">*</label> @lang('Description')</th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input class="form-control" disabled="disabled" required="required" name="name" value="{{$recordModel->name}}" type="text" maxlength="50" placeholder="Name">
                                            <span class="help-block m-b-none required">{!! ($errors->has("name") ? $errors->first("name") : '') !!}</span>
                                        </td>
                                        <td>
                                            <input class="form-control" disabled="disabled"  name="slug" type="text" maxlength="50" value="{{$recordModel->slug}}" placeholder="Slug">
                                            <span class="help-block m-b-none required">{!! ($errors->has("slug") ? $errors->first("slug") : '') !!}</span>
                                        </td>
                                        <td>
                                            <input class="form-control" disabled="disabled" name="description" type="text" maxlength="255" value="{{$recordModel->description}}" placeholder="Description">
                                            <span class="help-block m-b-none required">{!! ($errors->has("description") ? $errors->first("description") : '') !!}</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                        </div>


                        <div class="card-body table-responsive">
                        <table class="table table-hover">
                            <tbody>
                            <tr>
                                <th style="text-align: center;">@lang('Module Name')</th>
                                <th style="text-align: center;">@lang('Module')</th>
                                <th style="text-align: center;">@lang('Create')</th>
                                <th style="text-align: center;">@lang('Edit')</th>
                                <th style="text-align: center;">@lang('View')</th>
                                <th style="text-align: center;">@lang('Delete')</th>
                                <th style="text-align: center;">@lang('MassDelete')</th>
                                <th style="text-align: center;">@lang('MassApprove')</th>
                            </tr>
                            @foreach($recordModel->modules as $module)
                                <tr>
                                <td>{{$module}}</td>
                                    @foreach($recordModel->rolePermissions as $permission)
                                        <td style="text-align: center;">
                                            <input class="form-check-input" name="{{$permission}}.{{$module}}" disabled="disabled" @if(isset($permissions[strtolower($permission).'.'.strtolower($module)])) checked="checked" @endif type="checkbox" maxlength="50" value="1" placeholder="Slug">
                                        </td>
                                    @endforeach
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
@stop
