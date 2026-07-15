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
                        <h4 class="mb-sm-0">Create Live Account Request</h4>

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
                                       
                            <!-- start page title -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                        <h4 class="mb-sm-0">Profile Information </h4>
                                    </div>
                                </div>
                            </div>
                            <!-- end page title -->

                            <div class="row">
                                <!-- Deposit Details -->
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">

                                            <div class="row">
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

                                                    <ul _ngcontent-iba-c10="" class="list-group list-group-flush card-body pt-2">
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">First Name : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">Nagarjuna</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Last Name : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">Kabilan</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Address : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">01, abcd, abc</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Country of Residence : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">Sri Lanka</span>
                                                        </li>
                                                        <li _ngcontent-iba-c10="" class="list-group-item d-flex justify-content-between">
                                                            <span _ngcontent-iba-c10="">Postal Code : </span>
                                                            <span _ngcontent-iba-c10="" class="text-right">12345</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        
                                        </div>
                                    </div>
                                </div> <!-- end col -->


                                <div class="col-lg-8" >
                                    <div class="row">
                                        <!-- Proof of Identification -->
                                        <div class="col-lg-6 ">
                                            <div class="card">
                                                <div class="card-body"> 
                                                    <h4 class="card-title">Proof of Identification</h4>
                                                        <form>
                                                        <div >
                                                            <div class="">
                                                                <img src="../../backend/assets/images/small/img-2.jpg" class="img-fluid" alt="Identification image">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div> <!-- end col -->

                                        <!-- Proof of Residence -->
                                        <div class="col-lg-6">
                                            <div class="card">
                                                <div class="card-body"> 
                                                    <h4 class="card-title">Proof of Residence</h4>
                                                    <input type="file" class="proof-identification select-file" name="identity_proof" hidden>

                                                    <div class="file-preview img-area" data-type="file" id="identification-preview">
                                                        
                                                        <embed src="" type="application/pdf" type="application/pdf" width="100%" height="185px" />

                                                        <img src="" alt="Proof of Identification" width="100%" height="200px">
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- end col -->
                                    </div> <!-- end row -->


                                    <!-- Account Details -->
                                    <div class="card">
                                        <div class="card-header">
                                        <h3 class="card-title m-0">Account Details  </h3>
                                    </div>
                                    <div class="card-body">
                                        <form>
                                            <div class="mb-3">
                                                <label>Login</label>
                                                <div class="input-group mb-3">
                                                    <input type="email" class="form-control" placeholder="Mt5 Login Ex:25055" aria-label="" aria-describedby="button-addon2" disable>
                                                </div>
                                                <medium _ngcontent-aev-c10="" class="form-text text-muted"> Login range between <strong _ngcontent-aev-c10="" class="text-dark">295001-300000</strong></medium>
                                            </div>    
                                        </form>

                                        <div class="mb-3">
                                                <label>Comment</label>
                                                <div>
                                                    <textarea required class="form-control" placeholder="Write Your Comment" rows="5"></textarea>
                                                </div>
                                        </div>

                                        <div class="button-bttn">
                                            <button type="button" class="btn btn-info waves-effect waves-light">Create Account</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light">Reject Request</button>
                                        </div>
                                            
                                    </div>     
                                </div><!-- end col -->

                            </div><!-- end row -->
              
                        </div>
                    </div>  
                    
                </div>

            </div><!-- end row -->              

    </div>
@stop
