<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- User details -->
        <div class="user-profile text-center mt-3">
            <div class="">
                <img @if(\Illuminate\Support\Facades\Auth::user()->avatar) src = "{!! asset(\Illuminate\Support\Facades\Auth::user()->avatar) !!}" @else src="{!! asset('backend/assets/images/users/avatar-1.jpg') !!}" @endif alt="" class="avatar-md rounded-circle">
            </div>
            <div class="mt-3">
                <h4 class="font-size-16 mb-1">{{\Illuminate\Support\Facades\Auth::user()->first_name}} {{ \Illuminate\Support\Facades\Auth::user()->last_name }}</h4>
                <span class="text-muted"><i class="ri-record-circle-line align-middle font-size-14 text-success"></i> Online</span>
            </div>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>
                <!-- Dashboard Icon -->
                <li>
                    <a href="{{route('client.dashboard')}}" class="waves-effect">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!--end sidebar wrapper -->
