@extends('backend.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }}
@stop

@section('content')

    <div class="container-fluid" id="HomepageContainer">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Dashboard</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">{{ trim(env('COMPANY_NAME', 'Default Company'), '"') }}</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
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
                                    <p class="text-truncate font-size-14 mb-2"> Clients </p>
                                    <h4 class="mb-2">@if($data['total_clients']) {{number_format($data['total_clients'],1)}} @else @endif</h4>
                                    <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-up-line me-1 align-middle"></i>@if($data['active_percentage']) {{number_format($data['active_percentage'],1)}} @else @endif %</span>Active Clients</p>
                                </div>
                                <div class="avatar-sm">
                                        <span class="avatar-title bg-light text-primary rounded-3">
                                            <i class="ri-user-search-fill"></i>
                                        </span>
                                </div>
                            </div>
                        </div><!-- end cardbody -->
                    </div><!-- end card -->
                </div><!-- end col Client -->
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-truncate font-size-14 mb-2">Live Account</p>
                                    <h4 class="mb-2">{{$data['total_accounts']}}</h4>
                                    <p class="text-muted mb-0"><span class="text-danger fw-bold font-size-12 me-2"><i class="ri-arrow-right-down-line me-1 align-middle"></i>@if($data['account_queuePercentage']){{number_format($data['account_queuePercentage'],0)}} @else 0 @endif %</span>Account Queue</p>
                                </div>
                                <div class="avatar-sm">
                                        <span class="avatar-title bg-light text-black-50 rounded-3">
                                            <i class="ri-book-3-fill"></i>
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
                                    <h4 class="mb-2">{{$data['total_deposits']}}</h4>
                                    <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-up-line me-1 align-middle"></i>@if($data['deposit_queuePercentage']){{number_format($data['deposit_queuePercentage'],0)}} @else @endif%</span>Queue Deposits<br/>
                                    </p>
                                </div>
                                <div class="avatar-sm">
                                        <span class="avatar-title bg-light text-dark rounded-3">
                                            <i class=" ri-exchange-dollar-line"></i>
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

                                    <h4 class="mb-2">{{$data['total_withdraw']}}</h4>
                                    <p class="text-muted mb-0"><span class="text-success fw-bold font-size-12 me-2"><i class="ri-arrow-right-up-line me-1 align-middle"></i>@if($data['withdraw_queuePercentage']) {{number_format($data['withdraw_queuePercentage'],0)}} @else 0 @endif%</span>Queue Withdraw
                                    </p>
                                </div>
                                <div class="avatar-sm">
                                        <span class="avatar-title bg-light text-danger rounded-3">
                                            <i class="ri-hand-coin-fill"></i>
                                        </span>
                                </div>
                            </div>
                        </div><!-- end cardbody -->
                    </div><!-- end card -->
                </div><!-- end col -->

            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-xl-6">

                    <div class="card">
                        <div class="card-body pb-0">
                            <h4 class="card-title mb-4">Client</h4>

                            <div class="text-center pt-3">
                                <div class="row">
                                    @foreach($data['ClientAccountStats'] as $key => $item)
                                        <div class="col-sm-4 mb-3 mb-sm-0">
                                            <div class="d-inline-flex">
                                                <h5 class="me-2">{{$item['total_clients']}}</h5>
                                                <div class="text-success font-size-12">
                                                    <i class="mdi mdi-menu-up font-size-14"> </i>{{$item['clients_with_accounts']}}
                                                </div>
                                            </div>
                                            <p class="text-muted text-truncate mb-0">{{$item['month']}}</p>
                                        </div><!-- end col -->
                                    @endforeach

                                </div><!-- end row -->
                            </div>
                        </div>
                        <div class="card-body py-0 px-2">
                            <div id="client_state_chart" class="apex-charts" dir="ltr"></div>
                        </div>
                    </div><!-- end card -->
                </div>
                <!-- end col -->


                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body pb-0">
                            <h4 class="card-title mb-4">Revenue</h4>

                            <div class="text-center pt-3">
                                <div class="row">
                                    @foreach($data['DepositData'] as $key => $item)
                                        <div class="col-sm-4 mb-3 mb-sm-0">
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
                <div class="col-xl-7">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title mb-4">Latest Accounts</h4>

                            <div class="table-responsive">
                                <table class="table table-centered mb-0 align-middle table-hover table-nowrap">
                                    <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Login Id</th>
                                        <th>Reference Number</th>
                                        <th>Join Date</th>
                                        <th>Balance</th>
                                    </tr>
                                    </thead><!-- end thead -->
                                    <tbody>
                                    @foreach($data['latestAccounts'] as $item)
                                        <tr>
                                            <td><h6 class="mb-0">{{$item->client_name}}</h6></td>
                                            <td>{{$item->login_id}}</td>
                                            <td>{{$item->reference_number}}</td>
                                            <td>{{$item->join_date}}</td>
                                            <td>{{$item->balance}}</td>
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

                <div class="col-xl-5">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title mb-4">Live Account</h4>

                            <div class="row text-center">
                                @foreach($data['ClientAccounts'] as $key => $item)
                                    <div class="col-4">
                                        <h5 class="mb-0">{{$item['total_accounts']}}</h5>
                                        <p class="text-muted text-truncate">
                                            {{$item['request_status']}}
                                        </p>
                                    </div>
                                @endforeach
                            </div>

                            <canvas id="liveAccount" height="300"></canvas>

                        </div>
                    </div>
                </div><!-- end col -->
            </div>
            <!-- end row -->

        </div>

@stop
