@extends('layouts.app')
@section('content')

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" /> -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" /> -->
<link rel="stylesheet" href="{{asset('assets/css/dashboard.css')}}?v={{ CSS_VERSION }}">
<!-- <link rel="stylesheet" href="{{asset('assets/js/slick/slick-theme.css')}}">
<link rel="stylesheet" href="{{asset('assets/js/slick/slick.css')}}"> -->


<div class="sw-layout-dashboard">
    <div class="user_contents">
        <p>Dashboard</p>
        <div class="overall_wrpr">
            <div class="left">
                @php
                $dashboard_news = \App\Models\SiteContent::where('title', 'dashboard-news')->where('status', true)->value('content');
                @endphp
                @if($dashboard_news)
                <div class="adv_marquee">

                    <div class="sw_img_news">
                        <img src="./images/dashboard/mic.svg" alt="img_news.svg">
                        <p class="mrw_news">News</p>
                    </div>


                    <marquee direction="left">
                        {{ $dashboard_news }}
                    </marquee>


                </div>
                @endif
                <p class="content_header">User Profile</p>
                <div class="user_wrpr">
                    <div class="text_content">
                        <div class="user_info">
                            <p class="user_name">{{ $data['user_name']  ?? '-'  }}</p>
                            <span>{{ ucfirst(auth()->user()->emp_id)  ?? '-'  }}</span>

                        </div>

                        <div class="additional_userinfo">
                            <div class="additional_1">
                                <div class="reporting">
                                    <p class="add_header">Designation</p>
                                    <p class="add_content">{{ auth()->user()->designation ?? '-' }}</p>
                                </div>


                                <div class="todal_experience">
                                    <p class="add_header">Reporting to</p>
                                    <p class="add_content">{{ ucwords(\App\Models\User::where('id', auth()->user()->reporting)->value('name')) ?? '-'  }}</p>
                                </div>

                                <div class="current_comp_exp">
                                    <p class="add_header">Total Experience</p>
                                    <p class="add_content">{{ ucwords($data['experience']) ?? '-' }}</p>
                                </div>

                                <div class="current_comp_exp">
                                    <p class="add_header">Current Company Experience</p>
                                    <p class="add_content">{{ ucwords($data['current_company_exp']) ?? 0 }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="timing_wrpr">
                    <div class="timings">
                        <p class="timings_header timingHeading">Timings</p>
                        <div class="timing_details">
                            <div class="timing_details_1">

                                <div class="log_time">
                                    <p>Log In Time </p>
                                    <label>:</label>
                                    @if ($login->time_in)
                                    <span> {{ date('h:i:s A', strtotime($login->time_in)) }}</span>
                                    @else
                                    <span> - </span>
                                    @endif
                                </div>


                                <div class="log_time set_margin">
                                    <p>Log Out Time </p>
                                    <label>:</label>
                                    @if ($login->time_out)
                                    <span>{{ date('h:i:s A', strtotime($login->time_out)) }}</span>
                                    @else
                                    <span> - </span>
                                    @endif
                                </div>
                            </div>

                            <div class="timing_details_2">
                                <p>Duration</p>
                                @if ($login->time_in && $login->time_out)
                                <span>
                                    {{ gmdate('H:i', strtotime($login->time_out) - strtotime($login->time_in)) }} Hours
                                </span>
                                @else
                                <span> - </span>
                                @endif
                            </div>
                        </div>
                        <div class="break_timings">
                            <p class="breaktime_heading">Break Timings</p>
                            <div class="break_timing_outer">
                                <div class="break_timing_inner">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Break Start</th>
                                                <th>Break End</th>
                                                <th>Duration</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($allOuter as $key => $all)
                                            <tr>
                                                <td> {{ date('h:i:s A', strtotime($all->time_in)) }}</td>
                                                <td>
                                                    @if ($all->time_out == '')
                                                    -
                                                    @else
                                                    {{ date('h:i:s A', strtotime($all->time_out)) }}
                                                    @endif
                                                </td>
                                                <td>{{ sprintf('%02s', (int) ($all->duration / 60)) . ':' . sprintf('%02s', $all->duration % 60) }}
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan='3'>
                                                    <img class="noBrakes" src="{{asset('images/dashboard/coffee.svg')}}" alt="coffee.svg"><br>
                                                    <span>No breaks taken</span>
                                                </td>
                                            </tr>

                                                  
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="working_time">
                        <div class="working_time_wrpr" id="working_time_wrpr">
                            <p class="timings_header">Working Time</p>
                            <div class="workingtime_disp">
                                <div class="workingtime_disp_inner">
                                    <div class="working_time_sc">
                                        <p>{{ sprintf('%02s', intval($data['workingHours']->totalMins / 60)) . ':' . sprintf('%02s', $data['workingHours']->totalMins % 60) }}</p>
                                        <span>&nbsp Total Time</span>
                                    </div>
                                    <div class="working_time_sc">
                                        <p> {{ sprintf('%02s', intval($data['workingHours']->idleMins / 60)) . ':' . sprintf('%02s', $data['workingHours']->idleMins % 60) }}</p>
                                        <span>&nbsp Ideal Time</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="feedback_desktop" class="feedback">
                            <div class="feedback_desktop_inner">
                                <img src="./images/dashboard/meditating.png" alt="">
                                <p>Each of us needs people who will give us opinions. That's how we progress.</p>
                                <button class="btn_feedback button-main-sm">Click Here</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="right">
                <p class="content_header">Birthday Wishes</p>
                <div class="birthday_wishes_holder">
                    <div class="birthday_wishes">
                        <img class="wish_img set_height" src="./images/dashboard/bday_wish.png" alt="">
                        <p class="content_header">Swipewire Wishes you a very Happy Birthday</p>
                    </div>
                    <div class="no_birthday_wishes" style="display: none;">
                        <img class="no_birthday" src="./images/dashboard/calender_1.png" alt="">
                        <p class="no_birthday_msg">No birthdays this month</p>
                    </div>
                </div>
                <div class="upcoming_events_wrpr">
                    <p class="content_header set_margin">Upcoming Events</p>

                    @if (@isset($data['eventList']))
                    @foreach ($data['eventList'] as $key => $event)
                    @php
                    $event_date_carbon_instance = \Carbon\Carbon::create($event['date'])
                    @endphp

                    <div class="upcoming_events">
                        <img class="wish_img" src="{{ asset($event['img_path'])}}" alt="">
                        <p class="content_header_sc mt-15">{{ $event_date_carbon_instance->format('jS F').' | '.$event['content'] }}</p>
                    </div>
                    @endforeach
                    @endif


                    <div id="feedback_desktop" class="feedback" style="display:none">
                        <img src="./images/dashboard/meditating.png" alt="">
                        <p>Each of us needs people who will give us opinions. That's how we progress.</p>

                        <button class="btn_feedback">Click Here</button>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    @if(in_array(strtolower(Auth::user()->role_id),['tr','tl','pr','hod','doe']))
        @include('components.dashboard-cabin-booking')
    @endif
    <div id="feedback_mobile" class="feedback">
                        <img src="./images/dashboard/meditating.png" alt="">
                        <p>Each of us needs people who will give us opinions. That's how we progress.</p>

                        <button class="btn_feedback">Click Here</button>
     </div>

</div>


<style>

</style>
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script> -->
<!-- <script src="{{ url ('assets/js/slick/slick.min.js') }}"></script> -->

<script>
    // $('#slick_slider_sc').slick({
    //     infinite: false,
    //     speed: 300,
    //     dots: true,
    //     slidesToShow: 1,
    //     slidesToScroll: 1,
    //     responsive: [{
    //             breakpoint: 1024,
    //             settings: {
    //                 slidesToShow: 1,
    //                 slidesToScroll: 1,
    //             }
    //         },
    //         {
    //             breakpoint: 600,
    //             settings: {
    //                 slidesToShow: 1,
    //                 slidesToScroll: 1
    //             }
    //         },
    //         {
    //             breakpoint: 480,
    //             settings: {
    //                 slidesToShow: 1,
    //                 slidesToScroll: 1
    //             }
    //         }
    //     ]
    // });
    var btn_feedback = $(".btn_feedback");



    btn_feedback.click(function(e) {

        // signout and redirect to setSess route ( suggesstions page )
        e.preventDefault();
        function confirmation(){ window.location.href = "/setSess"; }
        let object = {
                text: "This will be redirected to suggestions page and you will be automatically logged out from this application, as the given suggestions will be confidential. Are you sure you want to logout?",
                callback: confirmation,
                type: 'confirm',
        }
        timesheetPreConfirm(object);
    });

    //sideing



    //cabin booking

    var swiper = new Swiper(".bday_wishes", {
        slidesPerView: 1,
        spaceBetween: 5,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
    });
</script>
@endsection