@extends('backend.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ config('app.title') }}
@stop

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Request Live Account</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Upcube</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="row">
                                <!-- Profile Information -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-body">

                                            <div _ngcontent-tmm-c5="" class="user__profile_upload d-flex align-items-center justify-content-between card-body pt-0">
                                                <div _ngcontent-tmm-c5="" class="d-flex align-items-center justify-content-end">
                                                    <div class="user-profile text-center">
                                                        <div class="">
                                                            <img src="{!! asset('backend/assets/images/users/avatar-1.jpg') !!}" alt="" class="avatar-md rounded-circle profile-img">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <h6 class="mb-sm-0">Customer Information </h6>
                                            <div class="d-flex">
                                                <ul _ngcontent-iba-c10="" class="list-group list-group-flush card-body pt-2">
                                                    <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                        <span _ngcontent-iba-c10="">Name : </span>
                                                        <span _ngcontent-iba-c10="" class="text-right">Nagarjuna</span>
                                                    </li>
                                                    <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                        <span _ngcontent-iba-c10="">Mobile : </span>
                                                        <span _ngcontent-iba-c10="" class="text-right">+94 12345678</span>
                                                    </li>
                                                    <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                        <span _ngcontent-iba-c10="">Email : </span>
                                                        <span _ngcontent-iba-c10="" class="text-right">customer@gmail.com</span>
                                                    </li>
                                                    <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                        <span _ngcontent-iba-c10="">Address : </span>
                                                        <span _ngcontent-iba-c10="" class="text-right">01, abcd, abc</span>
                                                    </li>
                                                    <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                        <span _ngcontent-iba-c10="">Country : </span>
                                                        <span _ngcontent-iba-c10="" class="text-right">Sri Lanka</span>
                                                    </li>
                                                    <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                        <span _ngcontent-iba-c10="">Postal Code : </span>
                                                        <span _ngcontent-iba-c10="" class="text-right">12345</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div><!-- end cardbody -->
                                    </div>
                                </div> <!-- end col -->
                            

                                <div class="col-lg-5" >
                                    <div class="row">
                                        <!-- Note -->
                                            <div class="card bg-dark text-light">
                                                <div class="card-body">
                                                    <h5 class="mb-4 text-light"><i class="mdi mdi-alert-circle-outline me-3"></i>Notes: </h5>
                                
                                                    <div _ngcontent-dix-c5="">
                                                        <small _ngcontent-dix-c5="">* Once  KYC approved, We will share the login details through registered Email and Mobile number</small>
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                    </div> <!-- end row -->
  
                                </div><!-- end col -->

                                <div class="modal-footer btton">
                                    <button type="submit" class="btn btn-info waves-effect waves-light">Submit</button>
                                    <button type="cancel" class="btn btn-danger waves-effect waves-light">Cancel</button>
                                </div>

                            </div><!-- end row -->
              
                        </div>
                    </div>  
                    
                </div>

            </div><!-- end row -->              

    </div>
@stop
