<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
   <!-- Basic Page Needs
      ================================================== -->
{{--    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">--}}
    <title>@section('title')
        @show</title>
    <meta charset="utf-8">
    <base href="/">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <!-- Mobile Specific Metas
      ================================================== -->
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{!! csrf_token()!!}">
    <link href="http://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{!! asset('backend/assets/plugins/CountryCodewithPhonenumber/css/intlInputPhone.min.css') !!}">


    <link rel="icon" href="{!! asset('backend/assets/img/Logo 01 (White).png') !!}">

    @foreach($js['header']['assets'] as $key => $link)
        <script type="text/javascript" src="{!! asset($link) !!}"></script>
    @endforeach
    <!-- CSS
      ================================================== -->
    @foreach($css['assets'] as $key => $link)
        <link href="{!! asset($link) !!}" rel="stylesheet" type="text/css">
    @endforeach
    @foreach($css['html'] as $key => $link)
        <link href="{{$link}}" rel="stylesheet" type="text/css">
    @endforeach
    @section('include-css')
    @show
    @section('inline-css')
    @show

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
        }

        @media (max-width: 676px) {
            .login-card{
                width: auto;
                border: 1px solid;
            }
        }

        @media (min-width: 676px) {
            .login-card{
                width: 50%;
                border: 1px solid;
            }
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            display: none;
            float: left;
            min-width: 160px;
            padding: 5px 0;
            margin: 2px 0 0;
            list-style: none;
            font-size: 14px;
            text-align: left;
            background-color: #fff;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 4px;
            -webkit-box-shadow: 0 6px 12px rgba(0, 0, 0, .175);
            box-shadow: 0 6px 12px rgba(0, 0, 0, .175);
            -webkit-background-clip: padding-box;
            background-clip: padding-box;
            height: auto;
            max-height: 400px;
            overflow: auto;
            width: fit-content;
        }

        .dropdown-toggle::after {
            display: inline-block;
            margin-left: .255em;
            vertical-align: .255em;
            content: none !important;
            border-top: .3em solid;
            border-right: .3em solid transparent;
            border-bottom: 0;
            border-left: .3em solid transparent;
        }


    </style>

    <!-- Scripts -->

</head>
<body class="bg-theme bg-theme2">
  @yield('content')

  <script src="http://code.jquery.com/jquery-1.12.4.min.js"></script>
  <script src="{!! asset('backend/assets/plugins/CountryCodewithPhonenumber/js/intlInputPhone.min.js') !!}"></script>
  <script>
      $(document).ready(function() {
          $('.input-phone').intlInputPhone();
      })
  </script>
@section('include-js')
    @include('ckfinder::setup')
    @foreach($js['footer']['assets'] as $key => $link)
        <script type="text/javascript" src="{!! asset($link) !!}"></script>
    @endforeach
    @foreach($css['html'] as $key => $link)
        {!! Html::script($link,array('type'=>'text/javascript')) !!}
    @endforeach
@show

  <script src="{!! asset('backend/assets/plugins/bootstrap-toggle-password/togglepassword.js') !!}"></script>
  <script>
      $(() => {

          $('[type="password"]').togglepassword('btn');

      });
  </script>
</body>
</html>
