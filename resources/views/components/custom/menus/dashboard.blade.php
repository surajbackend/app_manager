<li class="nav-item">
    <a href="{{ route('dashboard') }}" id="dashboard" class="cls_tmp dashboard {{ request()->is('dashboard') ? 'nav-sub-link-act' : '' }}">
        <img src="/images/dashboard/db_logo_.svg" alt="" class="img_notActive">
        <img src="/images/dashboard/db_logo_active.svg" alt="" class="img_Active">
        <label class="nav-sub-link">Dashboard</label>
    </a>
</li>