@extends('backend.layouts.layout')
@section('include-css')
    @parent
@stop

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }} | 404 Error
@stop

@section('content')
    <div class="error-404 align-items-center justify-content-center">
        <div class="container">
            <div class="card py-5">
                <div class="row g-0">
                    <div class="col col-xl-5">
                        <div class="card-body p-4">
                            <h1 class="display-1"><span class="text-white">4</span><span class="text-white">0</span><span class="text-white">4</span></h1>
                            <h2 class="font-weight-bold display-4">Permission Error</h2>
                            <p>Does not have permission for access for you Click route
                                <br>The page you requested could not be found or access permission.
                                <br>You Don't worry and return to the previous page.</p>
                            <div class="mt-5"> <a href="{{url('/')}}" class="btn btn-light btn-lg px-md-5 radius-30">Go Home</a>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <img src="https://cdn.searchenginejournal.com/wp-content/uploads/2019/03/shutterstock_1338315902.png" class="img-fluid" alt="">
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </div>
@stop
