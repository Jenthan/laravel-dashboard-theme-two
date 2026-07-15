@extends('layouts.app')
{{--@section('include-css')--}}
{{--    @parent--}}
{{--@stop--}}

@section('title')
    @parent
    {{ config('app.title') }} | Forgotpassword
@stop

@section('content')

    <!--wrapper-->
    <div class="wrapper">
        <div class="section-authentication-cover">
            <div class="">
                <div class="row g-0">

                    <div class="login-right-side col-12 col-xl-3 col-xxl-4 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">



                    </div>

                    <div class="col-12 col-xl-9 col-xxl-8 auth-cover-right bg-light align-items-center justify-content-center">
                        <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0 login-card">
                            <div class="card-body p-sm-5">
                                <div class="">
                                    <div class="mb-3 text-center">
                                        <img src="{{ asset(env('LOGO_PATH', 'assets/images/logo-icon.png')) }}" width="60" alt="logo">
                                    </div>
                                    <div class="text-center mb-4">
                                        <h5 class="">{{ trim(env('COMPANY_NAME', 'Default Company'), '"') }}</h5>
                                        <p class="mb-0 text-white">Send Forgot password Link to your account</p>
                                    </div>
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-block" style="color: #6bced1">
                                            <button type="button" class="close" data-dismiss="alert">×</button>
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @endif
                                    <div class="form-body">
                                        <form class="row g-3" action="{{ route('forget.password.post') }}" method="post">
                                            @csrf
                                            <div class="col-12">
                                                <label for="inputEmailAddress" class="form-label text-white">UserName</label>
                                                <input type="email" name="email" value="{{ old('email') }}" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" id="inputEmailAddress" placeholder="jhon@example.com" required autofocus>
                                                @if ($errors->has('email'))
                                                    <span class="invalid-feedback">
                                                        <strong>{{ $errors->first('email') }}</strong>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-light">Sign in</button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="text-center">
                                                    <p class="mb-0 text-white">Do you know your account password go to ? <a href="{{route('login')}}">Sign in here</a>
                                                    </p>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    {{--                <div class="login-separater text-center mb-5"> <span>OR SIGN IN WITH</span>--}}
                                    {{--                  <hr>--}}
                                    {{--                </div>--}}
                                    {{--                <div class="list-inline contacts-social text-center">--}}
                                    {{--                  <a href="javascript:;" class="list-inline-item bg-light text-white border-0 rounded-3"><i class="bx bxl-facebook"></i></a>--}}
                                    {{--                  <a href="javascript:;" class="list-inline-item bg-light text-white border-0 rounded-3"><i class="bx bxl-twitter"></i></a>--}}
                                    {{--                  <a href="javascript:;" class="list-inline-item bg-light text-white border-0 rounded-3"><i class="bx bxl-google"></i></a>--}}
                                    {{--                  <a href="javascript:;" class="list-inline-item bg-light text-white border-0 rounded-3"><i class="bx bxl-linkedin"></i></a>--}}
                                    {{--                </div>--}}

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!--end row-->
            </div>
        </div>
    </div>
    <!--end wrapper--> 

@endsection

@section('include-js')
    
@stop

