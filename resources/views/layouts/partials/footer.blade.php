<footer class="app-footer">
    {{-- begin::To the end --}}
    <div class="float-end d-none d-sm-inline">@yield('footer_right')</div>
    {{-- end::To the end --}}

    {{-- begin::Copyright --}}
    <strong>
        Copyright &copy; 2014-{{ date('Y') }}&nbsp;
        <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
    </strong>
    {{-- end::Copyright --}}
</footer>
