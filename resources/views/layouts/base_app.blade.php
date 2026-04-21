<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        (function() {
            if (performance.navigation.type == 2) {
                location.reload(true);
            }
        })();
    </script>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Meta -->
    <meta name="description" content="Mytimesheet is a team of creative, experienced, tough and open-minded people, passionate about everything digital. We're developers as fine as paint. Except we’re actually as sharp as warrior's knife in tech.">
    <meta name="author" content="Mytimesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/favicon.png') }}">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/loginTime/logintimeSec.css') }}">
    <link href="{{ asset('assets/lib/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/ionicons/css/ionicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/prismjs/themes/prism-tomorrow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/spectrum-colorpicker/spectrum.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap_v5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cassie.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
          integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
          crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/navbar.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/feedback.css') }}">
    <link href="{{ asset('assets/css/customize/custom-file.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/customize/common.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/customize/dropdown.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/customize/tooltip.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/air-datepicker@3.0.0/air-datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/newDatePicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/timePicker.css') }}">
    <link href="{{ asset('assets/css/customize/timepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- jQuery & Validation (loaded early) -->
    <script src="{{ asset('assets/lib/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/customize/custom-file.js') }}"></script>

    <!-- Vendor & Custom JS in head where required -->
    <script src="{{ asset('assets/js/dashboard-one.js') }}"></script>
    <script src="{{ asset('assets/js/customize/dropdown.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.0.0/air-datepicker.min.js"></script>
    <script src="/assets/js/timePickerCus.js"></script>
    <script src="{{ asset('assets/js/customize/timepicker.js') }}"></script>
    <style>
        /* Overlay */
        #comPopup {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        /* Hide properly */
        #comPopup[style*="display: none"] {
            display: none !important;
        }

        /* Popup Box */
        .cmnPopup {
            width: 520px !important;
            max-width: 90% !important;

            padding: 30px 25px !important;
            background: #f4f4f5 !important;

            border-radius: 16px !important;
            text-align: center;
            position: relative;

            box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
        }

        /* TITLE FIX (IMPORTANT) */
        .comPopupTitle {
            display: block !important;
            font-size: 20px !important;
            font-weight: 600 !important;
            color: #1f2937 !important;
            margin-bottom: 25px !important;
        }

        /* REMOVE EXTRA EMPTY SPACE */
        .timesheet-alert-content {
            font-size: 20px;
            font-weight: 500;
            color: #373857;
            padding-bottom: 2rem;
        }

        /* Button container */
        .btnsPop {
            display: flex;
            justify-content: center;
            gap: 16px;
        }

        /* Buttons */
        .btnsPop button {
            min-width: 130px;
            padding: 12px 18px;

            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;

            text-transform: capitalize !important;
            transition: 0.2s;
        }

        /* NO button */
        .noclikBtn {
            background: transparent !important;
            border: 1px solid #000 !important;
            color: #374151 !important;
        }

        .noclikBtn:hover {
            background: #ede9fe !important;
        }

        /* YES button */
        .yesclikBtn {
            background: #000 !important;
            color: #fff !important;
            border: none !important;
        }

        .yesclikBtn:hover {
            background: #111827 !important;
        }
        .popuClsIcon {
            display: none !important;
        }
        button.bg-white {
            background-color: #000 !important;
            color: #fff;
            border: 1px solid #ccc;
            padding: 10px 20px;
            border-radius: 6px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
    </style>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>

<body data-spy="scroll" data-target="#navSection" data-offset="100">

    <script>
        let popupHandler = {};
    </script>

    <div class="sidebar_wrapper">
        <div class="sw-nav-bar-container">
            @include('components.custom.nav-bar')
        </div>
    </div>

    <div class="sw-layout-content pl-2">
        <div class="sw-layout-header">
            @include('components.custom.header')
        </div>

        <div>
            @yield('content')
        </div>

        <div class="sw-layout-footer">
            @include('components.custom.footer')
        </div>

        <!-- Common Popup -->
        <div id="comPopup" style="display: none;">
            <div class="cmnPopup">
                <h2 class="comPopupTitle"></h2>
                <p class="timesheet-alert-content"></p>
                <div class="btnsPop">
                    <button class="timesheet-button noclikBtn btn-popup-close button-main transparent-btn" button-cancel>No</button>
                    <button class="timesheet-button yesclikBtn button-main" button-confirm>Yes</button>
                </div>
                <svg class="popuClsIcon popup-close" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z" fill="#000"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Scripts at the bottom -->
    <script src="{{ asset('assets/lib/jqueryui/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/lib/additional-methods.min.js') }}"></script>
    <script src="https://cdn.ckeditor.com/4.20.1/basic/ckeditor.js"></script>
    <script src="{{ asset('assets/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/lib/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/lib/js-cookie/js.cookie.js') }}"></script>
    <script src="{{ asset('assets/lib/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery.flot/jquery.flot.threshold.js') }}"></script>
    <script src="{{ asset('assets/lib/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('assets/lib/jqvmap/maps/jquery.vmap.world.js') }}"></script>
    <script src="{{ asset('assets/lib/jquery-steps/build/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('assets/lib/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ asset('assets/lib/prismjs/prism.js') }}"></script>
    <script src="{{ asset('assets/js/layout.js') }}"></script>
    <script src="{{ asset('assets/js/flot.sampledata.js') }}"></script>
    <script src="{{ asset('assets/js/vmap.sampledata.js') }}"></script>
    <script src="{{ asset('assets/lib/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/confirmation-popup.js') }}"></script>
    <script src="{{ asset('assets/js/pagination_responsive.js') }}"></script>

    <script>
        if (typeof toastr !== 'undefined') {
            toastr.options = {
                progressBar: true,
                preventDuplicates: true,
                timeOut: 3000,
                positionClass: "toast-top-right"
            };
        }

        // Toast notifications
        @if (session('toast_success'))
            toastr.success("{{ session('toast_success') }}");
        @endif
        
        @if (session('toast_error'))
            toastr.error("{{ session('toast_error') }}");
        @endif

        @if(session('login_success'))
            toastr.success("{{ session('login_success') }}");
        @endif

        // Search filter toggle
        let isToggleFilterSwitchActive = false;
        $("#toggleswitch").on("click", function(e) {
            isToggleFilterSwitchActive = !isToggleFilterSwitchActive;
            let filterSearchBar = $(".search_bar");
            let activeFilter = $(".active-filter");

            filterSearchBar.toggleClass('active-mode');
            $(".search-bar").toggleClass('active-mode');

            if (isToggleFilterSwitchActive) {
                $('.search-bar form :input').not('[name="reported_by"], [name="search"], [type="hidden"]').each(function() {
                    $(this).val('');
                });
            } else {
                activeFilter.hide();
            }
        });

        $('input[name="data"]').attr('autocomplete', 'off');

        // Custom Date Picker
        function customDatePicker(cls) {
            var mindate = new Date($('.' + cls).attr('min'));
            mindate.setDate(mindate.getDate());
            var maxdate = new Date($('.' + cls).attr('max'));
            maxdate.setDate(maxdate.getDate());

            new AirDatepicker('.' + cls, {
                locale: {
                    days: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                    daysShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                    daysMin: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
                    months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                    monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    today: 'Today',
                    clear: 'Clear',
                    dateFormat: 'yyyy-MM-dd',
                    timeFormat: 'hh:mm aa',
                    firstDay: 0
                },
                range: false,
                autoClose: true,
                minDate: mindate,
                maxDate: maxdate
            });
        }

        // Field validation helper
        function isFieldValid(html) {
            let name = html.attr('name');
            $('[name="' + name + '"]').valid();
        }
    </script>

</body>
</html>