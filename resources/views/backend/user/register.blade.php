@extends('layouts.app')
{{--@section('include-css')--}}
{{--    @parent--}}
{{--@stop--}}

@section('title')
    @parent
    {{ trim(env('COMPANY_NAME', 'Default Company'), '"') }} | Registration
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
                  <p class="mb-0 text-white">Please Create your account</p>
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
                  <form class="row g-3" action="{{ route('register') }}" method="post" id="reg-form">
                    @csrf
                      <div class="col-12">
                          <label for="inputEmailAddress" class="form-label text-white">Name</label>
                          <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control {{ $errors->has('first_name') ? ' is-invalid' : '' }}" id="inputfirst_name" placeholder="Enter Your Name here.." required autofocus>
                          @if ($errors->has('first_name'))
                              <span class="invalid-feedback">
                              <strong>{{ $errors->first('first_name') }}</strong>
                          </span>
                          @endif
                      </div>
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
                          <label for="inputEmailAddress" class="form-label text-white">Country</label>
                            <input type="hidden" name="selected_country" id="selected_country">
                          <select class="form-control" id="mobile_number_country_code" name="mobile_number_country_code" required autocomplete="off">
                          </select>
                          @if ($errors->has('phoneNumber'))
                              <span class="invalid-feedback">
                              <strong>{{ $errors->first('phoneNumber') }}</strong>
                          </span>
                          @endif
                      </div>


                      <div class="col-12">
                          <label for="inputChoosePhonenumber" class="form-label text-white">Mobile Number</label>


                          <input type="tel" class="form-control input-country border-end-0 {{ $errors->has('phoneNumber') ? ' is-invalid' : '' }}" id="inputChoosePhonenumber" name="phoneNumber" value="{{ old('phoneNumber') }}">
                          @if ($errors->has('phoneNumber'))
                              <span class="invalid-feedback">
                              <strong>{{ $errors->first('phoneNumber') }}</strong>
                          </span>
                          @endif

                      </div>


                      <div class="col-12">
                        <label for="inputChoosePassword" class="form-label text-white">Password</label>
                        <input type="password" name="password" class="form-control input-password border-end-0 {{ $errors->has('password') ? ' password' : '' }}" id="inputChoosePassword" value="{{ old('password') }}" placeholder="Enter Password" required>
                        @if ($errors->has('password'))
                            <span class="invalid-feedback">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                        @endif
                    </div>
                    <div class="col-md-6">
                      <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked">
                        <label class="form-check-label text-white" for="flexSwitchCheckChecked">Remember Me</label>
                      </div>
                    </div>
                    <div class="col-md-6 text-end">	<a href="{{route('forget.password.get')}}">Forgot Password ?</a>
                    </div>
                    <div class="col-12">
                      <div class="d-grid">
                        <button type="submit" class="btn btn-light">Sign Up</button>
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="text-center">
                        <p class="mb-0 text-white">Already do you have an account yet? <a href="{{url('login')}}">Sign in here</a>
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



  {{-- <main>
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-5 intro-section">
          <div class="brand-wrapper">
            <img src="backend/assets/img/NLogo.png" alt="" class="logo">
          </div>
          <div class="intro-content-wrapper">
            <h1 class="intro-title">Welcome to CRM</h1>
          </div>
          <div class="intro-section-footer">
            <p>Copyright 2024</p>
          </div>
        </div>
        <div class="col-sm-7 form-section">
          <div class="login-wrapper">
            <h2 class="login-title">Log in</h2>
                @if($errors->has('loginError'))
                    <div class="alert alert-danger loginError">
                        {{$errors->first('loginError')}}
                    </div>
                @endif
            <form action="{{ route('login') }}" method="post" class="my-login-validation">
                @csrf
              <div class="form-group">
                <label for="email" class="sr-only">Username</label>
                <input
                    type="email"
                    class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}"
                    name="email"
                    value="{{ old('email') }}"
                    id="email"
                    placeholder="Username"
                    required
                    autofocus
                />
                    @if ($errors->has('email'))
                        <span class="invalid-feedback">
                            <strong>{{ $errors->first('email') }}</strong>
                        </span>
                    @endif
              </div>

              <div class="form-group mb-3">
                <label for="password" class="sr-only">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Password"
                    required
                    data-eye
                />
                    @if ($errors->has('password'))
                        <span class="invalid-feedback">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                    @endif
              </div>

              <div class="custom-control custom-checkbox login-check-box">
                <input
                    type="checkbox"
                    class="custom-control-input"
                    id="customCheck1"
                />
                <label class="custom-control-label" for="customCheck1">Remember Me</label>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-5">
                <button id="login" class="btn login-btn" type="submit">Login</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main> --}}

@endsection

@section('include-js')
{{--<script>--}}
{{--  $(document).ready(function () {--}}
{{--    $("#show_hide_password a").on('click', function (event) {--}}
{{--      event.preventDefault();--}}
{{--      if ($('#show_hide_password input').attr("type") == "text") {--}}
{{--        $('#show_hide_password input').attr('type', 'password');--}}
{{--        $('#show_hide_password i').addClass("bx-hide");--}}
{{--        $('#show_hide_password i').removeClass("bx-show");--}}
{{--      } else if ($('#show_hide_password input').attr("type") == "password") {--}}
{{--        $('#show_hide_password input').attr('type', 'text');--}}
{{--        $('#show_hide_password i').removeClass("bx-hide");--}}
{{--        $('#show_hide_password i').addClass("bx-show");--}}
{{--      }--}}
{{--    });--}}
{{--  });--}}
{{--</script>--}}
@stop


