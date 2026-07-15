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

                        Profile Details
                    </h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Login User</a></li>
                            <li class="breadcrumb-item active">{{$view}}</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

            <div class="row">
                <!-- My Profile -->
                <div class="col-lg-6 col-sm-12 col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title m-0">My Profile</h3>
                        </div>
                        <div class="card-body">
                            <div _ngcontent-tmm-c5="" class="user__profile_upload d-flex align-items-center justify-content-between card-body pt-0">
                                <div _ngcontent-tmm-c5="" class="d-flex align-items-center justify-content-end">
                                    <div class="user-profile text-center">
                                        <div class="">
                                            <img src="{{ $loginUser->avatar ? asset($recordModel->avatar) : asset('backend/assets/images/users/avatar-1.jpg') }}"
                                                 alt="profile-img"
                                                 class="avatar-md rounded-circle profile-img">
                                        </div>

                                    </div>
                                </div>
                                    <div _ngcontent-tmm-c5="" class="user__details ml-2 text-end">
                                        <h5 _ngcontent-tmm-c5=""><strong _ngcontent-tmm-c5=""> {{$loginUser->first_name}} </strong></h5>
                                        <p _ngcontent-tmm-c5="" class="mb-0 mt-1">
                                        <i _ngcontent-tmm-c5="" class="icofont-phone"></i> {{$loginUser->mobile_no}} </p>
                                    </div>
                            </div>

                            <ul _ngcontent-iba-c10="" class="list-group list-group-flush card-body pt-2">
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">First Name : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->first_name}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Last Name : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->last_name}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">DOB : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->date_of_birth}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Gender : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->gender}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Address : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->address}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Country of Residence : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->country_name}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Postal Code : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->postal_code}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Employement Status : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->employment_status}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Company Name  : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->company_name}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Industry  : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->industry}}</span>
                                </li>
                                <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                    <span _ngcontent-iba-c10="">Position  : </span>
                                    <span _ngcontent-iba-c10="" class="text-right">{{$loginUser->position}}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> <!-- end col -->

                <div class="col-lg-6 col-sm-12 col-md-6">

                    <!-- Account Details -->
                    <div>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title m-0">Account Details</h3>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="mb-3">
                                        <label>E-Mail</label>
                                        <div class="input-group mb-3">
                                            <input type="email" class="form-control" placeholder="Email Address" value="{{$loginUser->email}}" aria-label="Email Address" aria-describedby="button-addon2">
                                            <button class="btn save-button" type="submit" id="button-addon2">Change</button>
                                        </div>
                                        <div _ngcontent-tas-c11="" class="mt-2">
                                            <span _ngcontent-tas-c11="" class="text-success ng-star-inserted">
                                                 @if($loginUser->email_activated == 1)
                                                    <small _ngcontent-tas-c11="" class="">Your email has been verified</small>
                                                @else
                                                    <small _ngcontent-tas-c11="" class="required">Your email not verified</small>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </form>


                                <form>
                                    <div class="mb-3">
                                        <label>Mobile Number</label>
                                        <div class="input-group mb-3">
                                            <input type="tel" class="form-control" placeholder="mobile number" value="{{$loginUser->mobile_no}}" aria-label="Mobile Number" aria-describedby="button-addon2">
                                            <button class="btn save-button" type="submit" id="button-addon2">Verify</button>
                                        </div>
                                        <div _ngcontent-tas-c11="" class="text-success mt-2">
                                                <span _ngcontent-tas-c11="" class="text-danger ng-star-inserted">
                                                    <small _ngcontent-tas-c11="" class="">Your mobile number has not verified yet </small>
                                                </span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- end col -->

                    <!-- Change Password -->
                    <div>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title m-0">Change Password</h3>
                            </div>
                            <div class="card-body">
                                <form class="custom-validation" action="#">
                                    <div class="mb-3">
                                        <label>Old Password</label>
                                        <input type="oldpassword" id="pass1" class="form-control" required placeholder="Old Password"/>
                                    </div>

                                    <div class="mb-3">
                                        <div class="mb-3">
                                            <label>New Password</label>
                                            <input type="newpassword" id="pass2" class="form-control" required placeholder="New Password"/>
                                        </div>
                                        <div class="mt-2">
                                            <div class="mb-3">
                                                <label>Re-Type New Password</label>
                                                <input type="newpassword" id="pass3" class="form-control" required placeholder="Re-Type New Password"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div _ngcontent-tas-c11="" class="form-group">
                                        <div _ngcontent-tas-c11="" class="alert alert-warning alert-with-border text-left p-2">
                                            <small _ngcontent-tas-c11="" class="form-text ng-star-inserted" id="">
                                                <strong _ngcontent-tas-c11="">Note : </strong>The password must consist of at least 8 characters, have one uppercase letter and one small letter, one number.
                                            </small>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn save-button" style="float: right;">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div> <!-- end col -->

                </div>

            </div> <!-- end row -->
    </div>


@stop

@section('include-js')
    @parent


@stop
