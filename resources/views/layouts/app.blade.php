<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        
        if (sidebar && toggleBtn) {
            const overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            document.body.appendChild(overlay);

            function toggleSidebar() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            }

            toggleBtn.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
        }

        if (window.innerWidth > 991.98) {
            sidebar.style.resize = 'horizontal';
            sidebar.style.overflow = 'auto';
            sidebar.style.maxWidth = '400px';
            
            sidebar.addEventListener('mouseup', function() {
                localStorage.setItem('sidebarWidth', sidebar.offsetWidth + 'px');
            });
            
            const savedWidth = localStorage.getItem('sidebarWidth');
            if (savedWidth) {
                sidebar.style.width = savedWidth;
                document.querySelector('.main-content').style.marginLeft = savedWidth;
                document.querySelector('.main-content').style.width = `calc(100% - ${savedWidth})`;
            }
        }
    });
</script>