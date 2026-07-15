@extends('backend.layouts.layout')
@section('include-css')
    @parent
    <link href="http://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
{{--    <link rel="stylesheet" href="{!! asset('backend/assets/plugins/CountryCodewithPhonenumber/css/intlInputPhone.min.css') !!}">--}}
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

        {{ Form::open(array('method'=>'post','route' => ['backend.backend', $moduleName,'Save',$id],'files'=>true)) }}

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            @if ($message = Session::get('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ $message }}</strong>
                                </div>
                            @endif

                            <div class="row mb-3">
                                <label for="example-search-input" class="col-sm-2 col-form-label">Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control {{ $errors->has('first_name') ? ' is-invalid' : '' }}" id="inputfirst_name" placeholder="Enter Your Name here.." required autofocus>
                                    @if ($errors->has('first_name'))
                                        <span class="invalid-feedback">
                                          <strong>{{ $errors->first('first_name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="example-email-input" class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" id="inputEmailAddress" placeholder="jhon@example.com" required autofocus>
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback">
                                          <strong>{{ $errors->first('email') }}</strong>
                                      </span>
                                    @endif
                                </div>
                            </div>

                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="example-password-input" class="col-sm-2 col-form-label">Password</label>
                                <div class="col-sm-10">
                                    <input type="password" name="password" class="form-control {{ $errors->has('password') ? ' password' : '' }}" id="inputChoosePassword" value="{{ old('password') }}" placeholder="Enter Password" required >
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                                <!-- end row -->
                            <div class="row mb-3">
                                <label for="example-tel-input" class="col-sm-2 col-form-label">Country</label>
                                <div class="col-sm-10">
                                    <select class="form-control select-search" name="country_name">
                                        @php
                                            $countries = getCountryList();
                                        @endphp
                                        @if(count($countries) > 0)
                                            @foreach($countries as $key => $unit)
                                                <option
                                                    value="{{ $unit }}"
                                                    {{ old('country_name') == $unit ? 'selected' : '' }}>
                                                    {{ $unit }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @if ($errors->has('country_name'))
                                        <span class="invalid-feedback">
                                        <strong>{{ $errors->first('country_name') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                                <!-- end row -->
                            <div class="row mb-3">
                                <label for="example-tel-input" class="col-sm-2 col-form-label">Telephone</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" name="phoneNumber" placeholder="mobile number" id="example-tel-input">
                                    @if ($errors->has('phoneNumber'))
                                        <span class="invalid-feedback">
                                            <strong>{{ $errors->first('phoneNumber') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                        </div>
                        <!-- end cardbody -->
                        <div class="card-footer">
                            <div class="text-end">
                                <button type="submit" class="btn save-button">Save</button>
                                <a href="javascript:void(0);" onclick="history.back()" class="btn btn-danger flex">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>

        </form>
    </div>


@stop

@section('include-js')
    @parent


@stop
