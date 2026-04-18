@extends('layouts.app')
@section('dashboard','blk')
@section('content')

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" /> -->
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" /> -->
<!-- <link rel="stylesheet" href="{{asset('assets/js/slick/slick-theme.css')}}">
<link rel="stylesheet" href="{{asset('assets/js/slick/slick.css')}}"> -->
<script src="https://cdn.jsdelivr.net/npm/luxon@3.2.1/build/global/luxon.min.js
"></script>

@php
    $userServiceService = app(\App\Services\UserService::class);
    $hasShowJavaTracking = $userServiceService->hasShowJavaTracking();
@endphp
@include('partials.message')
<div class="sw-layout-dashboard">
    <div class="user_contents">
        <p>Dashboard</p>
        <div class="overall_wrpr">
            <div class="left">
                @if(Org::hasAccess('news'))
                @include('components.dashboard.news')
                @endif

                @include('components.dashboard.wfh_attendance_model')
                
                @include('components.dashboard.user_profile')

                @if(Org::hasAccess('log_time'))
                @include('components.dashboard.timings')
                @endif
                @php
                    $allowedDate = [
                        'EMP' => '2025-02-15',

                        'TL' => '2025-02-21',
                        'TR' => '2025-02-21',
                        'PR' => '2025-02-21',

                        'DRE' => '2025-03-20',
                        'HOD' => '2025-03-01',
                        'HR' => '2025-03-20',
                    ];
                    $allowAppraisal = true;

                    if(isset($allowedDate[Auth::user()->role_id])){
                        if(strtotime(date('Y-m-d')) > strtotime($allowedDate[Auth::user()->role_id])){
                            $allowAppraisal = false;
                        }
                    }
                    
                @endphp

                @if(Org::hasAccess('daily_working_time'))
                @include('components.dashboard.working_time')
                @endif

                @if(Org::hasAccess('log_time'))
                @include('components.dashboard.break_timings')
                @endif

                </div>                  
                
                @if(Org::hasAccess('suggestion') || Org::hasAccess('daily_working_time'))
                @include('components.dashboard.feedback')
                @endif
                    
                   
                </div>

                @if(Org::hasAccess('cabin_booking'))
                @include('components.confimationPopup')

                @php
                    $userServiceService = app(\App\Services\UserService::class);
                @endphp

                @if($userServiceService->isCabinBookAllowed())
                    @if(count($office_floors) > 0)
                        @include('components.dashboard-cabin-booking')
                    @endif
                @endif
                @endif

            </div>
            {{-- @include('components.feedback-pop-up') --}}
            <div class="right">
            @if(Org::hasAccess('birthday_banner'))
            @include('components.dashboard.birthday_wishes')
            @endif
              
            @if(Org::hasAccess('work_anniversary'))  
            @include('components.dashboard.anniversary')
            @endif

            @if(Org::hasAccess('events'))
            @include('components.dashboard.events')
            @endif
            
            @if(Org::id() === 1)
            @include('components.dashboard.help')
            @else
            @include('components.dashboard.org_help')
            @endif
               
            </div>
        </div>
    </div>
</div>


<!-- Swiper JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.5.1/js/swiper.min.js"></script>
<script>

    function hideScroll() {
        $('body').css('overflow-y', 'hidden');
    }

    var swiper = new Swiper(".birthdayBannerSliderdiv", {
        centeredSlides: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination.birthdayBannerSliderPagination",
            clickable: true,
        },
    });

    var swiper = new Swiper(".waBannerSlider", {
        centeredSlides: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
    });

    var swiper = new Swiper(".upcomingEventsBannerSlider", {
        centeredSlides: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination.upcomingEventsBannerSliderPagination",
            clickable: true,
        },
    });
    var btn_feedback = $(".btn_feedback");
    btn_feedback.click(function(e) {
        // signout and redirect to setSess route ( suggesstions page )
        e.preventDefault();
        function feedback(res){ if(res){  window.location.href = "/suggestions/setSess" } }
        let object = {
                text: "This will be redirected to suggestions page and you will be automatically logged out from this application, as the given suggestions will be confidential. Are you sure you want to logout?",
                callback: feedback,
                type: 'confirm',
        }
        timesheetPreConfirm(object);
    });

    // $('body').on('click', '.datepicker_mobile', function() {
    //     $(this).removeClass('date_show_mob');
    // });


    $('#app_sub-btn').on('click', function(event) {
        event.preventDefault();
        var newTabUrl = $('input[name="new_tab_url"]').val();

        setTimeout(() => {
            window.open(newTabUrl, '_blank');
        }, 100);
    });

    $(window).ready(function() {
        $('.swiper-notification').hide();
    })

    $(window).ready(function() {
        if ($(".birthdayBannerSlider .swiper-slide").length <= 1) {
            $('.birthdayBannerSliderPagination').hide();
        }

        var breakTimeTable = $(".break_timing_inner tbody").find("td");
        if (breakTimeTable.hasClass('sec_nobreak')){
            $(".break_timing_inner tbody").css({"height":"auto", "max-height":"unset"});
        }
    })

    $(document).on('click', function(e) {
        if ($(e.target).closest('#helpPopup, .button.btn_help').length === 0) {
            $('#popup1').hide();
            $('body').css('overflow-y','auto');
        }
    });
    $('body').on('click', '.btn_help', function() {
        $('#popup1').css('display','flex');
    })

    $("#modal2").on("hidden.bs.modal", function () {
        $('video')[0].pause()
    });
      // help Popup starts
      $(document).ready(function() {
        $('.alertMessage').click(function() {
            $('.alertMessageContent').css('display','flex');
            $('.alertMessage').css('background', '#000');
            $('.alertMessage').css('color', '#fff');
            $('.alertMessage svg').css('fill', '#fff');
            $('.helpVideo svg').css('fill', '#373857');
            $('.help_wrpr').css('display','none');
            $('.helpVideo').css('background','#fff');
            $('.helpVideo').css('color', '#575D78');
        });
        $('.helpVideo').click(function() {
            $('.helpVideo').css('background', '#000');
            $('.helpVideo svg').css('fill', '#fff');
            $('.alertMessage').css('color', '#575D78');
            $('.helpVideo').css('color', '#fff');
            $('.alertMessage svg').css('fill', '#373857');
            $('.alertMessage').css('background','#fff');
            $('.alertMessageContent').css('display','none');
            $('.help_wrpr').css('display','flex');
        });
    });
        // help popup ends

    $('.aprisalClickmoreBtn').click(function(){
        let url = $(this).data('url');
        window.open(url);
    });
    

</script>
@endsection
