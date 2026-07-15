@extends('client.layouts.layout')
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

        {{ Form::open(array('method'=>'post','route' => ['client.client', $moduleName,'Save',$id],'files'=>true)) }}

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="container">



                            <div class="row">

                                <!-- start page title -->
                                <h5 class="card-header">Request Account</h5>
                                <!-- end page title -->

                                @if ($message = Session::get('success'))
                                    <div class="container alert alert-success alert-block mt-2">
                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="container alert alert-danger mt-2">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif


                                <div class="col-md-4">
                                    <!-- Profile Image -->

                                    <div class="card-body">
                                        <div _ngcontent-tmm-c5="" class="user__profile_upload d-flex align-items-center justify-content-center card-body pt-2" style="padding: revert-layer;">
                                            <div _ngcontent-tmm-c5="" class="d-flex align-items-center justify-content-end">
                                                <div class="user-profile text-center">
                                                    <div class="">
                                                        <img src="{!! asset('backend/assets/images/users/avatar-1.jpg') !!}" alt="" class="avatar-md rounded-circle profile-img pimage">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- end cardbody -->


                                    <!-- Note -->
                                    <div class="card bg-dark text-light">
                                        <div class="card-body">
                                            <h6 class="mb-3 text-light"><i class="mdi mdi-alert-circle-outline me-3"></i>Notes: </h6>

                                                <div _ngcontent-dix-c5="">
                                                    <small _ngcontent-dix-c5="">* Once KYC approved, We will share the login detail through registered Email and Mobile Number. <p class="card-text">-Admin</p></small>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Profile Information -->
                                    <div class="col-lg-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <div>
                                                    <ul class="list-group list-group-flush">
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Name : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">Nagarjuna</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Mobile : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">+9191145673221</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Mail Id : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">Nagarjuna@gmail.com</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Address : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">abc 34/4 aabbcc, 221-c</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Country : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">INDIA</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Postal Code : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">3452</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>


                                    <div class="card-footer">
                                        <div class="text-end">
                                            <button type="submit" class="btn save-button">Request</button>
                                            <!-- <a href="javascript:void(0);" onclick="history.back()" class="btn btn-danger flex">Cancel</a> -->
                                        </div>
                                    </div>

                                </div> <!-- end col -->

                            </div><!-- end row -->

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
