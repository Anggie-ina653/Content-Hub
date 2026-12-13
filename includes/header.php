<?php
// Variabel default jika judul halaman belum diatur
$pageTitle = isset($pageTitle) ? $pageTitle : 'CONTENT HUB';
$activePage = isset($activePage) ? $activePage : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - CONTENT HUB</title>
    
    <!-- Google Fonts: Plus Jakarta Sans (bersih & modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Remix Icon untuk ikon UI yang tajam -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    
    <!-- CSS Utama Kita -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-container">
    <!-- Top Navbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button id="sidebarToggle" class="menu-btn" title="Toggle Menu">
                <i class="ri-menu-2-line"></i>
            </button>
            <div class="brand-logo">
                <span class="logo-icon">⚡</span>
                <span class="brand-text">CONTENT HUB</span>
            </div>
        </div>

        <div class="topbar-right">
            <!-- Tombol Notifikasi -->
            <button class="notif-btn" title="Notifikasi">
                <i class="ri-notification-3-line"></i>
                <span class="notif-dot"></span>
            </button>

            <!-- Info Profil User -->
            <div class="user-pill">
                <div class="user-avatar">A</div>
                <div class="user-meta">
                    <span class="user-name">Anggie</span>
                    <span class="user-role">Head Master (PM)</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Pembungkus Utama (Sidebar + Area Konten) -->
    <div class="main-wrapper">