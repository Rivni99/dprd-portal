<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/functions.php';

require_login(['petugas', 'admin']);

$id_berita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil info judul berita
$stmt_berita = $pdo->prepare("SELECT judul FROM informasi WHERE id = ?");
$stmt_berita->execute([$id_berita]);
$berita = $stmt_berita->fetch();

if (!$berita) {
    header('Location: /dprd-portal/admin/admin_berita.php');
    exit;
}

$stmt_komentar = $pdo->prepare("SELECT * FROM komentar WHERE informasi_id = ? ORDER BY created_at DESC");
$stmt_komentar->execute([$id_berita]);
$all_comments = $stmt_komentar->fetchAll();

include __DIR__ . '/../includes/header_admin.php';
?>

<h5>Komentar Masyarakat</h5>
<h6>Berita: <strong><?= esc($berita['judul']); ?></strong></h6>

<a href="/dprd-portal/admin/admin_berita.php" class="btn grey" style="margin-top: 10px; margin-bottom: 20px;">Kembali</a>

<table class="striped">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Isi Komentar</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($all_comments)): ?>
            <tr>
                <td colspan="3" class="center-align"><em>Belum ada komentar pada berita ini.</em></td>
            </tr>
        <?php else: ?>
            <?php foreach ($all_comments as $c): ?>
                <tr>
                    <td><strong><?= esc($c['nama']); ?></strong></td>
                    <td><?= nl2br(esc($c['pesan'])); ?></td>
                    <td><?= date('d M Y H:i', strtotime($c['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>