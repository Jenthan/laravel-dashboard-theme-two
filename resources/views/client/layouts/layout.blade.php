<!DOCTYPE HTML>
<html class="no-js">
<head>
    <!-- Basic Page Needs
      ================================================== -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>@section('title')
        @show</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <!-- Mobile Specific Metas
      ================================================== -->
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{!! csrf_token()!!}">
    <base href="/">
    <link rel="icon" src="{{ asset(env('FAVICON_PATH', 'assets/images/logo-icon.png')) }}">

    @foreach($js['header']['assets'] as $key => $link)
        <script type="text/javascript" src="{!! asset($link) !!}"></script>
    @endforeach
   <!-- CSS
      ================================================== -->
    @foreach($css['assets'] as $key => $link)
        <link href="{!! asset($link) !!}" rel="stylesheet" type="text/css">
    @endforeach
    @foreach($css['html'] as $key => $link)
        <link href="{!! asset($link) !!}" rel="stylesheet" type="text/css">
        {{--        {!! Html::style($link,array('type'=>'text/css')) !!}--}}
    @endforeach
    @section('include-css')
    @show
    @section('inline-css')
        <style>
            :root {
                --theme-footer-color:#111723;
                --theme-text-color:#ffff;
                --theme-button-color: #3bcdee;
                --theme-header-2-color:#22303d;
                --theme-underline-color:#f31111;
                --divider:10px;
                --subcategory--box-color:#f533cb;
                --card-background-color:#ffff;
                --flashdeal-background-top-color:#ffffff;
                --flashdeal-background-bottom-color:#f39c11;
                --welcomedeal-background-top-color:#ffffff;
                --welcomedeal-background-bottom-color:#fccf85;
                --category-circle-center-color:#ffffff;
                --category-circle-fill-1-color:#fccf85;
                --category-circle-border-color:#f39c11;
                --compareproduct-first-th-color:#22303d;
                --compareproduct-first-th-text-color:#ffffff;
                --add-button-color:#0097a7;
                --add-button-text-color:#ffffff;
                --save-button-color:#0f9cf3;
                --save-button-text-color:#ffffff;
                --edit-button-color: #8e3ede;
                --edit-button-text-color:#ffffff;
                --list-button-color: #4dc7cc;
                --list-button-text-color:#ffffff;

            }

            .add-button , .add-button:hover{
                color: var(--add-button-text-color);
                background-color: var(--add-button-color);
                transition: background-color 0.3s ease, filter 0.3s ease; /* Smooth transition */
            }


            .save-button , .save-button:hover{
                color: var(--save-button-text-color);
                background-color: var(--add-button-color);
            }

            .edit-button , .edit-button:hover{
                color: var(--edit-button-text-color);
                background-color: var(--edit-button-color);
            }

            .list-button , .list-button:hover{
                color: var(--list-button-text-color);
                background-color: var(--list-button-color);
            }

            .show-icon{
                color:var(--list-button-color);
            }
            .edit-icon{
                color:var(--edit-button-color);
            }
            .delete-icon{
                color: red;
            }

        </style>
    @show
</head>
<body class="bg-theme bg-theme9">
@if(Request::route()->getName() != 'backend.login')
    <input name="view" id="view" type="hidden" value="{{ Route::current()->view }}"/>
    <input name="moduleName" id="moduleName" type="hidden" value="{{ Route::current()->moduleName }}"/>

    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('client.layouts.header')


        <!-- ========== Left Sidebar Start ========== -->
        @include('client.layouts.sidebar')

        <!-- Left Sidebar End -->
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->

        <div class="main-content">
            <div class="page-content">
                @yield('content')
            </div>

            <!-- End Page-content -->
            @include('client.layouts.footer')



        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="rightbar-title d-flex align-items-center px-3 py-4">

                <h5 class="m-0 me-2">Settings</h5>

                <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
            </div>

            <!-- Settings -->
            <hr class="mt-0" />
            <h6 class="text-center mb-0">Choose Layouts</h6>

            <div class="p-4">
                <div class="mb-2">
                    <img src="{!! asset('backend/assets/images/light-theme.png') !!}" class="img-fluid img-thumbnail" alt="layout-1">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                    <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                </div>

                <div class="mb-2">
                    <img src="{!! asset('backend/assets/images/dark-theme.png') !!}" class="img-fluid img-thumbnail" alt="layout-2">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap.min.css" data-appStyle="assets/css/app.min.css">
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <!-- <div class="mb-2">
                    <img src="{!! asset('backend/assets/images/layouts/layout-3.jpg') !!}" class="img-fluid img-thumbnail" alt="layout-3">
                </div>
                <div class="form-check form-switch mb-5">
                    <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div> -->


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

@else
    <div class="login-box">
        @yield('content')
    </div>
@endif


@section('include-js')
    @include('ckfinder::setup')
    @foreach($js['footer']['assets'] as $key => $link)
        <script type="text/javascript" src="{!! asset($link) !!}"></script>
    @endforeach
    @foreach($css['html'] as $key => $link)
        {!!Html::script($link,array('type'=>'text/javascript')) !!}
    @endforeach

    <script>
        $(document).ready(function() {
            $('#country_name').on('change', function() {
                var selectedCountryName = $('#country_name option:selected').text();
                var selectedCountryCode = $('#country_name').val();
                $('#selected_country_code').val(selectedCountryCode);
            });
        });
    </script>



    <script>
        function readURLs(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('.imagePreview').css('background-image', 'url('+e.target.result +')');
                    $('.imagePreview').hide();
                    $('.imagePreview').fadeIn(650);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $(".imageUpload").change(function() {
            readURLs(this);
        });
    </script>


    <script src="{!! asset('backend/assets/plugins/bootstrap-toggle-password/togglepassword_admin.js') !!}"></script>
    <script>
        $(() => {

        });
    </script>



@show
</body>
</html>
