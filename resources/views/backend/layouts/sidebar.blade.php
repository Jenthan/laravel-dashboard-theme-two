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
                    <a href="{{route('backend.home')}}" class="waves-effect">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @role('admin')
                    <!-- User Management -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="ri-team-fill"></i>
                            <span>User Management</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{route('backend.backend',array('Role','List'))}}">Role</a></li>
                            <li><a href="{{route('backend.backend',array('User','List'))}}">User</a></li>
                        </ul>
                    </li>
                @endrole

                    <!-- Clients Management -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="ri-user-search-fill"></i>
                            <span>Clients Management</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{route('backend.backend',array('Client','List'))}}">Clients</a></li>
                            <li><a href="{{route('backend.backend',array('Client','List'))}}?document_request=queue"> Document Request Queue </a></li>
                        </ul>
                    </li>

                   


                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect" aria-expanded="true">
                        <i class="ri-history-line"></i>
                        <span>Activity Logs</span>
                    </a>
                    <ul class="sub-menu mm-collapse" aria-expanded="true" style="">
                        <li><a href="javascript: void(0);" class="has-arrow">Login History</a>
                            <ul class="sub-menu mm-collapse" aria-expanded="true">
                                <li><a href="{{route('backend.backend',array('Loginactivitylog','List'))}}">Admin Login History </a></li>
                        
                            </ul>
                        </li>
                        <li><a href="javascript: void(0);" class="has-arrow">History</a>
                            <ul class="sub-menu mm-collapse" aria-expanded="true">
                                <li><a href="{{route('backend.backend',array('History','List'))}}"> History </a></li>
                                <li><a href="{{route('backend.backend',array('Historydetail','List'))}}">History details</a></li>
                            </ul>
                        </li>
                        

                    </ul>
                </li>

                <!-- Clients Management -->


                <li class="menu-title">Site Settings</li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-settings-3-fill"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{route('backend.backend',array('Commonsetting','List'))}}" >Common Settings</a></li>

                    </ul>
                </li>




            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!--end sidebar wrapper -->
