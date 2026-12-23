document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const toggleButton = document.getElementById('sidebarToggle');

    if (!sidebar || !toggleButton) return;

    toggleButton.addEventListener('click', function () {
        sidebar.classList.toggle('show');
    });

    document.addEventListener('click', function (event) {
        const isMobile = window.innerWidth <= 768;

        if (
            isMobile &&
            !sidebar.contains(event.target) &&
            !toggleButton.contains(event.target)
        ) {
            sidebar.classList.remove('show');
        }
    });
});
