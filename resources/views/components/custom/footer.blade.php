<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/shepherd.js/dist/css/shepherd.css" />

<style>

.shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tourScreen.shepherd-theme-arrows.shepherd-enabled
{
    background: #000;
    padding: 1rem !important;
    border-radius: 1rem;
    z-index: 4;
}
.shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tourScreen.shepherd-theme-arrows.shepherd-enabled header.shepherd-header{
    background: #000 !important;
    padding: 0 0 .3rem !important;
}

.shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tourScreen.appsScreen.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow:before{
    box-shadow: -1px -1px 0px rgb(255 255 255 / 73%);
    background: #000 !important;
}

.shepherd-content .shepherd-footer .shepherd-button {
    color: #000000 !important;
    background: #ffffff !important;
}

.shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.shepherd-theme-arrows.shepherd-enabled header.shepherd-header h3.shepherd-title,
.shepherd-has-title .shepherd-content .shepherd-cancel-icon, .shepherd-text{
    color:#fff !important; 
    padding: 0 !important;
}

.shepherd-footer{
    padding: 0;
}

div.shepherd-text p.tour_des {
    font-size: .9rem;
    color: #d1d5db;
    margin-bottom: 1rem !important;
}

.shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.shepherd-theme-arrows.shepherd-enabled header.shepherd-header h3.shepherd-title {
    font-size: 1.2rem;
    font-weight: 600;
}
.shepherd-text h6.tour_detail {
    background: #374151;
    padding: .5rem 1rem;
    border-radius: 6px;
    border: 1px solid #4b5563;
    line-height: 1.8;
    font-weight: 400;
}
    /* .shepherd-has-title .shepherd-content .shepherd-header, */
    .shepherd-element.shepherd-has-title[data-popper-placement^=bottom]>.shepherd-arrow:before {
        background: #000 !important;
    }

    .shepherd-footer .shepherd-button {
        color: #fff !important;
        background: #000 !important;
    }

    /* TOUR FIRST CSS  */
    .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-openMenu.shepherd-theme-arrows.shepherd-enabled {
        left: 16rem !important;
        top: 79% !important;
    }

    .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-openMenu.shepherd-theme-arrows.shepherd-enabled{
        top: 76% !important;
    }

    .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-1.tour-step-2.shepherd-theme-arrows.shepherd-enabled {
        left: 16rem !important;
        top: 73% !important;
    }

    .shepherd-element[data-popper-placement^=top]>.shepherd-arrow {
        bottom: 61px;
        left: -.5rem !important;
    }

    .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-1.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow:before,
    .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-openMenu.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow:before {
        background: #000;
    }

    .shepherd-has-title .shepherd-content .shepherd-header,
    .shepherd-element.shepherd-has-title[data-popper-placement^=bottom]>.shepherd-arrow:before {
        background: #000 !important;
    }

    .shepherd-footer .shepherd-button {
        color: #fff !important;
        background: #000 !important;
    }

    @media (max-width: 800px) {

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-1.tour-step-2.shepherd-theme-arrows.shepherd-enabled {
            left: 1rem !important;
            top: 60% !important;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-1.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow:before {
            display: none;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-openMenu.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow:before {
            left: .7rem;
            top: .2rem;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-1.shepherd-theme-arrows.shepherd-enabled {
            left: 0 !important;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-openmenu.shepherd-theme-arrows.shepherd-enabled {
            left: 1rem !important;
            top: 5.3rem !important;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tour-step-openMenu.shepherd-theme-arrows.shepherd-enabled {
            left: .5rem !important;
            top: 5.3rem !important;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tourScreen.shepherd-theme-arrows.shepherd-enabled{
            max-width: 344px !important;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tourScreen.appsScreen.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow{
            bottom: -7px;
            left: 10rem !important;
        }

        .shepherd-has-cancel-icon.shepherd-has-title.shepherd-element.tourScreen.appsScreen.shepherd-theme-arrows.shepherd-enabled .shepherd-arrow:before {
            box-shadow: 1px 1px 0px rgb(255 255 255 / 73%);
        }
    }
</style>

<div class="cpy_rights_footer">
    &copy; {{date('Y')}}. All Rights Reserved. Created by <a href="https://goshhr.com" target="_blank">GoshHr</a>
</div>

<style>
    .cpy_rights_footer {
        padding: 8px 30px;
    }

    @media(max-width:1023px) {
        .cpy_rights_footer {
            padding: 8px 10px;
            font-size: 12px;
        }
    }

    @media(max-width:360px) {
        .cpy_rights_footer {
            padding: 8px;
            font-size: 10px;
        }
    }
</style>