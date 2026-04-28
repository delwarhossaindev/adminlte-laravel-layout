<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    {{-- begin::Head --}}
    @include('layouts.partials.head')
    {{-- end::Head --}}

    {{-- begin::Body --}}
    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
        {{-- begin::App Wrapper --}}
        <div class="app-wrapper">

            {{-- begin::Header --}}
            @include('layouts.partials.header')
            {{-- end::Header --}}

            {{-- begin::Sidebar --}}
            @include('layouts.partials.sidebar')
            {{-- end::Sidebar --}}

            {{-- begin::App Main --}}
            <main class="app-main">

                {{-- begin::App Content Header --}}
                <div class="app-content-header">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <h3 class="mb-0">@yield('page_title', 'Dashboard')</h3>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-end">
                                    @hasSection('breadcrumb')
                                        @yield('breadcrumb')
                                    @else
                                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">@yield('page_title', 'Dashboard')</li>
                                    @endif
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- end::App Content Header --}}

                {{-- begin::App Content --}}
                <div class="app-content">
                    <div class="container-fluid">
                        @yield('content')
                    </div>
                </div>
                {{-- end::App Content --}}

            </main>
            {{-- end::App Main --}}

            {{-- begin::Footer --}}
            @include('layouts.partials.footer')
            {{-- end::Footer --}}

        </div>
        {{-- end::App Wrapper --}}

        {{-- begin::Scripts --}}
        @include('layouts.partials.scripts')
        @stack('scripts')
        {{-- end::Scripts --}}
    </body>
    {{-- end::Body --}}
</html>
