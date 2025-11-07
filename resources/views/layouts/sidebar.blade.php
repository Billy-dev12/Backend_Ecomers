<nav class="pcoded-navbar">
    <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
    <div class="pcoded-inner-navbar main-menu">
        <div class="">
            <div class="main-menu-header">
                <img class="img-80 img-radius" src="{{ asset('assets/images/avatar-4.jpg') }}" alt="User-Profile-Image">
                <div class="user-details">
                    <span id="more-details">Admin<i class="fa fa-caret-down"></i></span>
                </div>
            </div>

            <div class="main-menu-content">
                <ul>
                    <li class="more-details">
                        <a href="javascript:void(0)" onclick="logout()"><i class="ti-layout-sidebar-left"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- MAIN MENU -->
        <div class="pcoded-navigation-label" data-i18n="nav.category.navigation">ADMIN PANEL</div>
        <ul class="pcoded-item pcoded-left-item">
            <!-- Dashboard -->
            <li class="{{ Request::is('dashboard/admin') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                    <span class="pcoded-mtext">Dashboard</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
        </ul>

        <!-- USER MANAGEMENT -->
        <div class="pcoded-navigation-label">USER MANAGEMENT</div>
        <ul class="pcoded-item pcoded-left-item">
            <li class="{{ Request::is('dashboard/admin/users*') ? 'active' : '' }}">
                <a href="{{ route('admin.users.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-user"></i></span>
                    <span class="pcoded-mtext">Users</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
        </ul>

        <!-- PRODUCT MANAGEMENT -->
        <div class="pcoded-navigation-label">PRODUCT MANAGEMENT</div>
        <ul class="pcoded-item pcoded-left-item">
            <li class="{{ Request::is('dashboard/admin/kategoris*') ? 'active' : '' }}">
                <a href="{{ route('admin.kategoris.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-view-list-alt"></i></span>
                    <span class="pcoded-mtext">Categories</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li class="{{ Request::is('dashboard/admin/diskons*') ? 'active' : '' }}">
                <a href="{{ route('admin.diskons.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-tag"></i></span>
                    <span class="pcoded-mtext">Discounts</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
        </ul>

        <!-- TRANSACTION MANAGEMENT -->
        <div class="pcoded-navigation-label">TRANSACTIONS</div>
        <ul class="pcoded-item pcoded-left-item">
            <li class="{{ Request::is('dashboard/admin/transaksi*') ? 'active' : '' }}">
                <a href="{{ route('admin.transaksi.index') }}" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-shopping-cart"></i></span>
                    <span class="pcoded-mtext">Transactions</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
        </ul>

        <!-- SYSTEM -->
        <div class="pcoded-navigation-label">SYSTEM</div>
        <ul class="pcoded-item pcoded-left-item">
            <li>
                <a href="/" class="waves-effect waves-dark" target="_blank">
                    <span class="pcoded-micon"><i class="ti-world"></i></span>
                    <span class="pcoded-mtext">Visit Store</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" onclick="logout()" class="waves-effect waves-dark">
                    <span class="pcoded-micon"><i class="ti-power-off"></i></span>
                    <span class="pcoded-mtext">Logout</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li>
        </ul>
    </div>
</nav>