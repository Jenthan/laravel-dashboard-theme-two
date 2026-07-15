@extends('client.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }}
@stop

@section('content')
    <div class="">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Seller Dashboard</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">{{ config('app.company_name', 'Default Company') }}</a></li>
                                <li class="breadcrumb-item active">Seller Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-truncate font-size-14 mb-2">Accounts</p>
                                    <h4 class="mb-2">{{$data['total_accounts']}}</h4>
                                    <p class="text-muted mb-0"><span class="text-danger fw-bold font-size-12 me-2"><i class="ri-arrow-right-down-line me-1 align-middle"></i>{{number_format($data['account_queuePercentage'],1)}} %</span>Active Accounts</p>
                                </div>
                                <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-success rounded-3">
                                                    <i class="mdi mdi-currency-usd font-size-24"></i>
                                                </span>
                                </div>
                            </div>
                        </div><!-- end cardbody -->
                    </div><!-- end card -->
                </div><!-- end col Accounts -->
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-truncate font-size-14 mb-2"> Deposit </p>
                                    <h4 class="mb-2">@if($data['total_deposits']) {{$data['total_deposits']}} @else 0 @endif</h4>
                                    <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-up-line me-1 align-middle"></i>{{number_format($data['deposit_queuePercentage'],1)}} %</span>Queue Deposits<br/>
                                    </p>
                                </div>
                                <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-primary rounded-3">
                                                    <i class="ri-user-3-line font-size-24"></i>
                                                </span>
                                </div>
                            </div>
                        </div><!-- end cardbody -->
                    </div><!-- end card -->
                </div><!-- end col -->
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-truncate font-size-14 mb-2"> Withdraw </p>
                                    <h4 class="mb-2">@if($data['total_withdraw']) {{$data['total_withdraw']}} @else 0 @endif</h4>
                                    <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-up-line me-1 align-middle"></i>{{number_format($data['withdraw_queuePercentage'],1)}} %</span>Queue Withdraw
                                    </p>
                                </div>
                                <div class="avatar-sm">
                                                <span class="avatar-title bg-light text-primary rounded-3">
                                                    <i class="ri-user-3-line font-size-24"></i>
                                                </span>
                                </div>
                            </div>
                        </div><!-- end cardbody -->
                    </div><!-- end card -->
                </div><!-- end col -->
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-xl-12">

                    <div class="card">
                        <div class="card-body pb-0">
                            <h4 class="card-title mb-4">Revenue</h4>

                            <div class="text-center pt-3">
                                <div class="row">
                                    @foreach($data['DepositData'] as $key => $item)
                                        <div class="col-sm-3 mb-3 mb-sm-0">
                                            <div class="d-inline-flex">
                                                <h5 class="me-2">{{$item['total_amount_k']}}</h5>
                                                <div class="text-success font-size-12">
                                                    <i class="mdi mdi-menu-up font-size-14"> </i>{{$item['total_withdraw_k']}}
                                                </div>
                                            </div>
                                            <p class="text-muted text-truncate mb-0">{{$item['month_year']}}</p>
                                        </div><!-- end col -->
                                    @endforeach
                                </div><!-- end row -->
                            </div>
                        </div>
                        <div class="card-body py-0 px-2">
                            <div id="revenue" class="apex-charts" dir="ltr"></div>
                        </div>
                    </div><!-- end card -->
                </div>
                <!-- end col -->

            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title mb-4">Latest Deposit History</h4>

                            <div class="table-responsive">
                                <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                    <thead class="table-light">
                                    <tr>
                                        <th>Login Id</th>
                                        <th>Reference Number</th>
                                        <th>Request Date</th>
                                        <th>Request By</th>
                                        <th>Request Status</th>
                                        <th >Amount</th>
                                    </tr>
                                    </thead><!-- end thead -->
                                    <tbody>
                                    @foreach($data['latestDeposit'] as $deposit)
                                        <tr>
                                            <td><h6 class="mb-0">{{$deposit->login_id}}</h6></td>
                                            <td>{{$deposit->reference_number}}</td>
                                            <td>{{$deposit->request_date}}</td>
                                            <td>{{$deposit->requested_by}}</td>
                                            <td>{{$deposit->request_status}}</td>
                                            <td>{{$deposit->amount}}  {{$deposit->currency}}</td>
                                        </tr>
                                    @endforeach

                                    <!-- end -->
                                    </tbody><!-- end tbody -->
                                </table> <!-- end table -->
                            </div>
                        </div><!-- end card -->
                    </div><!-- end card -->
                </div>
                <!-- end col -->
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title mb-4">Latest Withdraw History</h4>

                            <div class="table-responsive">
                                <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                    <thead class="table-light">
                                    <tr>
                                        <th>Login Id</th>
                                        <th>Reference Number</th>
                                        <th>Beneficiary Name</th>
                                        <th>Request Date</th>
                                        <th>Request By</th>
                                        <th>Request Status</th>
                                        <th >Amount</th>
                                    </tr>
                                    </thead><!-- end thead -->
                                    <tbody>
                                    @foreach($data['latestWithdraw'] as $withdraw)
                                        <tr>
                                            <td><h6 class="mb-0">{{$withdraw->login_id}}</h6></td>
                                            <td>{{$withdraw->reference_number}}</td>
                                            <td>{{$withdraw->beneficiary_name}}</td>
                                            <td>{{$withdraw->request_date}}</td>
                                            <td>{{$withdraw->requested_by}}</td>
                                            <td>{{$withdraw->request_status}}</td>
                                            <td>{{$withdraw->amount}}  {{$withdraw->currency}}</td>
                                        </tr>
                                    @endforeach

                                    <!-- end -->
                                    </tbody><!-- end tbody -->
                                </table> <!-- end table -->
                            </div>
                        </div><!-- end card -->
                    </div><!-- end card -->
                </div>
            </div>
            <!-- end row -->
        </div>

    </div>
@stop
