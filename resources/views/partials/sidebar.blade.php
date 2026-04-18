<?php
$ids = \App\Models\RoleDetails::select('access')
    ->where('role_id', Auth::user()->role_id)
    ->first();
$menu_ids = json_decode($ids['access']);

$policy_menus = \App\Models\Policies::select('policy_name', 'policy_key', 'policy_route')->where('status', 1)->get();

//echo "<pre>";
//print_r($menu_ids);

$project_review_access = 0;
$user_dept_id = Auth::user()->department_id;
$dept_reporting = \App\Models\Departments::where('id', Auth::user()->department_id)->pluck('reporting_to');

if ($dept_reporting[0] == 15) {
    $project_review_access = 1;
}

?>
<?php $site_data = App\Models\SiteSettings::get()->toArray();
$site_data = array_column($site_data, 'site_value', 'site_key');
$site_data['site_logo'];
?>
<?php
$user_count = App\Models\TicketComments::where('admin_comment', 0)->count();
// $id = App\Models\Tickets::where('user_id', Auth::user()->id)->pluck('id')->first();
$admin_count = App\Models\TicketComments::join('tickets', 'tickets.id', '=', 'ticket_comments.ticket_id')
    ->where('tickets.user_id', Auth::user()->id)
    ->where('read_status', 0)
    ->count();
?>

<div class="sidebar-header">
    <!-- <a href="{{ url($site_data['site_logo']) }}" class="sidebar-logo"><span></span></a> -->
    <a class="logo_lnk" href="{{ route('dashboard') }}">
        <img class="sidebar-logo" src="{{ url($site_data['site_logo']) }}" style="margin: auto;width:64px;height:64px;">
    </a>
</div><!-- sidebar-header -->
<div id="dpSidebarBody" class="sidebar-body" style="background-color:#1c2224;">
    <ul class="nav nav-sidebar">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link"><i data-feather="aperture"></i>Dashboard</a>
        </li>
        @if (isset($menu_ids) && in_array('DEP', $menu_ids))
        <li class="nav-item">
            <a href="{{ route('department.list') }}" class="nav-link"><i data-feather="airplay"></i>Department</a>
        </li>
        @endif

        @if ((isset($menu_ids) && in_array('LOG', $menu_ids)) ||
        in_array('LOG-LH', $menu_ids) ||
        in_array('LOG-LD', $menu_ids))
        <li class="nav-item {{ request()->is('entry', 'entry/dailypermission*', 'entry/logHistory*', 'entry/list*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="clock"></i> Log Time </a>
            <nav class="nav nav-sub">
                @if (in_array('LOG-LH', $menu_ids))
                @if (in_array(auth()->user()->role_id, ['EMP']))
                <a href="{{ route('entry.breakHistory') }}" class="nav-sub-link {{ request()->is('entry/breakHistory') ? 'active' : '' }}">
                    Break
                    Timing
                </a>
                @else
                <a href="{{ route('entry.logHistory') }}" class="nav-sub-link {{ request()->is('entry/logHistory*') ? 'active' : '' }}">
                    Employee
                    Log
                    Timing
                </a>
                @endif
                @endif @if (in_array('LOG-LD', $menu_ids))
                <a href="{{ route('entry.list') }}" class="nav-sub-link {{ request()->is('entry/list') ? 'active' : '' }}">Daily Login
                    Time</a>
                @endif
                @if (in_array('DP', $menu_ids) || auth()->user()->role_id === 'SA')
                <a href="{{ route('entry.dailypermission') }}/0" class='nav-sub-link {{ Str::contains(request()->url(), 'entry/dailypermission') ? 'active' : '' }}'>Daily
                    Permission
                    List</a>
                @endif
                @if (in_array('LOG-IMLD', $menu_ids))
                <a href="{{ route('import.importLog') }}" class="nav-sub-link {{ request()->is('entry/importLog') ? 'active' : '' }}">Import
                    Login Time</a>
                @endif
            </nav>
        </li>
        @endif



        @if (Config::get('app.links_func') == 1)
        @if (in_array(Auth::user()->department_id,config('app.core_dept')) && in_array(Auth::user()->role_id,['TR','TL','HOD','DRE','PR']))
        <li class="nav-item">
            <a href="{{ route('link_index') }}" class="nav-link"><i data-feather="link"></i>Link</a>
        </li>
        @endif
        @endif

        @if (isset($menu_ids) &&
        (in_array('CB', $menu_ids) || in_array('CB-A', $menu_ids) || in_array('CB-L', $menu_ids)))
        <li class="nav-item {{ request()->is('cabinbook', 'cabinbook/add*', 'cabinbook/list*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="book"></i> Cabin Book </a>
            <nav class="nav nav-sub">
                @if (in_array('CB-A', $menu_ids))
                <a href="{{ route('cabinbook.create') }}" class="nav-sub-link {{ request()->is('cabinbook/add*') ? 'active' : '' }}">Book Cabin</a>
                @endif
                @if (in_array('CB-L', $menu_ids))
                <a href="{{ route('cabinbook.list') }}" class="nav-sub-link {{ request()->is('cabinbook/list') ? 'active' : '' }}">Cabin Book
                    List</a>
                @endif
                @if (Auth()->user()->role_id == 'SA')
                <a href="{{ route('cabin.list') }}" class="nav-sub-link {{ request()->is('cabin/list') ? 'active' : '' }}">Cabin List</a>
                @endif
            </nav>
        </li>
        @endif



        @if ($project_review_access == 1 && isset($menu_ids) && (in_array('PV', $menu_ids) || in_array('PV-A', $menu_ids)))
        <li class="nav-item {{ request()->is('projectreview', 'projectreview/create*', 'projectreview/list*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="book"></i> Project Review </a>
            <nav class="nav nav-sub">
                <!-- @if (in_array('PV-A', $menu_ids))
<a href="{{ route('projectreview.create') }}" class="nav-sub-link {{ request()->is('projectreview/add*') ? 'active' : '' }}">Add ProjectReview</a>
@endif -->
                @if (in_array('PV', $menu_ids))
                <a href="{{ route('projectreview.list') }}" class="nav-sub-link {{ request()->is('projectreview/list') ? 'active' : '' }}">Project
                    Review
                    List</a>
                @endif
                @if (in_array('PV-A', $menu_ids))
                <a href="{{ route('projectreview.create') }}" class="nav-sub-link {{ request()->is('projectreview/create') ? 'active' : '' }}">Add
                    Project
                    Review</a>
                @endif
            </nav>
        </li>
        @endif
        <!-- @if (isset($menu_ids) && (in_array('PV', $menu_ids) || in_array('PV-A', $menu_ids)))
<li class="nav-item {{ request()->is('projectreview', 'projectreview/create*', 'projectreview/list*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="book"></i>Daily Permission</a>
            <nav class="nav nav-sub">
             @if (in_array('PV', $menu_ids))
<a href="{{ route('dailypermission.list') }}" class="nav-sub-link {{ request()->is('dailypermission/list') ? 'active' : '' }}">Daily Permission List</a>
@endif
             @if (in_array('PV-A', $menu_ids))
<a href="{{ route('dailypermission.create') }}" class="nav-sub-link {{ request()->is('dailypermission/create') ? 'active' : '' }}">Daily Permission Add</a>
@endif
            </nav>
          </li>
@endif -->
        @if (isset($menu_ids) &&
        (in_array('EMP', $menu_ids) || in_array('EMP-CF', $menu_ids) || in_array('EMP-L', $menu_ids)))
        <li class="nav-item {{ request()->is('employee', 'employee/add*', 'employee/project*', 'employee/edit*', 'employee/profile*', 'employee/gadgets*', 'employee/reporting*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="users"></i> Employee </a>
            <nav class="nav nav-sub">
                @if (in_array('EMP-CF', $menu_ids))
                <a href="{{ route('user_credential_form') }}" class="nav-sub-link {{ request()->is('employee/add*') ? 'active' : '' }}">Add
                    Employee</a>
                @endif
                @if (in_array('EMP-L', $menu_ids))
                <a href="{{ route('employee.index') }}" class="nav-sub-link {{ request()->is('employee') ? 'active' : '' }}">Employee List</a>
                @endif
                @if (in_array('RPT', $menu_ids))
                <a href="{{ route('employee.reporting') }}" class="nav-sub-link {{ request()->is('employee/reporting*') ? 'active' : '' }}">Reporting
                    List</a>
                @endif

            </nav>
        </li>
        @endif



        @if ((isset($menu_ids) &&
        (in_array('TS', $menu_ids) || in_array('TS-RL', $menu_ids) || in_array('TS-MS', $menu_ids))) ||
        in_array('TS-OT', $menu_ids))
        <li class="nav-item {{ request()->is('timesheet*', 'timesheet/requestList*', 'timesheet/timesheetList', 'timesheet.missTimesheet*', 'listOvertime*') ? 'show' : '' }} ">
            <a href="" class="nav-link with-sub"><i data-feather="calendar"></i>Time Sheet</a>
            <nav class="nav nav-sub">
                @if (in_array('TS', $menu_ids))
                <a href="{{ route('timesheet.index') }}" class="nav-sub-link {{ request()->is('timesheet') ? 'active' : '' }}">Enter Time
                    Sheet</a>
                @endif
                @if (in_array('TS-RL', $menu_ids))
                <a href="{{ route('timesheet.requestList', 1) }}" class="nav-sub-link {{ (request()->is('timesheet/requestList/*') or request()->is('timesheet/viewTimeSheet/*')) ? 'active' : '' }}">Request
                    List</a>
                @endif
                @if (in_array('TS-MS', $menu_ids))
                <a href="{{ route('timesheet.missTimesheet') }}" class="nav-sub-link {{ request()->is('timesheet.missTimesheet') ? 'active' : '' }}">Missed
                    Timesheet</a>
                @endif
                @if (in_array('TS-OT', $menu_ids))
                <a href="{{ route('listOvertime') }}" class="nav-sub-link {{ request()->is('listOvertime') ? 'active' : '' }}">Over
                    Time</a>
                @endif
                @if (in_array('TS-TL', $menu_ids))
                <a href="{{ route('timesheet.timesheetList') }}" class="nav-sub-link {{ request()->is('timesheet.timesheetList') ? 'active' : '' }}">Timesheet
                    List</a>
                @endif
                <a href="{{ route('workingHours.index') }}" class="nav-sub-link {{ request()->is('workingHours.index') ? 'active' : '' }}">Daily Work
                    Timing</a>
            </nav>
        </li>
        @endif



        @if (in_array('PR', $menu_ids))
        <li class="nav-item {{ request()->is('project/*', 'project/edit*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="monitor"></i>Projects</a>
            <nav class="nav nav-sub">
                <a href="{{ route('project.index') }}" class="nav-sub-link {{ request()->is('project*') ? 'active' : '' }}">Project List</a>
            </nav>
        </li>
        @endif


        @if (in_array('PF', $menu_ids))
        <li class="nav-item {{ request()->is('pemfiles', 'pemfiles/add*', 'pemfiles/index*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="file"></i> PemFiles </a>
            <nav class="nav nav-sub">
                <a href="{{ route('pem_files_form') }}" class="nav-sub-link {{ request()->is('pemfiles/add*') ? 'active' : '' }}">Add PemFiles</a>
                <a href="{{ route('pemfiles.index') }}" class="nav-sub-link {{ request()->is('pemfiles/index*') ? 'active' : '' }}">PemFiles
                    List</a>
            </nav>
        </li>
        @endif



        @php
        $departList = App\Repositories\DepartmentsRepo::departmentIdByUser([15]);
        @endphp

        @if (Config::get('app.hikereview_func') == 1)
        @if (in_Array(Auth::User()->department_id, $departList) || in_Array(Auth()->user()->role_id, ['SA']))
        @if (isset($menu_ids) && in_array('HR-V', $menu_ids))
        <li class="nav-item {{ request()->is('hikereview', 'hikereview/save', 'hikereview/list', 'hikereview/edit', 'hikereview/update') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="file"></i> Hike Review </a>
            <nav class="nav nav-sub">
                @if (in_array('HR-V', $menu_ids))
                <a href="{{ route('hikereview.list') }}" class="nav-sub-link {{ request()->is('hikereview/list*') ? 'active' : '' }}">Hike
                    Review List</a>
                @endif
            </nav>
        </li>
        @endif
        @endif
        @endif


        @if (config::get('app.feedback_func') == 1)
        @if (in_Array(Auth::User()->department_id, $departList) || in_Array(Auth()->user()->role_id, ['SA']))
        @if (isset($menu_ids) &&
        (in_array('FD', $menu_ids) ||
        in_array('FD-RL', $menu_ids) ||
        in_array('FD-L', $menu_ids) ||
        in_array('FD-V', $menu_ids)))
        <li class="nav-item ">
            <a href="" class="nav-link with-sub"><i data-feather="edit"></i>Feedback</a>
            <nav class="nav nav-sub">
                @if (in_array('FD-L', $menu_ids))
                <a href="{{ route('feedback_view') }}" class="nav-sub-link">Feedback List</a>
                @endif
                @if (in_array('FD-RL', $menu_ids))
                <a href="{{ route('feedback.requestList') }}" class="nav-sub-link">Request List</a>
                @endif
                @if (in_array('FD-MIS', $menu_ids))
                <a href="{{ route('feedback.missedFeedback') }}" class="nav-sub-link">Missed
                    Feedback</a>
                @endif
                @endif
                @endif
                @endif
            </nav>
        </li>

        @if (isset($menu_ids) &&
        (in_array('LV', $menu_ids) ||
        in_array('LV-A', $menu_ids) ||
        in_array('LV-L', $menu_ids) ||
        in_array('L-REQ', $menu_ids) ||
        in_array('IM-LL', $menu_ids)))
        <li class="nav-item {{ request()->is('leave/index', 'leave/leave*', 'leave/list*', 'leave/requestlist*', 'holiday*', 'leave/holiday*', 'import/importLeaveform*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="file-text"></i>Leave</a>
            <nav class="nav nav-sub">
                @if (in_array('LV-A', $menu_ids))
                <a href="{{ route('leave.index') }}" class="nav-sub-link {{ request()->is('leave/index') ? 'active' : '' }}">Apply Leave </a>
                @endif
                @if (in_array('LV-L', $menu_ids))
                <a href="{{ route('leave.list') }}" class="nav-sub-link {{ request()->is('leave/list*') ? 'active' : '' }}">Leave List </a>
                @endif
                @if (Config::get('app.permission_func') == 1)
                @if (in_array('LV-PM', $menu_ids))
                <a href="{{ route('permissions.index') }}" class="nav-sub-link {{ request()->is('permission/index*') ? 'active' : '' }}">Apply
                    Permission</a>
                @endif
                @if (in_array('PM-L', $menu_ids))
                <a href="{{ route('permissions.list') }}" class="nav-sub-link {{ request()->is('permission/list*') ? 'active' : '' }}">Permission
                    List</a>
                @endif
                @if (in_array('PM-RL', $menu_ids))
                <a href="{{ route('permissions.requestlist', [0]) }}" class="nav-sub-link {{ request()->is('permission/requestlist*') ? 'active' : '' }}">Permission
                    Request List</a>
                @endif
                @endif
                @if (in_array('L-REQ', $menu_ids))
                <a href="{{ route('leave.requestlist', [0]) }}" class="nav-sub-link {{ request()->is('leave/requestlist*') ? 'active' : '' }} ">Leave
                    Request
                    List</a>
                @endif
                @if (in_array('HL', $menu_ids))
                <a href="{{ route('holiday.list') }}" class="nav-sub-link {{ request()->is('holiday*') ? 'active' : '' }}">Holiday </a>
                @endif

                @if (in_array('IM-LL', $menu_ids))
                <a href="{{ route('import.importLeaveform') }}" class="nav-sub-link {{ request()->is('import/importLeaveform*') ? 'active' : '' }}">Import
                    leave
                    list </a>
                @endif
            </nav>
        </li>
        @endif




        @if (isset($menu_ids) && (in_array('PY-E', $menu_ids) || in_array('PY-L', $menu_ids)))
        <li class="nav-item {{ request()->is('policy/leaveType*', 'policy/editLeaveType*', 'policy/appraisalPolicy', 'policy/medical', 'policy/accommodation', 'policy/editHrPolicy*', 'policy/editHolidayPolicy*', 'policy/hrPolicy*', 'policy/holidayPolicy*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="edit"></i>Policy</a>
            <nav class="nav nav-sub">
                @if (in_array('PY-E', $menu_ids))
                <a href="{{ route('policy.leaveType') }}" class="nav-sub-link {{ request()->is('policy/leaveType*', 'policy/editLeaveType*') ? 'active' : '' }}">Leave
                    Type </a>
                @endif
                @if (in_array('PY-L', $menu_ids))
                <!--<a href="{{ route('policy.hrPolicy') }}"
                            class="nav-sub-link {{ request()->is('policy/hrPolicy*', 'policy/editHrPolicy*') ? 'active' : '' }}">HR
                            policy </a>-->

                @foreach($policy_menus as $pl_key => $pl_value)
                <a href="{{ route($pl_value['policy_route']) }}" class="nav-sub-link">{{ $pl_value['policy_name'] }}</a>
                @endforeach

                @endif
            </nav>
        </li>
        @endif


        @if (isset($menu_ids) && in_array('BN', $menu_ids))
        <li class="nav-item {{ request()->is('banner/create*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="image"></i>Banner</a>
            <nav class="nav nav-sub">
                <a href="{{ route('banner.create') }}" class="nav-sub-link {{ request()->is('banner/create*') ? 'active' : '' }}">Banner images</a>
            </nav>
        </li>
        @endif

        @if (isset($menu_ids) && in_array('RL', $menu_ids))
        <li class="nav-item {{ request()->is('menu*', 'menu/access*', 'role*', 'role/index*', 'role/edit*', 'menu/create*', 'menu/edit*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="check-square"></i>Roles</a>
            <nav class="nav nav-sub">
                <a href="{{ route('role.index') }}" class="nav-sub-link {{ request()->is('role*') ? 'active' : '' }} ">Roles</a>
                <a href="{{ route('role_access') }}" class="nav-sub-link {{ request()->is('menu*') ? 'active' : '' }}">Access</a>
            </nav>
        </li>
        @endif

        @if (isset($menu_ids) && in_array('SUG', $menu_ids))
        <li>
            <a href="{{ route('suggestionlist') }}" class="nav-link {{ request()->is('/suggestions*') ? 'active' : '' }}"> <i data-feather="file"></i>
                Suggestion </a>
        </li>
        @endif


        @if (isset($menu_ids) && in_array('ST', $menu_ids))
        <li class="nav-item {{ request()->is('setting/create*') ? 'show' : '' }}">
            <a href="" class="nav-link with-sub"><i data-feather="settings"></i>Settings</a>
            <nav class="nav nav-sub">
                <a href="{{ route('site_setting.create') }}" class="nav-sub-link {{ request()->is('setting/create*') ? 'active' : '' }}">Site
                    Settings</a>
            </nav>
        </li>
        @endif

        @if (Auth()->user()->role_id == 'SA')
        @if ($user_count > 0)
        <li class="nav-item">
            <a href="{{ route('ticket.list') }}" class="nav-link rais_ticket">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path d="M480 128v208c0 97.05-78.95 176-176 176h-37.72c-53.42 0-103.7-20.8-141.4-58.58l-113.1-113.1C3.906 332.5 0 322.2 0 312C0 290.7 17.15 272 40 272c10.23 0 20.47 3.906 28.28 11.72L128 343.4V64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176C192.1 248.8 199.2 256 208 256s16.07-7.164 16.07-16L224 32c0-17.67 14.33-32 32-32s32 14.33 32 32l.0484 208c0 8.836 7.111 16 15.95 16S320 248.8 320 240L320 64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176c0 8.836 7.091 16 15.93 16S416 248.8 416 240V128c0-17.67 14.33-32 32-32S480 110.3 480 128z" />
                </svg>
                Raise Ticket
                <div class="msg_count_wrapp">
                    <span class="msg_count">{{ $user_count }}</span>
                    <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 458 458" style="enable-background:new 0 0 458 458;" xml:space="preserve">
                        <path d="M428,41.534H30c-16.569,0-30,13.431-30,30v252c0,16.568,13.432,30,30,30h132.1l43.942,52.243
                c5.7,6.777,14.103,10.69,22.959,10.69c8.856,0,17.258-3.912,22.959-10.69l43.942-52.243H428c16.568,0,30-13.432,30-30v-252
                C458,54.965,444.568,41.534,428,41.534z M323.916,281.534H82.854c-8.284,0-15-6.716-15-15s6.716-15,15-15h241.062
                c8.284,0,15,6.716,15,15S332.2,281.534,323.916,281.534z M67.854,198.755c0-8.284,6.716-15,15-15h185.103c8.284,0,15,6.716,15,15
                s-6.716,15-15,15H82.854C74.57,213.755,67.854,207.039,67.854,198.755z M375.146,145.974H82.854c-8.284,0-15-6.716-15-15
                s6.716-15,15-15h292.291c8.284,0,15,6.716,15,15C390.146,139.258,383.43,145.974,375.146,145.974z" />
                    </svg>
                </div>
            </a>
        </li>
        @else
        <li class="nav-item">
            <a href="{{ route('ticket.list') }}" class="nav-link raise_ticket"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path d="M480 128v208c0 97.05-78.95 176-176 176h-37.72c-53.42 0-103.7-20.8-141.4-58.58l-113.1-113.1C3.906 332.5 0 322.2 0 312C0 290.7 17.15 272 40 272c10.23 0 20.47 3.906 28.28 11.72L128 343.4V64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176C192.1 248.8 199.2 256 208 256s16.07-7.164 16.07-16L224 32c0-17.67 14.33-32 32-32s32 14.33 32 32l.0484 208c0 8.836 7.111 16 15.95 16S320 248.8 320 240L320 64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176c0 8.836 7.091 16 15.93 16S416 248.8 416 240V128c0-17.67 14.33-32 32-32S480 110.3 480 128z" />
                </svg>Raise Ticket</a>
        </li>
        @endif
        @endif



        @if (Auth()->user()->role_id != 'SA')
        @if ($admin_count > 0)
        <li class="nav-item">
            <a href="{{ route('ticket.list') }}" class="nav-link rais_ticket">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path d="M480 128v208c0 97.05-78.95 176-176 176h-37.72c-53.42 0-103.7-20.8-141.4-58.58l-113.1-113.1C3.906 332.5 0 322.2 0 312C0 290.7 17.15 272 40 272c10.23 0 20.47 3.906 28.28 11.72L128 343.4V64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176C192.1 248.8 199.2 256 208 256s16.07-7.164 16.07-16L224 32c0-17.67 14.33-32 32-32s32 14.33 32 32l.0484 208c0 8.836 7.111 16 15.95 16S320 248.8 320 240L320 64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176c0 8.836 7.091 16 15.93 16S416 248.8 416 240V128c0-17.67 14.33-32 32-32S480 110.3 480 128z" />
                </svg>
                Raise Ticket
                <div class="msg_count_wrapp">
                    <span class="msg_count">{{ $admin_count }}</span>
                    <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 458 458" style="enable-background:new 0 0 458 458;" xml:space="preserve">
                        <path d="M428,41.534H30c-16.569,0-30,13.431-30,30v252c0,16.568,13.432,30,30,30h132.1l43.942,52.243
                c5.7,6.777,14.103,10.69,22.959,10.69c8.856,0,17.258-3.912,22.959-10.69l43.942-52.243H428c16.568,0,30-13.432,30-30v-252
                C458,54.965,444.568,41.534,428,41.534z M323.916,281.534H82.854c-8.284,0-15-6.716-15-15s6.716-15,15-15h241.062
                c8.284,0,15,6.716,15,15S332.2,281.534,323.916,281.534z M67.854,198.755c0-8.284,6.716-15,15-15h185.103c8.284,0,15,6.716,15,15
                s-6.716,15-15,15H82.854C74.57,213.755,67.854,207.039,67.854,198.755z M375.146,145.974H82.854c-8.284,0-15-6.716-15-15
                s6.716-15,15-15h292.291c8.284,0,15,6.716,15,15C390.146,139.258,383.43,145.974,375.146,145.974z" />
                    </svg>
                </div>
            </a>
        </li>
        @else
        <li class="nav-item">
            <a href="{{ route('ticket.list') }}" class="nav-link raise_ticket"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path d="M480 128v208c0 97.05-78.95 176-176 176h-37.72c-53.42 0-103.7-20.8-141.4-58.58l-113.1-113.1C3.906 332.5 0 322.2 0 312C0 290.7 17.15 272 40 272c10.23 0 20.47 3.906 28.28 11.72L128 343.4V64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176C192.1 248.8 199.2 256 208 256s16.07-7.164 16.07-16L224 32c0-17.67 14.33-32 32-32s32 14.33 32 32l.0484 208c0 8.836 7.111 16 15.95 16S320 248.8 320 240L320 64c0-17.67 14.33-32 32-32s32 14.33 32 32l.0729 176c0 8.836 7.091 16 15.93 16S416 248.8 416 240V128c0-17.67 14.33-32 32-32S480 110.3 480 128z" />
                </svg>Raise Ticket</a>
        </li>
        @endif
        @endif

    </ul>
</div><!-- sidebar-body -->