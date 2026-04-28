<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    {{-- begin::Sidebar Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ asset('svg/laravel.svg') }}" alt="Laravel Logo" class="brand-image opacity-75 shadow" style="background:#fff; padding:4px;" />
            <span class="brand-text fw-light">{{ config('app.name', 'AdminLTE 4') }}</span>
        </a>
    </div>
    {{-- end::Sidebar Brand --}}

    {{-- begin::Sidebar Wrapper --}}
    <div class="sidebar-wrapper">
        <nav class="mt-2">

            {{-- begin::Sidebar Menu --}}
            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="navigation"
                aria-label="Main navigation"
                data-accordion="false"
                id="navigation"
            >
                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>{{ __('admin.dashboard') }}</p>
                    </a>
                </li>

                {{-- Access Control section: only show header if user can view ANY of the modules --}}
                @canany(['users.view', 'roles.view', 'permissions.view'])
                    <li class="nav-header">{{ strtoupper(__('admin.access_control')) }}</li>

                    @can('users.view')
                        <li class="nav-item">
                            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-people-fill"></i>
                                <p>{{ __('admin.users') }}</p>
                            </a>
                        </li>
                    @endcan

                    @can('roles.view')
                        <li class="nav-item">
                            <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-shield-lock-fill"></i>
                                <p>{{ __('admin.roles') }}</p>
                            </a>
                        </li>
                    @endcan

                    @can('permissions.view')
                        <li class="nav-item">
                            <a href="{{ route('admin.permissions.index') }}" class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-key-fill"></i>
                                <p>{{ __('admin.permissions') }}</p>
                            </a>
                        </li>
                    @endcan
                @endcanany

                <li class="nav-header">{{ strtoupper(__('admin.account')) }}</li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="post" id="logout-form" class="d-none">@csrf</form>
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon bi bi-box-arrow-right text-danger"></i>
                        <p>{{ __('admin.sign_out') }}</p>
                    </a>
                </li>
            </ul>
            {{-- end::Sidebar Menu --}}

        </nav>
    </div>
    {{-- end::Sidebar Wrapper --}}

</aside>
