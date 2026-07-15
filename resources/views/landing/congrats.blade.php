@extends('landing.app')

@section('landing-index')

{{--    <div class="container">--}}

{{--        <nav class="navbar navbar-expand-lg navbar-light">--}}
{{--            <div class="container-fluid">--}}
{{--                <a class="navbar-brand" href="#">--}}
{{--                    <img src="{!! asset('backend/assets/img/Logo 01 (White).png') !!}" alt="" width="150" class="d-inline-block align-text-top">--}}

{{--                </a>--}}
{{--              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">--}}
{{--                <span class="navbar-toggler-icon"></span>--}}
{{--              </button>--}}
{{--              <div class="collapse navbar-collapse" id="navbarText">--}}
{{--                <div class="text-center welcome-message">--}}
{{--                    <a class="nav-link active" aria-current="page" href="#">Welcome to Neovation SMC Department</a>--}}
{{--                </div>--}}


{{--              </div>--}}
{{--            </div>--}}
{{--          </nav>--}}
{{--    </div>--}}

    <div class="congrats-background">
        <div class="text-center congrats-avatar-div">
            <img src="{!! asset('backend/assets/img/avatar4.png') !!}" alt="" class="congrats-avatar">
        </div>

        <div class="text-end congrats-agentname-div">
            <span class="leader-name"> Jenthan</span>
        </div>

        <div class="text-end congrats-leadername-div">
            <span class="leader-name"> Jenthan leader</span>
        </div>

    </div>


@endsection


