<?php
// Tangkap nama file aktif
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<nav class="white z-depth-1">
    <div class="nav-wrapper container">
        
        <a href="/dprd-portal/index.php" class="brand-logo brand-logo-user" style="color:#0D47A1; display:flex; align-items:center;">
            <img src="/dprd-portal/assets/img/logo.png" alt="logo" class="logo-responsive" style="height:44px; margin-right:10px;">
            <span class="text-responsive" style="font-weight:600;">DPRD Minahasa</span>
        </a>
        
        <ul id="nav-mobile" class="right hide-on-med-and-down">
            <li><a href="/dprd-portal/index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>" style="color:#0D47A1"><i class="fas fa-home left"></i>Beranda</a></li>
            <li><a href="/dprd-portal/berita.php" class="<?= $currentPage == 'berita.php' ? 'active' : '' ?>" style="color:#0D47A1"><i class="fas fa-newspaper left"></i>Informasi Publik</a></li>
            <li><a href="/dprd-portal/aspirasi.php" class="<?= $currentPage == 'aspirasi.php' ? 'active' : '' ?>" style="color:#0D47A1"><i class="fas fa-envelope left"></i>Kirim Aspirasi</a></li>
            <li><a href="/dprd-portal/tentang.php" class="<?= $currentPage == 'tentang.php' ? 'active' : '' ?>" style="color:#0D47A1"><i class="fas fa-info-circle left"></i>Tentang</a></li>
            <?php if (isset($_SESSION['user'])): ?>
                <li><a href="/dprd-portal/admin/dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>" style="color:#0D47A1"><i class="fas fa-tachometer-alt left"></i>Dashboard</a></li>
                <li><a href="/dprd-portal/logout.php" style="color:#0D47A1"><i class="fas fa-sign-out-alt left"></i>Logout</a></li>
            <?php else: ?>
                <li><a href="/dprd-portal/login.php" class="<?= $currentPage == 'login.php' ? 'active' : '' ?>" style="color:#0D47A1"><i class="fas fa-sign-in-alt left"></i>Login</a></li>
            <?php endif; ?>
        </ul>

        <a href="#" data-target="mobile-menu-user" class="sidenav-trigger right hide-on-large-only" style="margin: 0; color:#0D47A1;"><i class="fas fa-bars" style="font-size: 1.5rem;"></i></a>
    </div>
</nav>

<ul class="sidenav" id="mobile-menu-user">
    <li class="center-align" style="padding: 20px 10px; background: #0D47A1; color: white;">
        <img src="/dprd-portal/assets/img/logo.png" style="height: 50px; margin-bottom: 10px;">
        <h6 style="margin: 0; font-weight: 600;">DPRD Minahasa</h6>
    </li>
    <li><a href="/dprd-portal/index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>"><i class="fas fa-home left"></i>Beranda</a></li>
    <li><a href="/dprd-portal/berita.php" class="<?= $currentPage == 'berita.php' ? 'active' : '' ?>"><i class="fas fa-newspaper left"></i>Informasi Publik</a></li>
    <li><a href="/dprd-portal/aspirasi.php" class="<?= $currentPage == 'aspirasi.php' ? 'active' : '' ?>"><i class="fas fa-envelope left"></i>Kirim Aspirasi</a></li>
    <li><a href="/dprd-portal/tentang.php" class="<?= $currentPage == 'tentang.php' ? 'active' : '' ?>"><i class="fas fa-info-circle left"></i>Tentang</a></li>
    <li class="divider"></li>
    <?php if (isset($_SESSION['user'])): ?>
        <li><a href="/dprd-portal/admin/dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt left"></i>Dashboard</a></li>
        <li><a href="/dprd-portal/logout.php" class="red-text"><i class="fas fa-sign-out-alt left"></i>Logout</a></li>
    <?php else: ?>
        <li><a href="/dprd-portal/login.php" class="<?= $currentPage == 'login.php' ? 'active' : '' ?>"><i class="fas fa-sign-in-alt left"></i>Login Admin</a></li>
    <?php endif; ?>
</ul>

<style>
    #nav-mobile li a,
    .sidenav li a {
        display: flex !important;
        align-items: center; 
        height: 100%;
    }

    #nav-mobile li a.active,
    .sidenav li a.active {
        background-color: #0D47A1;
        color: white !important;
        border-radius: 4px;
        padding: 0 15px; 
    }

    #nav-mobile li a.active i,
    .sidenav li a.active i {
        color: white !important;
    }

    #nav-mobile li a i.left,
    .sidenav li a i.left {
        float: none !important;
        margin-right: 8px !important;
        line-height: inherit !important;
    }

    nav .brand-logo.brand-logo-user {
        position: absolute !important;
        left: 0 !important;
        transform: none !important;
    }

    @media only screen and (max-width: 600px) {
        nav .brand-logo.brand-logo-user {
            position: relative !important; 
            left: 0 !important;
            transform: none !important;
            display: flex !important;
            align-items: center !important;
            height: 100% !important;
            float: left !important;
        }
        
        nav .nav-wrapper {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 10px !important;
        }

        .text-responsive {
            font-size: 1.15rem !important;
        }

        .logo-responsive {
            height: 32px !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('.sidenav');
        M.Sidenav.init(elems, { edge: 'left' });
    });
</script>