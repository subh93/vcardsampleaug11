<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- <a href="{{ route('backend.dashboard')}}" class="brand-link navbar-dark">
        <img src="{{asset('img/profile-icon.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3 m-0" style="opacity: .8">
        <span class="brand-text font-weight-light">MAviator</span>
    </a> -->
    <!-- <div class="sidebar overflow-x-hidden">
        <nav class="mt-2"> -->

    <ul class="nav nav-pills nav-sidebar flex-column nav-flat nav-collapse-hide-child m-0" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="{{ route('backend.dashboard')}}" class="nav-link brand-link navbar-dark" style="padding-left:1.3rem;">
                <img src="{{asset('img/profile-icon.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3 m-0" style="opacity: .8">
                <p class="brand-text font-weight-light m-0">MAviator</p>
            </a>
        </li>
    </ul>
    <!-- </nav>
    </div> -->
    <p class="brand-text font-weight-light"></p>
    <!-- Sidebar -->
    <div class="sidebar p-0">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat nav-collapse-hide-child m-0" data-widget="treeview" role="menu" data-accordion="false" style="overflow-x:hidden;">
                <li class="nav-item">
                    <a href="{{route('backend.dashboard')}}" class="nav-link {{Route::is('backend.dashboard') ? 'active' : ''}}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{route('company.index')}}" class="nav-link {{Route::is('company.index') || Route::is('company.create') || Route::is('company.show') || Route::is('company.edit')? 'active' : ''}}">
                        <i class="nav-icon fa fa-building" aria-hidden="true"></i>
                        <p>Company</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('brand.index')}}" class="nav-link {{Route::is('brand.index') || Route::is('brand.create') || Route::is('brand.show') || Route::is('brand.edit')? 'active' : ''}}">
                        <i class="nav-icon fa fa-building" aria-hidden="true"></i>
                        <p>Brands</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('profile-group.index')}}" class="nav-link {{Route::is('profile-group.index') ||Route::is('template.index') || Route::is('basic.about') || Route::is('profile-group.create') || Route::is('profile-group.show') || Route::is('profile-group.edit') || Route::is('profile.index', 'profile.create', 'profile.show', 'profile.edit', 'profile.about', 'profile.gallery', 'profile.clients', 'profile.service', 'profile.document', 'profile.contact') || Route::is('upload-card') || Route::is('edit-card') || Route::is('view-card') || Route::is('save-card') || Route::is('meeting-notes') || Route::is('save-note') || Route::is('time') || Route::is('save-time') || Route::is('card-list') || Route::is('card-show') || Route::is('card-edit') || Route::is('card-delete') || Route::is('menu.*') || Route::is('setting') ? 'active' : ''}}">
                        <i class="nav-icon fa fa-users" aria-hidden="true"></i>
                        <p>Profiles</p>
                    </a>
                </li>

                <!-- <li class="nav-item">
                    <a href="{{ route('profile.index') }}" class="nav-link {{ Route::is('profile.index', 'profile.create', 'profile.show', 'profile.edit', 'profile.about', 'profile.gallery', 'profile.clients', 'profile.service', 'profile.document', 'profile.contact') ? 'active' : '' }}">
                        <i class="nav-icon fa fa-user" aria-hidden="true"></i>
                        <p>Manage Profile</p>
                    </a>
                </li> -->
                @if((auth()->user()->hasRole('Super Admin')))
                <li class="nav-item has-treeview {{Route::is('group.*') || Route::is('users.*') || Route::is('roles.*') || Route::is('permissions.*') ? "menu-open" : "" }}">
                    <a href="#" class="nav-link {{ Route::is('group.*') || Route::is('users.*') || Route::is('roles.*') || Route::is('permissions.*') ? "active" : "" }}">
                        <i class="nav-icon fas fa-copy"></i>
                        <p>
                            User Management
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('users.index')}}" class="nav-link {{ Route::is('users.*') ? "active" : "" }}">
                                <i class="far fa-user nav-icon"></i>
                                <p>Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('roles.index')}}" class="nav-link {{ Route::is('roles.*') ? "active" : "" }}">
                                <i class="far fa-address-book nav-icon"></i>
                                <p>Roles</p>
                            </a>
                        </li>
                        @if(auth()->user()->role_id == 1)
                        <li class="nav-item">
                            <a href="{{route('permissions.index')}}" class="nav-link {{ Route::is('permissions.*') ? "active" : "" }}">
                                <i class="far fa-bookmark nav-icon"></i>
                                <p>Permissions</p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{route('group.permission.index')}}" class="nav-link {{ Route::is('group.permission.*') ? "active" : "" }}">
                                <i class="far fa-bookmark nav-icon"></i>
                                <p>Group Permissions</p>
                            </a>
                        </li>

                    </ul>
                </li>
                @endif
                <!-- <li class="nav-item">
                    <a href="{{Route('setting')}}" class="nav-link {{Route::is('setting')  ? 'active' : ''}}">
                        <i class="nav-icon fa fa-cog" aria-hidden="true"></i>
                        <p>Setting</p>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a href="{{Route('menu.index')}}" class="nav-link {{Route::is('menu.*')  ? 'active' : ''}}">
                        <i class="nav-icon fa fa-bars" aria-hidden="true"></i>
                        <p>Manage Menu</p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="{{Route('lead.index')}}" class="nav-link {{Route::is('lead.*')  ? 'active' : ''}}">
                        <i class="nav-icon fa fa-comments" aria-hidden="true"></i>
                        <p>Leads</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{Route('activity.index')}}" class="nav-link {{Route::is('activity.*')  ? 'active' : ''}}">
                        <i class="nav-icon fa fa-list-alt" aria-hidden="true"></i>
                        <p>Activity</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>