@php
    $deposit_notification = config('notifications.deposit_queue');
    $deposit_notification_count = config('notifications.deposit_queue_count');

     $withdraw_notification = config('notifications.withdraw_queue');
    $withdraw_notification_count = config('notifications.withdraw_queue_count');
    $currency = getcurrency();
@endphp

<!--start header -->
<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="{{route('backend.home')}}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset(env('LOGO_PATH', 'assets/images/logo-icon.png')) }}" alt="logo-sm" height="22">
                                </span>
                    <span class="logo-lg">
                                    <img src="{{ asset(env('LOGO_PATH', 'assets/images/logo-icon.png')) }}" alt="logo-dark" height="20">
                                </span>
                </a>

                <a href="{{route('backend.home')}}" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset(env('LOGO_PATH', 'assets/images/logo-icon.png')) }}" alt="logo-sm-light" height="22">
                                </span>
                    <span class="logo-lg">
                                    <img src="{{ asset(env('LOGO_PATH', 'assets/images/logo-icon.png')) }}" alt="logo-light" height="20">
                                </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                <i class="ri-menu-2-line align-middle"></i>
            </button>

            <!-- App Search-->
{{--            <form class="app-search d-none d-lg-block">--}}
{{--                <div class="position-relative">--}}
{{--                    <input type="text" class="form-control" placeholder="Search...">--}}
{{--                    <span class="ri-search-line"></span>--}}
{{--                </div>--}}
{{--            </form>--}}

<div class="dropdown dropdown-mega d-none d-lg-block ms-2">
                <button type="button" class="btn header-item waves-effect" data-bs-toggle="dropdown" aria-haspopup="false" aria-expanded="false">
                Quick View
                    <i class="mdi mdi-chevron-down"></i>
                </button>
                <div class="dropdown-menu dropdown-megamenu">
                    <div class="row">
                        <div class="col-sm-6">

                            <div class="row">
                                @role('admin')
                                <div class="col-md-4">
                                    <h5 class="font-size-14">User Management</h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="{{route('backend.backend',array('Role','List'))}}">Role</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('User','List'))}}">User</a>
                                        </li>   
                                    </ul>
                                </div>
                                @endrole

                                <div class="col-md-4">
                                    <h5 class="font-size-14">Clients Management</h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="{{route('backend.backend',array('Client','List'))}}">Clients</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Client','List'))}}?document_request=queue">Document Request Queue</a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-4">
                                    <h5 class="font-size-14">Account Management</h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="{{route('backend.backend',array('Accountrequest','List'))}}">Live Account Request</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Accountrequestrejected','List'))}}">Rejected Account Request </a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Account','List'))}}">Accounts </a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('TradeHistory','List'))}}">Trade History</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-md-4">
                                    <h5 class="font-size-14">Deposit Management</h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="{{route('backend.backend',array('Deposit','List'))}}">Deposit</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Depositqueue','List'))}}">Deposit Request Queue</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Depositaccepted','List'))}}">Accepted Deposit</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Depositrejected','List'))}}">Rejected Deposit</a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-4">
                                    <h5 class="font-size-14">Withdraw Management</h5>
                                    <ul class="list-unstyled megamenu-list">
                                        <li>
                                            <a href="{{route('backend.backend',array('Withdraw','List'))}}">Withdraw</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Withdrawqueue','List'))}}">Withdraw Request Queue</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Withdrawtaccepted','List'))}}">Accepted Withdraw</a>
                                        </li>
                                        <li>
                                            <a href="{{route('backend.backend',array('Withdrawrejected','List'))}}">Rejected Withdraw</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex">


            <div class="dropdown d-none d-sm-inline-block">
                <button type="button" class="btn header-item waves-effect"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                     <i class="ri-money-dollar-circle-line" style="font-size: 25px;"></i>
                    <span class="noti-dot"></span>
{{--                    <img class="" src="assets/images/flags/us.jpg" alt="Deposit Notification" height="16">--}}
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0">Deposit Notifications </h6>
                            </div>
                            <div class="col-auto">
                                <a href="{{route('backend.backend',array('Depositqueue','List'))}}" class="small"> View All</a>
                            </div>
                        </div>
                    </div>
                    @if(count($deposit_notification) > 0)
                        <div data-simplebar style="max-height: 230px;">
                        @foreach($deposit_notification as $deposit_data)
                            <a href="{{route('backend.backend',array('Deposit','Edit',$deposit_data->id))}}" class="text-reset notification-item">
                                    <div class="d-flex">
                                        <div class="avatar-xs me-3">
                                                <span class="avatar-title bg-primary rounded-circle font-size-16">
                                                    <i class="ri-money-dollar-circle-fill"></i>
                                                </span>
                                        </div>
                                        <div class="flex-1">
                                            <h6 class="mb-1"># {{$deposit_data->login_id}}</h6>
                                            <div class="font-size-12 text-muted">
                                                <p class="mb-1">{{$deposit_data->amount}} &nbsp; ({{$currency[$deposit_data->currency]}})</p>
                                                <p class="mb-0"><i class="mdi mdi-clock-outline"></i> {{$deposit_data->request_date}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                        @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ms-1">

                <button type="button" class="btn header-item noti-icon waves-effect"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="ri-hand-coin-line" style="font-size: 25px;"></i>
                    <span class="noti-dot"></span>
{{--                    <img class="" src="assets/images/flags/us.jpg" alt="Withdraw Notification" height="16">--}}
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0">Withdraw Notifications </h6>
                            </div>
                            <div class="col-auto">
                                <a href="{{route('backend.backend',array('Withdrawqueue','List'))}}" class="small"> View All</a>
                            </div>
                        </div>
                    </div>
                    @if(count($withdraw_notification) > 0)
                        <div data-simplebar style="max-height: 230px;">
                            @foreach($withdraw_notification as $deposit_data)
                                <a href="{{route('backend.backend',array('Withdraw','Edit',$deposit_data->id))}}" class="text-reset notification-item">
                                    <div class="d-flex">
                                        <div class="avatar-xs me-3">
                                                <span class="avatar-title bg-primary rounded-circle font-size-16">
                                                    <i class="ri-hand-coin-fill"></i>
                                                </span>
                                        </div>
                                        <div class="flex-1">
                                            <h6 class="mb-1"># {{$deposit_data->login_id}}</h6>
                                            <div class="font-size-12 text-muted">
                                                <p class="mb-1">{{$deposit_data->amount}} &nbsp; ({{$currency[$deposit_data->currency]}})</p>
                                                <p class="mb-0"><i class="mdi mdi-clock-outline"></i> {{$deposit_data->request_date}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                    <i class="ri-fullscreen-line"></i>
                </button>
            </div>

{{--            <div class="dropdown d-inline-block">--}}
{{--                <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown"--}}
{{--                        data-bs-toggle="dropdown" aria-expanded="false">--}}
{{--                    <i class="ri-notification-3-line"></i>--}}
{{--                    <span class="noti-dot"></span>--}}
{{--                </button>--}}
{{--                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"--}}
{{--                     aria-labelledby="page-header-notifications-dropdown">--}}
{{--                    <div class="p-3">--}}
{{--                        <div class="row align-items-center">--}}
{{--                            <div class="col">--}}
{{--                                <h6 class="m-0"> Notifications </h6>--}}
{{--                            </div>--}}
{{--                            <div class="col-auto">--}}
{{--                                <a href="#!" class="small"> View All</a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div data-simplebar style="max-height: 230px;">--}}
{{--                        <a href="" class="text-reset notification-item">--}}
{{--                            <div class="d-flex">--}}
{{--                                <div class="avatar-xs me-3">--}}
{{--                                                <span class="avatar-title bg-primary rounded-circle font-size-16">--}}
{{--                                                    <i class="ri-shopping-cart-line"></i>--}}
{{--                                                </span>--}}
{{--                                </div>--}}
{{--                                <div class="flex-1">--}}
{{--                                    <h6 class="mb-1">Your order is placed</h6>--}}
{{--                                    <div class="font-size-12 text-muted">--}}
{{--                                        <p class="mb-1">If several languages coalesce the grammar</p>--}}
{{--                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                        <a href="" class="text-reset notification-item">--}}
{{--                            <div class="d-flex">--}}
{{--                                <img src="assets/images/users/avatar-3.jpg"--}}
{{--                                     class="me-3 rounded-circle avatar-xs" alt="user-pic">--}}
{{--                                <div class="flex-1">--}}
{{--                                    <h6 class="mb-1">James Lemire</h6>--}}
{{--                                    <div class="font-size-12 text-muted">--}}
{{--                                        <p class="mb-1">It will seem like simplified English.</p>--}}
{{--                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hours ago</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                        <a href="" class="text-reset notification-item">--}}
{{--                            <div class="d-flex">--}}
{{--                                <div class="avatar-xs me-3">--}}
{{--                                                <span class="avatar-title bg-success rounded-circle font-size-16">--}}
{{--                                                    <i class="ri-checkbox-circle-line"></i>--}}
{{--                                                </span>--}}
{{--                                </div>--}}
{{--                                <div class="flex-1">--}}
{{--                                    <h6 class="mb-1">Your item is shipped</h6>--}}
{{--                                    <div class="font-size-12 text-muted">--}}
{{--                                        <p class="mb-1">If several languages coalesce the grammar</p>--}}
{{--                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}

{{--                        <a href="" class="text-reset notification-item">--}}
{{--                            <div class="d-flex">--}}
{{--                                <img src="assets/images/users/avatar-4.jpg"--}}
{{--                                     class="me-3 rounded-circle avatar-xs" alt="user-pic">--}}
{{--                                <div class="flex-1">--}}
{{--                                    <h6 class="mb-1">Salena Layfield</h6>--}}
{{--                                    <div class="font-size-12 text-muted">--}}
{{--                                        <p class="mb-1">As a skeptical Cambridge friend of mine occidental.</p>--}}
{{--                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hours ago</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                    <div class="p-2 border-top">--}}
{{--                        <div class="d-grid">--}}
{{--                            <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)">--}}
{{--                                <i class="mdi mdi-arrow-right-circle me-1"></i> View More..--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

            <div class="dropdown d-inline-block user-dropdown">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" @if(\Illuminate\Support\Facades\Auth::user()->avatar) src = "{!! asset(\Illuminate\Support\Facades\Auth::user()->avatar) !!}" @else src="{!! asset('backend/assets/images/users/avatar-1.jpg') !!}" @endif alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ms-1">{{\Illuminate\Support\Facades\Auth::user()->first_name}}</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <a class="dropdown-item" href="{{route('backend.backend',array('User','Profile'))}}"><i class="ri-user-line align-middle me-1"></i> Profile</a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                    <i class="ri-settings-2-line"></i>
                </button>
            </div>

        </div>
    </div>
</header>
<!--end header -->
