document.addEventListener('DOMContentLoaded', function () {
    const mobileToggle = document.getElementById('sv-toggle-sidebar');
    const overlay = document.querySelector('.sv-overlay');
    const collapseToggle = document.getElementById('sv-collapse-toggle');

    // mobile sidebar open/close
    if (mobileToggle) {
        function openSidebar() { document.body.classList.add('sv-sidebar-open'); }
        function closeSidebar() { document.body.classList.remove('sv-sidebar-open'); }
        mobileToggle.addEventListener('click', function () { if (document.body.classList.contains('sv-sidebar-open')) closeSidebar(); else openSidebar(); });
        if (overlay) overlay.addEventListener('click', closeSidebar);
    }

    // collapse/expand sidebar (desktop)
    if (collapseToggle) {
        // restore state from localStorage
        const collapsed = localStorage.getItem('sv_sidebar_collapsed');
        if (collapsed === '1') document.body.classList.add('sv-sidebar-collapsed');

        collapseToggle.addEventListener('click', function () {
            const isCollapsed = document.body.classList.toggle('sv-sidebar-collapsed');
            localStorage.setItem('sv_sidebar_collapsed', isCollapsed ? '1' : '0');
        });
    }
});
