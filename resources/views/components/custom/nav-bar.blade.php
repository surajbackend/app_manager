<style>
    .stat_img img {
        width: 23px;
    }

    .New_tag {
        background-color: red;
        font-size: 8px;
        color: #fff;
        padding: 0px 8px;
        font-weight: 700;
        border-radius: 10px;
    }
</style>



<div style="height:100%">
    <div class="sidebar_nb">
        <div class="into">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="16" viewBox="0 0 15 16" fill="none">
                <path
                    d="M15 2.01071L13.4893 0.5L7.5 6.48929L1.51071 0.5L0 2.01071L5.98929 8L0 13.9893L1.51071 15.5L7.5 9.51071L13.4893 15.5L15 13.9893L9.01071 8L15 2.01071Z"
                    fill="#eee" />
            </svg>
        </div>
        <div class="sidebar-header_nb">    
            <a class="logo_lnk" href="{{ route('dashboard') }}">                
                <img class="sidebar-logo" src="https://hrmsapp.s3.ap-south-1.amazonaws.com/company_logos/Avantai%20Fintech/fav%20icon/avantai-01.svg">
            </a>
        </div>

        <div id="dpSidebarBody" class="sidebar-body ps">
            <ul class="nav nav-sidebar_nb">
                @include('components.custom.menus.dashboard')

                @include('components.custom.menus.manage_apps')
            </ul>
            <div class="ps__rail-x" style="left: 0px; top: 0px;">
                <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps__rail-y" style="top: 0px; right: 0px;">
                <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
            </div>
        </div>
    </div>
</div>