<li class="nav-item">
    <a href="{{ route('apps.manage') }}" id="manageApps" class="cls_tmp manageApps {{ request()->is('apps-manage') ? 'nav-sub-link-act' : '' }}">
        <img class="db_pic" src="/images/dashboard/Manage-Apps.png" alt="">
        <label class="nav-sub-link">Manage Apps</label>
    </a>
</li>

@php
    $installApp = app(\App\Services\UserService::class)->installedApp();
@endphp

@if(in_array(5, $installApp ?? []))
    <li class="nav-item">
        <a href="{{ route('apps.ledger.book.index', ['app_id' => 5]) }}" 
           class="cls_tmp {{ request()->is('apps/ledger/*') ? 'nav-sub-link-act' : '' }}">
            <img class="db_pic" src="/images/dashboard/expense-tracker-icon.png" alt="">
            <label class="nav-sub-link">Expense Tracker</label>
        </a>
    </li>
@endif
