@extends('backend.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }}
@stop

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Deposit Details</h4>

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
                                        <h4 class="mb-sm-0">Withdrawal Request </h4>
                                    </div>
                                </div>
                            </div>
                            <!-- end page title -->

                            <div class="row">
                                <!-- Deposit Details -->
                                <div class="col-lg-6 col-sm-12 col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label for="loginid" class="form-label">Login Id</label>
                                                    <input type="text" class="form-control" id="loginid" name="login_id"
                                                            placeholder="Login Id" value="" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                        <label for="withdrawamount" class="form-label">Amount to Withdrawal</label>
                                                        <input type="text" class="form-control" id="withdrawamount" name="withdraw_amount"
                                                            placeholder="Amount" value="" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 ">
                                                    <div class="mb-3">
                                                        <label for="beneficiaryname" class="form-label">Beneficiary Name</label>
                                                        <input type="text" class="form-control" id="beneficiaryname" name="beneficiary_name"
                                                            placeholder="Beneficiary Name" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="accountnumber" class="form-label">Account Number</label>
                                                        <input type="text" class="form-control" id="accountnumber" name="account_number"
                                                            placeholder="Account Number" required>
                                                        <div class="invalid-feedback">
                                                            Please provide a valid Account Number.
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 ">
                                                    <div class="mb-3">
                                                        <label for="ifsccode" class="form-label">IFSC Code</label>
                                                        <input type="text" class="form-control" id="ifsccode" name="ifsc_code"
                                                            placeholder=" IFSC Code" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="bankname" class="form-label">Bank Name </label>
                                                        <input type="text" class="form-control" id="bankname" name="bank_name"
                                                            placeholder="Bank Name" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div>
                                                <button type="button" class="btn btn-info waves-effect waves-light">Send Request</button>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                                <div class="col-lg-6 col-sm-12 col-md-6">
                                    <div>
                                        <div class="card bg-dark text-light">
                                            <div class="card-body">
                                                <h5 class="mb-4 text-light"><i class="mdi mdi-alert-circle-outline me-3"></i>Notes: </h5>
                
                                                <div _ngcontent-dix-c5="">
                                                    <small _ngcontent-dix-c5="">* Please Fill Your bank Details in respective fields Like, Bank, Beneficiary Name, A/C No, etc., </small>
                                                </div>
                                                <div _ngcontent-dix-c5=""><small _ngcontent-dix-c5="">* The Withdrawal may take 24 hours to reflect on the trading account.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->
                                </div>

                            </div> <!-- end row -->
                                            
                        </div>
                    </div>  
                    
                </div>

            </div><!-- end row -->


            
            
        </div>

    </div>
@stop
