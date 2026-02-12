<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard - Parkir Mall' ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-parking"></i> <?= APP_NAME ?></h2>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-item <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <a href="<?= url('dashboard') ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>
                
                <?php if ($user['role'] === 'admin' || $user['role'] === 'petugas'): ?>
                <div class="menu-item <?= ($activeMenu ?? '') === 'transaksi' ? 'active' : '' ?>">
                    <a href="<?= url('transaksi') ?>">
                        <i class="fas fa-exchange-alt"></i> Transaksi
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($user['role'] === 'admin'): ?>
                <div class="menu-item <?= ($activeMenu ?? '') === 'user' ? 'active' : '' ?>">
                    <a href="<?= url('user') ?>">
                        <i class="fas fa-users"></i> Kelola User
                    </a>
                </div>
                <div class="menu-item <?= ($activeMenu ?? '') === 'kendaraan' ? 'active' : '' ?>">
                    <a href="<?= url('kendaraan') ?>">
                        <i class="fas fa-car"></i> Kelola Kendaraan
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($user['role'] === 'admin' || $user['role'] === 'owner'): ?>
                <div class="menu-item <?= ($activeMenu ?? '') === 'laporan' ? 'active' : '' ?>">
                    <a href="<?= url('laporan') ?>">
                        <i class="fas fa-chart-bar"></i> Laporan
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($user['role'] === 'admin'): ?>
                <div class="menu-item <?= ($activeMenu ?? '') === 'log' ? 'active' : '' ?>">
                    <a href="<?= url('log') ?>">
                        <i class="fas fa-history"></i> Log Aktivitas
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="menu-item">
                    <a href="<?= url('auth/logout') ?>">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <div class="topbar-left">
                    <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
                </div>
                <div class="topbar-right">
                    <div class="user-info">
                        <div class="user-avatar">
                            <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                        </div>
                        <div>
                            <strong><?= $user['nama'] ?? 'User' ?></strong><br>
                            <small><?= ucfirst($user['role'] ?? 'user') ?></small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-area">
                <?php if (isset($_SESSION['flash'])): $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
                    <div class="alert alert-<?= $flash['type'] ?>">
                        <?= $flash['message'] ?>
                    </div>
                <?php endif; ?>