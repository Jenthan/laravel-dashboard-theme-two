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
                        <h4 class="mb-sm-0">  </h4>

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
                                        <h4 class="mb-sm-0">Live Account Details </h4>
                                    </div>
                                </div>
                            </div>
                            <!-- end page title -->

                            <!-- Live Account Details -->
                            <div class="row mb-3">
                                <label for="login" class="col-sm-2 col-form-label">Login Id: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" placeholder="Login Id" id="login">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="name" class="col-sm-2 col-form-label">Name: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="text" placeholder="Name" id="name">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="balance" class="col-sm-2 col-form-label">Balance: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="number" type="" placeholder="Balance" id="balance">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="equity" class="col-sm-2 col-form-label">Equity: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="" placeholder="Equity" id="equity">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="floating" class="col-sm-2 col-form-label">Floating: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="" placeholder="Floating" id="floating">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="credit" class="col-sm-2 col-form-label">Credit: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="number" type="" placeholder="Credit" id="credit">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="totaldeposit" class="col-sm-2 col-form-label">Total Deposit: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="number" value="" placeholder="Total Deposit" id="totaldeposit">
                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row mb-3">
                                <label for="netprofit" class="col-sm-2 col-form-label">Net Profit: </label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="number" value="" placeholder="Net Profit" id="netprofit">
                                </div>
                            </div>
                            <!-- end row -->             
                        </div>
                    </div>  
                    
                </div>

            </div><!-- end row -->

            
        </div>

    </div>
@stop
