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
                                        <img src="{{ $recordModel->avatar ? asset($recordModel->avatar) : asset('backend/assets/images/users/avatar-1.jpg') }}"
                                            alt="profile-img"
                                            class="avatar-md rounded-circle profile-img">
                                    </div>

                                </div>
                            </div>
                            <div _ngcontent-tmm-c5="" class="user__details ml-2 text-end">
                                <h5 _ngcontent-tmm-c5=""><strong _ngcontent-tmm-c5="">{{$recordModel->first_name}} {{$recordModel->last_name}}</strong></h5>
                                <p _ngcontent-tmm-c5="" class="mb-0 mt-1">
                                    <i _ngcontent-tmm-c5="" class="icofont-phone"></i> {{$recordModel->mobile_no}}</p>
                            </div>
                        </div>

                        <ul _ngcontent-iba-c10="" class="list-group list-group-flush card-body pt-2">
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">First Name : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->first_name}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Last Name : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->last_name}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Other Mobile Number : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->mobile_no2}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">DOB : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->date_of_birth}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Gender : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->gender}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Address : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->address}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Country of Residence : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->country_name}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Postal Code : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->postal_code}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Employement Status : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->employment_status}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Company Name  : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->company_name}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Industry  : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->industry}}</span>
                            </li>
                            <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                <span _ngcontent-iba-c10="">Position  : </span>
                                <span _ngcontent-iba-c10="" class="text-right">{{$recordModel->position}}</span>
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
                                        <input type="email" class="form-control" value="{{$recordModel->email}}" placeholder="Email Address" aria-label="Email Address" aria-describedby="button-addon2">
                                        <button class="btn save-button" type="submit" id="button-addon2">Change</button>
                                    </div>
                                    <div _ngcontent-tas-c11="" class="mt-2">
                                        @if($recordModel->email_activated == 1)
                                            <span _ngcontent-tas-c11="" class="text-success ng-star-inserted">
                                                <small _ngcontent-tas-c11="" class="">Your email has been verified</small>
                                            </span>
                                        @else
                                            <span _ngcontent-tas-c11="" class="text-danger ng-star-inserted">
                                                <small _ngcontent-tas-c11="" class="">Your email not verified</small>
                                            </span>
                                        @endif

                                    </div>
                                </div>
                            </form>


                            <form>
                                <div class="mb-3">
                                    <label>Mobile Number</label>
                                    <div class="input-group mb-3">
                                        <input type="tel" class="form-control" value="{{$recordModel->mobile_no}}" placeholder="mobile number" aria-label="Mobile Number" aria-describedby="button-addon2">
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
                            {{ Form::open(array('method'=>'post','route' => ['client.client', $moduleName,'password_reset',$id],'files'=>true)) }}
                            <div class="mb-3">
                                    <label for="pass1">Old Password</label>
                                    <input type="password" id="pass1" class="form-control" value="{{old('old_password')}}" name="old_password" required placeholder="Old Password" />
                                    @error('old_password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="newPassword">New Password</label>
                                    <input type="password" class="form-control" value="{{old('new_password')}}" name="new_password" id="newPassword" required placeholder="New Password" />
                                    <div class="invalid-feedback">
                                        Password must be at least 8 characters, contain one uppercase letter, one lowercase letter, and one number.
                                    </div>
                                    @error('new_password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="confirmPassword">Re-Type New Password</label>
                                    <input type="password" class="form-control" value="{{old('new_password_confirmation')}}" name="new_password_confirmation" id="confirmPassword" required placeholder="Re-Type New Password" />
                                    <div class="invalid-feedback">
                                        Passwords do not match.
                                    </div>
                                    @error('new_password_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="alert alert-warning alert-with-border text-left p-2">
                                        <small class="form-text">
                                            <strong>Note: </strong>The password must consist of at least 8 characters, have one uppercase letter and one lowercase letter, and one number.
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

        <div class="row">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Proof of Identification</h4>
                        <p class="card-title-desc">Please upload an image or PDF. Accepted file types: .jpg, .jpeg, .png, .pdf.</p>

                        <!-- File input -->
                        <input type="file" class="proof-identification select-file" name="identity_proof" hidden>

                        <!-- File preview area -->
                        <div class="file-preview img-area" data-type="file" id="identification-preview">
                            <!-- Initial Preview: Show if file exists -->
                            @if(!empty($recordModel->identity_proof)) <!-- Adjust according to your model's field name -->
                            @if(pathinfo($recordModel->identity_proof, PATHINFO_EXTENSION) === 'pdf')
                                <embed src="{{ asset($recordModel->identity_proof) }}" type="application/pdf" width="100%" height="200px" />
                            @else
                                <img src="{{ asset($recordModel->identity_proof) }}" alt="Proof of Identification" width="100%" height="200px">
                            @endif
                            @else
                                <!-- Default Icon -->
                                <i class="bx bxs-cloud-upload icon"></i>
                            @endif
                        </div>

                        <!-- Upload button -->
{{--                        <button class="select-image btn save-button waves-effect waves-light" onclick="$('.proof-identification').click(); return false;">--}}
{{--                            <i class="ri-upload-line align-middle me-2"></i> Upload File--}}
{{--                        </button>--}}
                    </div>
                </div>
            </div>

            <!-- Similar structure for Proof of Residence -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Proof of Residence</h4>
                        <p class="card-title-desc">Please upload an image or PDF. Accepted file types: .jpg, .jpeg, .png, .pdf.</p>

                        <!-- File input -->
                        <input type="file" class="proof-residence select-file" name="address_proof" hidden>

                        <!-- File preview area -->
                        <div class="file-preview pdf-area" data-type="file" id="residence-preview">
                            @if(!empty($recordModel->address_proof)) <!-- Adjust according to your model's field name -->
                            @if(pathinfo($recordModel->address_proof, PATHINFO_EXTENSION) === 'pdf')
                                <embed src="{{ asset($recordModel->address_proof) }}" type="application/pdf" width="100%" height="200px" />
                            @else
                                <img src="{{ asset($recordModel->address_proof) }}" alt="Proof of Residence" width="100%" height="200px">
                            @endif
                            @else
                                <!-- Default Icon -->
                                <i class="bx bxs-cloud-upload icon"></i>
                            @endif
                        </div>

                        <!-- Upload button -->
{{--                        <button class="select-image btn save-button waves-effect waves-light" onclick="$('.proof-residence').click(); return false;">--}}
{{--                            <i class="ri-upload-line align-middle me-2"></i> Upload File--}}
{{--                        </button>--}}
                    </div>
                </div>
            </div>
        </div>
    </div>


@stop

@section('include-js')
    @parent


@stop
