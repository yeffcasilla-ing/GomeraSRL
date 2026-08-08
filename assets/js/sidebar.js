/**
 * GomeraRD SRL - Collapsible Sidebar Toggle & Persistence
 */

document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('sidebarToggle');
    const isCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';

    // Restore collapsed state on page load
    if (isCollapsed) {
        document.body.classList.add('sidebar-collapsed');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');
            const newCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', newCollapsed ? 'true' : 'false');
        });
    }
});
