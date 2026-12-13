</main> <!-- Penutup .content-area -->
    </div> <!-- Penutup .main-wrapper -->
</div> <!-- Penutup .app-container -->

<script>
    // Interaksi sederhana untuk melipat/membuka sidebar
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    }
</script>
</body>
</html>