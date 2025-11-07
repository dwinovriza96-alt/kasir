// Toggle behavior:
// - Desktop (width >= 992px): toggle 'sidebar-collapsed' on body (narrow/hide labels).
// - Mobile (width < 992px): toggle '.open' on .sidebar (overlay).
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sidebar');

    // restore preference
    try {
        const collapsed = localStorage.getItem('sidebarCollapsed') === '1';
        if (collapsed && window.innerWidth >= 992) document.body.classList.add('sidebar-collapsed');
    } catch (e) { /* ignore storage errors */ }

    function toggleSidebar() {
        if (window.innerWidth < 992) {
            // mobile overlay
            if (sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            } else {
                sidebar.classList.add('open');
                menuToggle.setAttribute('aria-expanded', 'true');
            }
        } else {
            // desktop collapsed
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            menuToggle.setAttribute('aria-expanded', collapsed ? 'true' : 'false');
            try {
                localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
            } catch (e) {}
        }
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', toggleSidebar);
    }

    // Close mobile sidebar when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 992 && sidebar.classList.contains('open')) {
            if (!sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    // adapt when resizing window: if switching between mobile/desktop, ensure classes are consistent
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            // close overlay if present
            sidebar.classList.remove('open');
            // apply saved desktop collapsed state
            try {
                const collapsed = localStorage.getItem('sidebarCollapsed') === '1';
                if (collapsed) document.body.classList.add('sidebar-collapsed');
                else document.body.classList.remove('sidebar-collapsed');
            } catch (e) {}
        } else {
            // mobile view: remove collapsed desktop state to avoid conflicts
            document.body.classList.remove('sidebar-collapsed');
        }
    });
});
