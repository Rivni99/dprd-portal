<?php
// includes/navbar_admin.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Pastikan hanya user login (admin/petugas) yang bisa akses
if (!isset($_SESSION['user'])) {
    header('Location: /dprd-portal/login.php');
    exit;
}

// Ambil data user dari session
$user = $_SESSION['user'];
$role = ucfirst($user['role']);
?>
<nav class="white z-depth-1">
    <div class="nav-wrapper container">
        
        <a href="/dprd-portal/admin/dashboard.php" class="brand-logo brand-logo-admin" style="color:#0D47A1; display:flex; align-items:center;">
            <img src="/dprd-portal/assets/img/logo.png" alt="logo" class="logo-responsive" style="height:44px; margin-right:10px;">
            <span class="text-responsive" style="font-weight:600;">DPRD Minahasa</span>
        </a>
        
        <ul id="nav-mobile" class="right hide-on-med-and-down">
            <li><a href="/dprd-portal/admin/dashboard.php" style="color:#0D47A1">Dashboard</a></li>
            <li><a href="/dprd-portal/admin/admin_berita.php" style="color:#0D47A1">Kelola Berita</a></li>
            <li><a href="/dprd-portal/admin/pengumuman.php" style="color:#0D47A1">Pengumuman</a></li>
            <li>
                <a href="#" onclick="confirmLogout()" style="color:#d32f2f;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>

        <a href="#" data-target="mobile-menu-admin" class="sidenav-trigger right hide-on-large-only" style="margin: 0; color:#0D47A1;"><i class="fas fa-bars" style="font-size: 1.5rem;"></i></a>
    </div>
</nav>

<ul class="sidenav" id="mobile-menu-admin">
    <li class="center-align" style="padding: 20px 10px; background: #0D47A1; color: white;">
        <img src="/dprd-portal/assets/img/logo.png" style="height: 50px; margin-bottom: 10px;">
        <h6 style="margin: 0; font-weight: 600;">Admin Panel</h6>
    </li>
    <li><a href="/dprd-portal/admin/dashboard.php"><i class="fas fa-tachometer-alt left"></i>Dashboard</a></li>
    <li><a href="/dprd-portal/admin/admin_berita.php"><i class="fas fa-newspaper left"></i>Kelola Berita</a></li>
    <li><a href="/dprd-portal/admin/aspirasi.php"><i class="fas fa-envelope left"></i>Aspirasi</a></li>
    <li><a href="/dprd-portal/admin/dokumen.php"><i class="fas fa-file-alt left"></i>Dokumen</a></li>
    <li><a href="/dprd-portal/admin/pengumuman.php"><i class="fas fa-bullhorn left"></i>Pengumuman</a></li>
    <li class="divider"></li>
    <li><a href="#" onclick="confirmLogout()" class="red-text"><i class="fas fa-sign-out-alt left"></i>Logout</a></li>
</ul>

<style>
    /* Mengunci posisi agar di desktop normal, di mobile rata kiri-kanan */
    nav .brand-logo.brand-logo-admin {
        position: absolute !important;
        left: 0 !important;
        transform: none !important;
    }

    @media only screen and (max-width: 600px) {
        nav .brand-logo.brand-logo-admin {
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
        var instances = M.Sidenav.init(elems, {
            edge: 'left' // Menu muncul dari kiri ke kanan seperti Gambar 2
        });
    });

    function confirmLogout() {
        Swal.fire({
            title: 'Yakin Logout?',
            text: 'Anda akan keluar dari panel admin.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/dprd-portal/logout.php';
            }
        });
    }
</script>