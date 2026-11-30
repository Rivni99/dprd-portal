<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT i.*, u.nama as penulis FROM informasi i LEFT JOIN users u ON i.published_by=u.id WHERE i.id = ?");
$stmt->execute([$id]);
$b = $stmt->fetch();
if (!$b) {
    header('Location: /dprd-portal/berita.php');
    exit;
}

// =========================================================================
// PERBAIKAN 1: PROSES SIMPAN KOMENTAR BARU (LOGIKA POST)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {
    $nama_komentator = trim($_POST['nama_user'] ?? '');
    $isi_komentar = trim($_POST['pesan_user'] ?? '');

    if (!empty($nama_komentator) && !empty($isi_komentar)) {
        // Menggunakan kolom 'informasi_id' dan 'pesan' sesuai dengan phpMyAdmin
        $stmt_insert = $pdo->prepare("INSERT INTO komentar (informasi_id, nama, pesan) VALUES (?, ?, ?)");
        $stmt_insert->execute([$id, $nama_komentator, $isi_komentar]);
        
        // Refresh halaman agar komentar yang baru ditulis langsung muncul di bawah
        header("Location: /dprd-portal/detail_berita.php?id=" . $id);
        exit;
    }
}

// =========================================================================
// PERBAIKAN 2: AMBIL DAFTAR KOMENTAR UNTUK BERITA INI
// =========================================================================
$stmt_tampil = $pdo->prepare("SELECT * FROM komentar WHERE informasi_id = ? ORDER BY created_at DESC");
$stmt_tampil->execute([$id]);
$daftar_komentar = $stmt_tampil->fetchAll(PDO::FETCH_ASSOC);


include __DIR__ . '/includes/header.php';
[$label, $color] = priority_label($b['prioritas']);
?>
<div class="card">
    <?php if ($b['gambar'] && file_exists(__DIR__ . '/uploads/' . $b['gambar'])): ?>
        <div class="card-image">
            <img src="/dprd-portal/uploads/<?php echo esc($b['gambar']); ?>" style="height:360px; object-fit:cover;">
        </div>
    <?php endif; ?>
    <div class="card-content">
        <h4><?php echo esc($b['judul']); ?></h4>
        <div style="margin-bottom:10px;">
            <span class="badge-prio" style="background:<?php echo $color; ?>; padding:5px 10px; border-radius:4px; color:white; font-weight:600;"><?php echo $label; ?></span>
            <span style="margin-left:10px; color:#666;">Diposting: <?php echo date('d M Y H:i', strtotime($b['created_at'])); ?> oleh <?php echo esc($b['penulis'] ?: 'Publik'); ?></span>
        </div>
        <div style="line-height:1.8; margin-bottom: 30px;"><?php echo $b['isi']; ?></div>
    </div>
</div>

<hr style="margin: 40px 0; border: 0; border-top: 1px solid #e0e0e0;">

<div class="row">
    <div class="col s12">
        <h5>💬 Komentar Masyarakat (<?= count($daftar_komentar); ?>)</h5>
        
        <div class="comments-list" style="margin-top: 20px;">
            <?php if (empty($daftar_komentar)): ?>
                <p style="color:#757575;"><em>Belum ada komentar pada berita ini. Jadilah yang pertama memberikan tanggapan!</em></p>
            <?php else: ?>
                <?php foreach ($daftar_komentar as $dk): ?>
                    <div class="card-panel grey lighten-5" style="padding: 15px; margin-bottom: 15px; border-left: 5px solid #0d47a1; border-radius: 4px;">
                        <span style="font-weight: bold; color: #0d47a1;"><?= esc($dk['nama']); ?></span>
                        <span style="font-size: 0.8rem; color: #9e9e9e; float: right;"><?= date('d M Y H:i', strtotime($dk['created_at'])); ?></span>
                        <p style="margin: 8px 0 0 0; color: #212121; line-height: 1.5;"><?= nl2br(esc($dk['pesan'])); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="card" style="margin-top: 40px; border-radius: 8px;">
            <div class="card-content">
                <span class="card-title" style="font-weight: 600; font-size: 1.2rem;">Tulis Komentar Anda</span>
                <form method="POST" action="">
                    <div class="input-field">
                        <input id="nama_user" name="nama_user" type="text" required>
                        <label for="nama_user">Nama Anda</label>
                    </div>
                    <div class="input-field">
                        <textarea id="pesan_user" name="pesan_user" class="materialize-textarea" required></textarea>
                        <label for="pesan_user">Isi Komentar</label>
                    </div>
                    <button type="submit" name="kirim_komentar" class="btn blue darken-2 waves-effect waves-light">
                        Kirim Komentar
                    </button>
                </form>
            </div>
        </div>
        
        <a href="/dprd-portal/berita.php" class="btn-flat waves-effect" style="margin-top: 20px; padding-left: 0;">← Kembali ke Daftar Berita</a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>