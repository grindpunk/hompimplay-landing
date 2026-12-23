<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo" style="justify-content: space-around;">
        <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo text-center">
                <img class="logo-light" src="{{url('assets')}}/home/logo-color.png" alt="Hompimplay" style="width: 60%;">
            </span>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        @if(Auth::check() && Auth::user()->account_type == 1)
            <!-- Admin Menu -->
            <li class="menu-item {{ request()->is('admin-dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="menu-link">
                    <i class="menu-icon icon-base ti tabler-shield-lock"></i>
                    <div data-i18n="Admin Dashboard">Admin Dashboard</div>
                </a>
            </li>
        @else
            <!-- Member/Affiliator Menu -->
            <li class="menu-item {{ request()->is('member') ? 'active' : '' }}">
                <a href="{{ url('member') }}" class="menu-link">
                    <i class="menu-icon icon-base ti tabler-layout-sidebar"></i>
                    <div data-i18n="Dashboards">Dashboards</div>
                </a>
            </li>
        @endif
        <li class="menu-item {{ request()->is('user-settings') ? 'active' : '' }}">
            <a href="{{ url('user-settings') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-settings"></i>
                <div data-i18n="Settings">Settings</div>
            </a>
        </li>
    </ul>
</aside>

<div class="menu-mobile-toggler d-xl-none rounded-1">
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
        <i class="ti tabler-menu icon-base"></i>
        <i class="ti tabler-chevron-right icon-base"></i>
    </a>
</div>