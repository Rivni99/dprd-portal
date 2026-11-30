<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/functions.php';
require_login(['admin', 'petugas']); // hanya admin & petugas

// statistik sederhana
$total_info = $pdo->query("SELECT COUNT(*) FROM informasi")->fetchColumn();
$total_asp = $pdo->query("SELECT COUNT(*) FROM aspirasi")->fetchColumn();
$total_new_asp = $pdo->query("SELECT COUNT(*) FROM aspirasi WHERE status='baru'")->fetchColumn();

// PERBAIKAN: Mengambil 10 daftar aspirasi dengan urutan Priority Queue (Prioritas tertinggi 6 sampai 1)
$asp_st = $pdo->query("SELECT * FROM aspirasi ORDER BY prioritas DESC, created_at DESC LIMIT 10")->fetchAll();

include __DIR__ . '/../includes/header_admin.php';
?>

<div class="row">
    <div class="col s12">
        <h5>Dashboard Admin</h5>
    </div>

    <div class="col s12 m4">
        <div class="card blue white-text">
            <div class="card-content">
                <h6><?php echo $total_info; ?></h6>
                <p>Informasi Publik</p>
            </div>
        </div>
    </div>
    <div class="col s12 m4">
        <div class="card green white-text">
            <div class="card-content">
                <h6><?php echo $total_asp; ?></h6>
                <p>Total Aspirasi</p>
            </div>
        </div>
    </div>
    <div class="col s12 m4">
        <div class="card red white-text">
            <div class="card-content">
                <h6><?php echo $total_new_asp; ?></h6>
                <p>Aspirasi Baru</p>
            </div>
        </div>
    </div>

    <div class="col s12" style="margin-top:20px;">
        <h6>10 Antrean Aspirasi Tertinggi (Priority Queue)</h6>
        <a href="/dprd-portal/admin/aspirasi.php" class="btn blue">Lihat Semua Aspirasi</a>
        
        <table class="striped" style="margin-top:15px;">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asp_st as $a): 
                    // PERBAIKAN: Mengambil nama label dan warna badge secara dinamis dari functions.php sesuai angka prioritas (1-6)
                    [$lab, $color] = priority_label($a['prioritas']); ?>
                    <tr>
                        <td><?php echo esc($a['nama']); ?></td>
                        <td><?php echo esc($a['kategori']); ?></td>
                        <td>
                            <span class="white-text" style="padding: 4px 10px; border-radius: 4px; font-weight: 500; background-color: <?= $color; ?>">
                                <?php echo $lab; ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($a['created_at'])); ?></td>
                        <td><?php echo esc($a['status_verifikasi']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>            
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>