<link rel="stylesheet" href="{{ asset('assets/css/notification.css') }}">
<div class="sw-header-container_comHeader">
    <div class="header_menu">
        <button class="side_bar">
            <img src="{{ asset('/images/side_bar.svg') }}" alt="">
        </button>

        <div class="authNoti">
            <div class="profileImagUser">
                <img 
                    id="btn_profile" 
                    class="profile" 
                    src="{{ asset('images/user.png') }}"
                >
            </div>
        </div>
    </div>
    <div class="profile_popup" style="display:none">
        <div class="employee_section">
            <div class="row">
                <div class="profileImagUser">
                    <img 
                        id="btn_profile" 
                        class="profile" 
                        src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" 
                    >
                </div>
                <p style="padding:0.5rem;">{{ auth()->user()->name }}</p>
            </div>
            
        </div>

        <div class="profile_controls">

            <div class="view_profile">
                <a href="{{ route('profile.show') }}">
                    <button>
                        <img src="{{ asset('/images/dashboard/view_profile.svg') }}" alt="">
                    </button>
                    <p>View Profile</p>
                </a>
            </div>
            <div class="view_profile">
                <form method="post" action="/logout">
                    @csrf
                    <button type="submit">
                        <img src="{{ asset('/images/dashboard/sign_out.svg' ) }} " alt="">
                        <p>Sign Out</p>
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>

<style>
    .error {
        color: #ef0909 !important;
    }
</style>

<script>
    var body = $("body");
    var profile_icon = $("#btn_profile");
    var profile_section = $(".profile_popup");
    var isProfileSectionVisible = false;

    profile_icon.click(function () {
        if (isProfileSectionVisible) {
            profile_section.fadeOut("150");
            isProfileSectionVisible = false;
        } else {
            profile_section.fadeIn("150");
            isProfileSectionVisible = true;
        }
    });

    $(document).mouseup(function (e) {
        // Close the opened profile section when clicking outside
        if (
            !profile_section.is(e.target) &&
            !profile_icon.is(e.target) &&
            profile_section.has(e.target).length === 0
        ) {
            profile_section.fadeOut("150");
            isProfileSectionVisible = false;
        }
    });

    const $notificationBell = $(".notification_icon");
    const $notificationPopup = $(".notificationSmallDrop");

    $notificationBell.on("click", function () {
        if ($notificationPopup.is(":hidden")) {
            $("body, .sw-layout-content").addClass("modal-open");
            $(".notification_icon").addClass("notification_icon_actived");
            $(".notification_icon svg").css("fill", "#fff");
            $notificationPopup.show();
        } else {
            $("body, .sw-layout-content").removeClass("modal-open");
            $(".notification_icon").removeClass("notification_icon_actived");
            $(".notification_icon svg").css("fill", "#000");
            $notificationPopup.hide();
        }
    });

    $(document).on("click", function (e) {
        if (!$(e.target).closest(".notification_icon, .notificationSmallDrop").length) {
            $(".notificationSmallDrop").hide();
            $("body, .sw-layout-content").removeClass("modal-open");
            $(".notification_icon").removeClass("notification_icon_actived");
            $(".notification_icon svg").css("fill", "#000");
        }
    });
</script>