@extends('landing.app')

@section('landing-index')


    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand">{{$department}} Department</a>
            <form class="d-flex" role="logo">
                <img src="{!! asset('backend/assets/img/Logo 01 (White).png') !!}" alt="logo" class="logo">
            </form>
        </div>
    </nav>
    

    <div class="slider">
        <div class="slides">
            @php $no = 0; @endphp
            @foreach($smcUser as $key => $data)
                <input type="radio" id="radio{{$no++}}" name="radios">
            @endforeach

            <input type="radio" id="radio{{$no}}" name="radios"> <!-- For wishes message -->

            @php $team_no = 0; @endphp
            @foreach($smcUser as $key => $data)
                <div @if($team_no == 0) class="slide first" @else class="slide" @endif>
                    <div class="table-wrapper mb-4">
                        <table class="table-table">
                            <thead>
                            <tr>
                                <th rowspan="3">NO</th>
                                <th rowspan="3">NAME</th>
                                <th colspan="3">TEAM - {{ chr(65 + $team_no++) }}</th>
                            </tr>
                            <tr>
                                <th>{{$key}}</th>
                                <th colspan="2">Team Target:</th>
                            </tr>
                            <tr>

                                <th>Target</th>
                                <th>Daily Achieved</th>
                                <th>Weekly Achieved</th>
                                <th>Monthly Achieved</th>
                            </tr>
                            </thead>
                            <tbody>

                            @php $i = 0; @endphp

                            @foreach($data as $item)


                                <tr>
                                    <td>{{$i++}} .</td>
                                    <td>{{$item->stage_name}}</td>
                                    <td>{{$item->target}}</td>
                                    <td>{{$item->today_achievement}}</td>
                                    <td>{{$item->weekly_achievement}}</td>
                                    <td>{{$item->monthly_achievement}}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Wishes Message -->
            @if($achiveagent)
                <div class="slide">
                    <div class="js-container containers">
                        <h2>Congrats!</h2>
                        <div class="text-center">
                            <img src="{{ $achiveagent->avatar ?? asset('backend/assets/img/user_avatar.jpeg') }}" alt="Agent Avatar">
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="team" class="form-control text-center" aria-label="Team" disabled>{{$paymentDatas->team_lead_name}}</label>
                            </div>
                            <div class="col">
                                <label for="agentname" class="form-control text-center" aria-label="Agent" disabled>{{$achiveagent->stage_name}}</label>
                            </div>
                        </div>
                        <div class="colum">
                            <label for="deposit" class="form-control text-center" aria-label="Deposit" disabled>{{$achiveagent->stage_name}} got a sale!!!</label>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- <script>
        var counter = 0; // Start counter from 0
        var totalRadios = {{ count($smcUser) + 1 }}; // Total radio buttons (including the wishes message)

        setInterval(function(){
            document.getElementById('radio' + counter).checked = true;

            // Check if we reached the last radio button
            if (counter === totalRadios - 1) {
                // Wait for 3 seconds before reloading
                setTimeout(function() {
                    window.location.reload();
                }, 2500); // 3000 milliseconds = 3 seconds
            }

            // Increment counter and use modulo to loop back to the start
            counter = (counter + 1) % totalRadios;
        }, 3000);
    </script> --}}
@endsection


