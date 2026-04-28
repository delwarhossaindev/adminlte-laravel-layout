{{-- begin::Third Party Plugin (OverlayScrollbars) --}}
<script
    src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"
></script>
{{-- end::Third Party Plugin (OverlayScrollbars) --}}

{{-- begin::Required Plugin (popperjs for Bootstrap 5) --}}
<script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"
></script>
{{-- end::Required Plugin (popperjs for Bootstrap 5) --}}

{{-- begin::Required Plugin (Bootstrap 5) --}}
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
    crossorigin="anonymous"
></script>
{{-- end::Required Plugin (Bootstrap 5) --}}

{{-- begin::Required Plugin (AdminLTE) --}}
<script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
{{-- end::Required Plugin (AdminLTE) --}}

{{-- begin::OverlayScrollbars Configure --}}
<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
    };

    function scrollToActiveSidebarItem(sidebarWrapper, osInstance) {
        if (!sidebarWrapper) return;

        const activeLink = sidebarWrapper.querySelector('.sidebar-menu .nav-link.active');
        if (!activeLink) return;

        // Open parent treeview(s) if active link is nested
        let parent = activeLink.parentElement;
        while (parent && !parent.classList.contains('sidebar-menu')) {
            if (parent.classList.contains('nav-item')) {
                parent.classList.add('menu-open');
            }
            parent = parent.parentElement;
        }

        // Determine the actual scroll container (OverlayScrollbars wraps it)
        const scrollEl = osInstance
            ? osInstance.elements().viewport
            : sidebarWrapper;

        // Compute relative offset and center the active item in viewport
        const linkRect = activeLink.getBoundingClientRect();
        const wrapRect = scrollEl.getBoundingClientRect();
        const targetTop = scrollEl.scrollTop + (linkRect.top - wrapRect.top) - (scrollEl.clientHeight / 2) + (linkRect.height / 2);

        // Only scroll if the item is actually outside the visible area
        const isVisible = linkRect.top >= wrapRect.top && linkRect.bottom <= wrapRect.bottom;
        if (!isVisible) {
            scrollEl.scrollTo({ top: Math.max(0, targetTop), behavior: 'auto' });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        let osInstance = null;
        if (
            sidebarWrapper &&
            window.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
            !isMobile
        ) {
            osInstance = OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: Default.scrollbarTheme,
                    autoHide: Default.scrollbarAutoHide,
                    clickScroll: Default.scrollbarClickScroll,
                },
            });
        }

        // Auto-scroll active sidebar item into view (after layout settles)
        requestAnimationFrame(() => scrollToActiveSidebarItem(sidebarWrapper, osInstance));
    });
</script>
{{-- end::OverlayScrollbars Configure --}}
