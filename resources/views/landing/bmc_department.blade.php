@extends('landing.app')

@section('landing-index')

    <div class="container" id="header-smcdepartment">

        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand">
                    <img src="{!! asset('backend/assets/img/Logo 01 (White).png') !!}" alt="" width="150" class="d-inline-block align-text-top">

                </a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarText">
                <div class="text-center welcome-message">
                    <a class="nav-link active" aria-current="page" href="#">Welcome to Neovation BMC Department</a>
                </div>


              </div>
            </div>
          </nav>
    </div>

    <div class="container mt-5" id="slider-area-bmc">
        <div class="container mt-1">
            <div class="row justify-content-between">
                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel" data-bs-interval="10000">
                    <div class="carousel-inner">
                        @php $team_no = 0; @endphp
                        @foreach($smcUser as $key => $data)
                            <div @if($team_no == 0) class="carousel-item active" @else class="carousel-item" @endif>
                                @foreach($smcLeaders as $leader)
                                    @if($leader->stage_name == $key)
                                        <table class="table caption-top">
                                            <caption>Team Leader Details</caption>
                                            <thead>
                                            <tr>
                                                <th scope="col">Team</th>
                                                <td scope="col">{{ chr(65 + $team_no++) }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Leader Name</th>
                                                <td scope="col">{{$key}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Day Achieved</th>
                                                <td scope="col">{{$leader->day_archived_count}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Weekly Achieved</th>
                                                <td scope="col">{{$leader->weekly_archived_count}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Monthly Achieved</th>
                                                <td scope="col">{{$leader->monthly_archived_target_count}}</td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Withdraw</th>
                                                <td scope="col">{{$leader->withdraw_count}}</td>
                                            </tr>
                                            </thead>

                                        </table>
                                    @endif
                                @endforeach


                                <table class="table caption-top">
                                    <caption>List of Agents</caption>
                                    <thead>
                                    @php $i = 0; @endphp
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Agent Name</th>
                                        <th scope="col">Day Achieved</th>
                                        <th>Weekly Achieved</th>
                                        <th>Monthly Achieved</th>
                                        <th scope="col">Withdraw</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $i = 0; @endphp
                                    @foreach($data as $item)
                                        <tr>
                                            <td>{{$i++}} .</td>
                                            <td>{{$item->stage_name}}</td>
                                            <td>{{$item->today_achievement}}</td>
                                            <td>{{$item->weekly_achievement}}</td>
                                            <td>{{$item->monthly_achievement}}</td>
                                            <td>{{$item->withdraw}}</td>

                                        </tr>
                                    @endforeach

                                    </tbody>
                                </table>
                            </div>
                        @endforeach


                    </div>
{{--                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">--}}
{{--                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>--}}
{{--                        <span class="visually-hidden">Previous</span>--}}
{{--                    </button>--}}
{{--                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">--}}
{{--                        <span class="carousel-control-next-icon" aria-hidden="true"></span>--}}
{{--                        <span class="visually-hidden">Next</span>--}}
{{--                    </button>--}}
                </div>
            </div>
        </div>

    </div>

    <div class="congrats-background" id="congrats-area-bmc" style="display: none;">
        <div class="text-center congrats-avatar-div">
            <img src="{!! asset('backend/assets/img/avatar4.png') !!}" alt="" class="congrats-avatar">
        </div>

        <div class="text-end congrats-agentname-div">
            <span class="leader-name" id="LeaderName"></span>
        </div>

        <div class="text-end congrats-leadername-div">
            <span class="leader-name" id="AgentName"></span>
        </div>

    </div>


    <script>
        var start = 0; // Moved this outside the function to keep track globally

        function checkData() {
            $.ajax({
                url: '/landingbmc/sale',  // Replace with your actual endpoint
                method: 'GET',  // Adjust method if POST
                success: function(response) {
                    if (response) {
                        // If there is valid data, reset the counter
                        start = 0;

                        // Hide slider, show congrats-area, and populate data
                        $('#slider-area-bmc').hide();
                        $('#AgentName').text(response.stage_name);
                        $('#LeaderName').text(response.leader_name);

                        if(response.avatar != null){
                            $('#congrats-area .congrats-avatar').attr('src', response.avatar);
                        }

                        $('#congrats-area-bmc').show();
                        $('#header-smcdepartment').hide();
                    } else {
                        // If there is no valid data, show slider, hide congrats-area
                        $('#slider-area-bmc').show();
                        $('#congrats-area-bmc').hide();
                        $('#header-smcdepartment').show();

                        // Increment the counter each time response is falsy
                        start++;

                        // If this happens 5 consecutive times, reload the page
                        if(start === 10){
                            window.location.reload();
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error:", error);  // Handle error
                }
            });
        }

        // Set interval to send the request every 10 seconds (10000 milliseconds)
        setInterval(checkData, 10000);
    </script>
@endsection


