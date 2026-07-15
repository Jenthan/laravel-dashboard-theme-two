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
                    <div class="card-header">
                        <h3 class="card-title">@if($id) Edit @else Create @endif{{$moduleName}}</h3>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-block mt-1">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ $message }}</strong>
                        </div>
                    @endif
                <!-- /.card-header -->
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-xl-12 card">
                <!-- form start -->
                {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'Save',$id],'files'=>true)) }}
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover">
                            <tbody>
                            <tr>
                                <th class=""><label class="required">*</label> @lang('First Name')</th>
                                <td>
                                    <input class="form-control" required="required" name="first_name" value="{{$recordModel->first_name}}" type="text" maxlength="150" placeholder="First Name">
                                    <span class="help-block m-b-none required">{!! ($errors->has("first_name") ? $errors->first("first_name") : '') !!}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class=""><label class="required">*</label> @lang('Last Name')</th>
                                <td>
                                    <input class="form-control" required="required" name="last_name" value="{{$recordModel->last_name}}" type="text" maxlength="150" placeholder="Last Name">
                                    <span class="help-block m-b-none required">{!! ($errors->has("last_name") ? $errors->first("last_name") : '') !!}</span>
                                </td>
                            </tr>
                            <tr>
                                <th style="width:40%;">
                                    <label for="avatar"><label class="required">*</label>Profile Image</label>
                                    <small>(1:1 ratio - min 100x100 px)</small>
                                </th>
                                <td style="width:60%;">


                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input class="" onchange="readURL(this);" accept="image/*" name="avatarimage" type="file" value="" id="avatar"><label class="custom-file-label" for="avatar">Choose file</label></div><div class="input-group-append"> <span class="input-group-text" id="">Upload</span></div></div>
                                    <span class="help-block m-b-none required">{!! ($errors->has('avatarimage') ? $errors->first('avatarimage') : '') !!}</span>
                                    <img id="pre_image" class="" style="@if(!isset($recordModel->avatarimage) || $recordModel->avatarimage == '' || !is_file($recordModel->avatarimage)) display:none; @endif" src="{{ url((isset($recordModel->avatarimage))?$recordModel->avatarimage:'') }}" width="100px" height="auto">
                                </td>
                            </tr>



                            <tr>
                                <th class=""><label class="required">*</label> @lang('Role')</th>
                                <td>
                                    <select name="role" required="required" class="form-control">
                                        @foreach($roles as $role)
                                            <option value="{{$role->id}}" @if(in_array($role->id, $userRoles)) selected="selected" @endif >{{$role->name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="help-block m-b-none required">{!! ($errors->has("role") ? $errors->first("role") : '') !!}</span>
                                </td>
                            </tr>

                            <tr>
                                <th class=""><label class="required">*</label> @lang('Email')</th>
                                <td>
                                    <input name="email" type="email" value="{{$recordModel->email}}" class="form-control" placeholder="Email" required="required"/>
                                    <span class="help-block m-b-none required">{!! ($errors->has("email") ? $errors->first("email") : '') !!}</span>
                                </td>
                            </tr>
                             <tr>
                                <th class=""><label class="required"></label> @lang('Landline Number')</th>
                                <td>
                                    <input name="land_no" type="text" value="{{$recordModel->land_no}}" class="form-control" placeholder="Landline Number"/>
                                    <span class="help-block m-b-none required">{!! ($errors->has("land_no") ? $errors->first("land_no") : '') !!}</span>
                                </td>
                            </tr>
                             <tr>
                                <th class=""><label class="required">*</label> @lang('Mobile Number')</th>

                                <td>
                                    <input name="mobile_no" type="text" value="{{$recordModel->mobile_no}}" class="form-control" placeholder="Mobile Number" required="required"/>
                                    <span class="help-block m-b-none required">{!! ($errors->has("mobile_no") ? $errors->first("mobile_no") : '') !!}</span>
                                </td>
                            </tr>
                             <tr>
                                <th class=""><label class="required">*</label> @lang('Language')</th>
                                <td>
                                    <select name="language" required="required" class="form-control">

                                            <option value="en" @if($recordModel->language == "en") selected="selected" @endif>English</option>
                                            <option value="du" @if($recordModel->language == "du") selected="selected" @endif>dutch</option>
                                            <option value="fr" @if($recordModel->language == "fr") selected="selected" @endif>French</option>

                                    </select>
                                    <span class="help-block m-b-none required">{!! ($errors->has("language") ? $errors->first("language") : '') !!}</span>
                                </td>
                            </tr>

                            <tr>
                                <th class="">@if(!$id) <label class="required">*</label> @endif @lang('Password')</th>
                                <td>
                                    <input name="password" type="password" class="form-control" placeholder="***********" @if(!$id) required="required" @endif/>
                                    <span class="help-block m-b-none required">{!! ($errors->has("password") ? $errors->first("password") : '') !!}</span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- /.card-body -->

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary flex">Save</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@stop
