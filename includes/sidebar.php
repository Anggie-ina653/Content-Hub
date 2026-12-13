<!-- Sidebar Interaktif -->
<aside class="sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <p class="nav-label">MAIN MENU</p>
        
        <a href="dashboard.php" class="nav-item <?php echo ($activePage === 'dashboard') ? 'active' : ''; ?>">
            <i class="ri-home-5-line"></i>
            <span>Dashboard</span>
        </a>

        <a href="pillars.php" class="nav-item <?php echo ($activePage === 'pillars') ? 'active' : ''; ?>">
            <i class="ri-folder-3-line"></i>
            <span>Content Pillars</span>
        </a>

        <p class="nav-label">ACCOUNT</p>

        <a href="profile.php" class="nav-item <?php echo ($activePage === 'profile') ? 'active' : ''; ?>">
            <i class="ri-user-3-line"></i>
            <span>Profile</span>
        </a>
    </nav>

    <!-- Tombol Logout di bagian bawah sidebar -->
    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item logout-item">
            <i class="ri-logout-box-r-line"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<!-- Area Utama Tempat Konten Halaman Ditampilkan -->
<main class="content-area">